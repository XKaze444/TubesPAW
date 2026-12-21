<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AccountDeleter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $role = $user->roles()->first();

        return view('profile.index', compact('user', 'role'));
    }

    public function edit(Request $request)
    {
        $user = $request->user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        
        $user = $request->user();
        $changingPassword = $request->filled('password');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'current_password' => $changingPassword
                ? ['required', 'current_password']
                : ['nullable'],

            'password' => [
                'nullable',
                'confirmed',
                'different:current_password',
                Password::min(8),
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'current_password.required_with' => 'Password lama wajib diisi untuk mengganti password.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

       if ($changingPassword) {
         $user->password = $data['password'];
}

        if ($request->hasFile('photo')) {
            if ($user->photo_path) {
                Storage::disk('public')->delete($user->photo_path);
            }

            $user->photo_path = $request->file('photo')->store('profiles', 'public');
        }
        $user->save();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroy(Request $request, AccountDeleter $deleter)
    {
        $request->validateWithBag('deleteAccount', [
            'delete_password' => ['required', 'current_password'],
        ], [
            'delete_password.required' => 'Masukkan password untuk menghapus akun.',
            'delete_password.current_password' => 'Password tidak sesuai.',
        ]);

        $user = $request->user();

        if ($reason = $deleter->blocker($user)) {
            return back()->with('error', $reason);
        }

        Auth::logout();
        $deleter->delete($user);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Akun berhasil dihapus.');
    }
}
