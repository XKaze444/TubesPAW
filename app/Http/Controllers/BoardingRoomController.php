<?php

namespace App\Http\Controllers;

use App\Enums\ServiceType;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BoardingRoomController extends Controller
{
    public function index()
    {
        $rooms = Service::where('type', ServiceType::Penitipan->value)
            ->orderBy('price')
            ->get();

        return view('kelola-penitipan.index', compact('rooms'));
    }

    public function create()
    {
        return view('kelola-penitipan.create');
    }

    public function store(Request $request)
    {
        Service::create([
            ...$this->validated($request),
            'type' => ServiceType::Penitipan,
        ]);

        return redirect()->route('kelola-penitipan.index')
            ->with('success', 'Kamar penitipan berhasil ditambahkan.');
    }

    public function edit(Service $room)
    {
        $this->ensureBoarding($room);

        return view('kelola-penitipan.edit', compact('room'));
    }

    public function update(Request $request, Service $room)
    {
        $this->ensureBoarding($room);

        $room->update($this->validated($request, $room));

        return redirect()->route('kelola-penitipan.index')
            ->with('success', 'Kamar penitipan berhasil diperbarui.');
    }

    public function destroy(Service $room)
    {
        $this->ensureBoarding($room);

        // FK tickets.service_id = restrictOnDelete, jadi cek dulu (termasuk tiket soft-deleted)
        if ($room->tickets()->withTrashed()->exists()) {
            return back()->with('error', 'Kamar ini sudah punya riwayat tiket. Nonaktifkan saja, jangan dihapus.');
        }

        $room->delete();

        return redirect()->route('kelola-penitipan.index')
            ->with('success', 'Kamar penitipan berhasil dihapus.');
    }

    private function ensureBoarding(Service $room): void
    {
        abort_unless($room->type === ServiceType::Penitipan, 404);
    }

    private function validated(Request $request, ?Service $room = null): array
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('services', 'name')
                    ->where('type', ServiceType::Penitipan->value)
                    ->ignore($room?->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'price'       => ['required', 'integer', 'min:0', 'max:10000000'],
            'capacity'    => ['nullable', 'integer', 'min:0', 'max:1000'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}