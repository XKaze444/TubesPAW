<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use App\Services\AccountDeleter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PenggunaController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('name')->get();
$roles = Role::withCount('users')->orderBy('position')->orderBy('id')->get();

        // Satu grup per role di database
        $groups = [];
        foreach ($roles as $role) {
            $groups[$role->name] = [
                'role'  => $role,
                'label' => 'Daftar ' . ucfirst($role->name),
                'users' => collect(),
            ];
        }

        foreach ($users as $user) {
            $key = $this->primaryRole($user, $roles);

            if (isset($groups[$key])) {
                $groups[$key]['users']->push($user);
            }
        }

        return view('pengguna.index', compact('groups', 'users'));
    }

    public function create()
    {
        $roles = Role::orderBy('position')->orderBy('id')->get();

        return view('pengguna.create', compact('roles'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()?->hasRole('admin'), 403);
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role'     => ['required', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);
        $user->syncRoles($data['role']);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        $user->load('roles')->loadCount(['cats', 'tickets']);

        $roleName = $this->primaryRole($user);
        $role = Role::where('name', $roleName)->first();

        // Jumlah tiket yang pernah dikerjakan user ini sebagai pekerja
        $handledCount = Ticket::where('worker_id', $user->id)->count();

        return view('pengguna.show', compact('user', 'roleName', 'role', 'handledCount'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('position')->orderBy('id')->get();
        $currentRole = $this->primaryRole($user);

        return view('pengguna.edit', compact('user', 'roles', 'currentRole'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless(auth()->user()?->hasRole('admin'), 403);
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'role'     => ['required', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ]);

        if ($user->id === auth()->id() && $data['role'] !== 'admin') {
            return back()->withInput()->with('error', 'Kamu tidak bisa menurunkan role akunmu sendiri.');
        }

        if ($this->isLastAdmin($user) && $data['role'] !== 'admin') {
            return back()->withInput()->with('error', 'Admin terakhir tidak bisa diturunkan rolenya.');
        }

        $user->name  = $data['name'];
        $user->email = $data['email'];

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();
        $user->syncRoles($data['role']);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user, AccountDeleter $deleter)
    {
        abort_unless(auth()->user()?->hasRole('admin'), 403);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        if ($reason = $deleter->blocker($user)) {
            return back()->with('error', $reason);
        }

        $deleter->delete($user);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    // Role diurutkan: admin, pekerja, pengguna, lalu role lain sesuai urutan dibuat
private function orderedRoles(): Collection
{
    return Role::orderBy('position')->orderBy('id')->get();
}

    // Role "utama" user = role pertama miliknya menurut urutan di atas.
    // Tanpa role dianggap pengguna.
    private function primaryRole(User $user, ?Collection $roles = null): string
    {
        $roles ??= $this->orderedRoles();
        $names = $user->roles->pluck('name');

        foreach ($roles as $role) {
            if ($names->contains($role->name)) {
                return $role->name;
            }
        }

        return 'pengguna';
    }

    private function isLastAdmin(User $user): bool
    {
        return $user->hasRole('admin') && User::role('admin')->count() <= 1;
    }
}