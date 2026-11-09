<?php

namespace App\Http\Controllers;

use App\Models\Wash;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        return view('todo', [
            'menunggu' => Wash::with('user')->where('status', Wash::MENUNGGU)->oldest()->get(),
            'dicuci' => Wash::with(['user', 'worker'])->where('status', Wash::DICUCI)->oldest()->get(),
        ]);
    }

    public function take(Request $request, Wash $wash)
    {
        // Update dengan syarat status masih "menunggu", supaya dua pekerja
        // yang menekan tombol bersamaan tidak mengambil tiket yang sama.
        $updated = Wash::whereKey($wash->id)
            ->where('status', Wash::MENUNGGU)
            ->update([
                'status' => Wash::DICUCI,
                'worker_id' => $request->user()->id,
            ]);

        return back()->with('status', $updated
            ? "Tiket #{$wash->id} diambil, statusnya sekarang Sedang Dicuci."
            : "Tiket #{$wash->id} sudah diambil pekerja lain.");
    }
}