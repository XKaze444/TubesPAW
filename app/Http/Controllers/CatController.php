<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatRequest;
use App\Models\Cat;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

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

    $data = $request->validated();

    if ($request->hasFile('photo')) {
        $data['photo_path'] = $request->file('photo')
            ->store('cats', 'public');
    }

    unset($data['photo']);

    auth()->user()->cats()->create($data);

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

    $data = $request->validated();

    if ($request->hasFile('photo')) {

        // Hapus foto lama jika tersedia
        if ($cat->photo_path) {
            Storage::disk('public')->delete($cat->photo_path);
        }

        // Simpan foto baru
        $data['photo_path'] = $request->file('photo')
            ->store('cats', 'public');
    }

    unset($data['photo']);

    $cat->update($data);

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