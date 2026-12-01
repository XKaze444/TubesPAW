<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatRequest;
use App\Models\Cat;
use Illuminate\Support\Facades\Gate;

class CatController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Cat::class);

        $cats = auth()->user()->cats()->latest()->get();

        return view('pengguna.cats.index', compact('cats'));
    }

    public function create()
    {
        Gate::authorize('create', Cat::class);

        return view('pengguna.cats.create');
    }

    public function store(CatRequest $request)
    {
        Gate::authorize('create', Cat::class);

        auth()->user()->cats()->create($request->validated());

        return redirect()->route('pengguna.cats.index')
            ->with('success', 'Data kucing berhasil ditambahkan.');
    }

    public function edit(Cat $cat)
    {
        Gate::authorize('update', $cat);

        return view('pengguna.cats.edit', compact('cat'));
    }

    public function update(CatRequest $request, Cat $cat)
    {
        Gate::authorize('update', $cat);

        $cat->update($request->validated());

        return redirect()->route('pengguna.cats.index')
            ->with('success', 'Data kucing berhasil diperbarui.');
    }

    public function destroy(Cat $cat)
    {
        Gate::authorize('delete', $cat);

        // Tiket (termasuk yang soft delete) masih nyimpen cat_id, jadi kucing ga boleh dihapus
        if ($cat->tickets()->withTrashed()->exists()) {
            return back()->with('error', 'Kucing ini sudah punya riwayat tiket, jadi tidak bisa dihapus.');
        }

        $cat->delete();

        return redirect()->route('pengguna.cats.index')
            ->with('success', 'Data kucing berhasil dihapus.');
    }
}