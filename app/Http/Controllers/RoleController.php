<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;


class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:role-list', only: ['index', 'show']),
            new Middleware('permission:role-create', only: ['create', 'store']),
            new Middleware('permission:role-edit', only: ['edit', 'update']),
            new Middleware('permission:role-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $roles = Role::withCount('users')->orderBy('id')->get();
        return view('roles.index', compact('roles'));
    }

public function create()
{
    $permissions = Permission::orderBy('name')->get();
    $icons = $this->availableIcons();
    return view('roles.create', compact('permissions', 'icons'));
}

    public function store(Request $request)
    {
$data = $request->validate([
    'name' => ['required', 'string', 'max:255',
        Rule::unique('roles', 'name')->where('guard_name', 'web')],
    'description' => ['nullable', 'string', 'max:1000'],
    'icon' => ['required', Rule::in($this->availableIcons())],
    'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
    'permission' => ['nullable', 'array'],
    'permission.*' => ['integer', 'exists:permissions,id'],
]);

        DB::transaction(function () use ($data) {
$role = Role::create([
    'name' => $data['name'],
    'description' => $data['description'] ?? null,
    'icon' => $data['icon'],
    'guard_name' => 'web',
    'color' => strtolower($data['color']),
]);
            $role->syncPermissions(
                Permission::whereIn('id', $data['permission'] ?? [])->get()
            );
        });

        return redirect()->route('roles.index')->with('success', 'Role berhasil dibuat.');
    }

    public function show(Role $role)
    {
        $role->load('permissions')->loadCount('users');

        $isCore = in_array($role->name, ['admin', 'pekerja', 'pengguna'], true);

        // Hak akses fitur hanya didefinisikan untuk role inti
        $features = [];
        if ($isCore) {
            foreach (config('role_access') as $group => $items) {
                $features[$group] = collect($items)->map(fn ($item) => [
                    'name'    => $item[0],
                    'detail'  => $item[1],
                    'allowed' => in_array($role->name, $item[2], true),
                ])->all();
            }
        }

        $allPermissions = Permission::orderBy('name')->get();
        $grantedIds     = $role->permissions->pluck('id')->all();

        // Contoh beberapa pengguna dengan role ini
        $users = $role->users()->orderBy('name')->limit(5)->get(['users.id', 'users.name', 'users.email']);

        return view('roles.show', compact('role', 'isCore', 'features', 'allPermissions', 'grantedIds', 'users'));
    }

public function edit(Role $role)
{
    $permissions = Permission::orderBy('name')->get();
    $rolePermissions = $role->permissions->pluck('id')->all();
    $icons = $this->availableIcons();
    return view('roles.edit', compact('role', 'permissions', 'rolePermissions', 'icons'));
}

    public function update(Request $request, Role $role)
    {
$data = $request->validate([
'name' => [
    'required',
    'string',
    'max:255',
    Rule::unique('roles', 'name')
        ->where('guard_name', $role->guard_name)
        ->ignore($role->id),
],
    'description' => ['nullable', 'string', 'max:1000'],
    'icon' => ['required', Rule::in($this->availableIcons())],
    'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
    'permission' => ['nullable', 'array'],
    'permission.*' => ['integer', 'exists:permissions,id'],
]);
        // Nama role admin dikunci supaya pengecekan hasRole('admin') tetap aman
// Nama role inti dikunci, tapi deskripsi, icon, dan permission tetap bisa diubah
if (in_array($role->name, ['admin', 'pekerja', 'pengguna'], true)) {
    $data['name'] = $role->name;
}
        DB::transaction(function () use ($data, $role) {
$role->update([
    'name' => $data['name'],
    'description' => $data['description'] ?? null,
    'icon' => $data['icon'],
    'color' => strtolower($data['color']),
]);
            $role->syncPermissions(
                Permission::whereIn('id', $data['permission'] ?? [])->get()
            );
        });

        return redirect()->route('roles.index')->with('success', 'Role berhasil diperbarui.');
    }

public function destroy(Role $role)
{
    if (in_array($role->name, ['admin', 'pekerja', 'pengguna'], true)) {
        return back()->with('error', 'Role inti tidak dapat dihapus.');
    }

    if ($role->users()->exists()) {
        return back()->with('error', 'Role masih dipakai oleh pengguna.');
    }

    $role->delete();

    return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus.');
}

    private function availableIcons(): array
{
    return collect(File::files(public_path('icons/roles')))
        ->filter(fn ($f) => strtolower($f->getExtension()) === 'svg')
        ->map(fn ($f) => $f->getFilename())
        ->sort()
        ->values()
        ->all();
}

public function move(Role $role, string $direction)
{
    DB::transaction(function () use ($role, $direction) {
        $roles = Role::orderBy('position')->orderBy('id')->lockForUpdate()->get();

        // rapikan dulu supaya urutan selalu 1,2,3...
        $roles->each(fn ($r, $i) => $r->position = $i + 1);

        $index = $roles->search(fn ($r) => $r->id === $role->id);
        $swap  = $direction === 'up' ? $index - 1 : $index + 1;

        if (isset($roles[$swap])) {
            [$roles[$index]->position, $roles[$swap]->position] =
                [$roles[$swap]->position, $roles[$index]->position];
        }

        $roles->each->save();
    });

    return back();
}

}