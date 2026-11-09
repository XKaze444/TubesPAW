{{-- resources/views/components/navbar.blade.php --}}
{{-- Pakai di layout: @include('components.navbar') atau <x-navbar /> --}}
<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

<header class="nav">
    <a class="nav-brand" href="{{ url('/dashboard') }}">Welcome!</a>

    <nav class="nav-links" aria-label="Navigasi utama">
        <a href="{{ url('/dashboard') }}"
           @if (request()->is('dashboard*')) aria-current="page" @endif>Dashboard</a>

@if (auth()->user()->hasRole('admin'))
    <a href="{{ route('roles.index') }}"
       @if (request()->routeIs('roles.*')) aria-current="page" @endif>Role</a>
@endif

@if (auth()->user()->hasRole('admin'))
<a href="{{ route('pengguna.index') }}"
   @if (request()->routeIs('pengguna.*')) aria-current="page" @endif>Daftar Pengguna</a>
@endif

@if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('pekerja'))
    <a href="{{ url('/todo') }}"
       @if (request()->is('todo*')) aria-current="page" @endif>
        To Do List
    </a>
@endif

        <a href="{{ url('/article') }}"
           @if (request()->is('article*')) aria-current="page" @endif>Article</a>

        <a href="{{ url('/about') }}"
           @if (request()->is('about*')) aria-current="page" @endif>About Us</a>

    </nav>


<div class="nav-end">
    <a class="nav-action" href="{{ url('/wash-now') }}"
       @if (request()->is('wash-now*')) aria-current="page" @endif>Create</a>

<a class="nav-icon" href="{{ route('profile') }}" aria-label="Profile"
   @if (request()->routeIs('profile')) aria-current="page" @endif>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
        </svg>
    </a>
</div>

</form>
</header>