<?php

namespace App\Http\Controllers;

use App\Enums\ServiceType;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroomingServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('type', ServiceType::Grooming->value)
            ->orderBy('price')
            ->get();

        return view('kelola-grooming.index', compact('services'));
    }

    public function create()
    {
        return view('kelola-grooming.create');
    }

    public function store(Request $request)
    {
        Service::create([
            ...$this->validated($request),
            'type' => ServiceType::Grooming,
        ]);

        return redirect()->route('kelola-grooming.index')
            ->with('success', 'Layanan grooming berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        $this->ensureGrooming($service);

        return view('kelola-grooming.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $this->ensureGrooming($service);

        $service->update($this->validated($request, $service));

        return redirect()->route('kelola-grooming.index')
            ->with('success', 'Layanan grooming berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $this->ensureGrooming($service);

        // FK tickets.service_id = restrictOnDelete, jadi cek dulu (termasuk tiket soft-deleted)
        if ($service->tickets()->withTrashed()->exists()) {
            return back()->with('error', 'Layanan ini sudah punya riwayat tiket. Nonaktifkan saja, jangan dihapus.');
        }

        $service->delete();

        return redirect()->route('kelola-grooming.index')
            ->with('success', 'Layanan grooming berhasil dihapus.');
    }

    private function ensureGrooming(Service $service): void
    {
        abort_unless($service->type === ServiceType::Grooming, 404);
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('services', 'name')
                    ->where('type', ServiceType::Grooming->value)
                    ->ignore($service?->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'price'       => ['required', 'integer', 'min:0', 'max:10000000'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}