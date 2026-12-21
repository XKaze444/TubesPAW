<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// Hapus akun = soft delete + data pribadi disamarkan.
// Baris user tetap ada supaya riwayat tiket, transaksi, dan ulasan tidak ikut hilang.
class AccountDeleter
{
    // Alasan akun belum boleh dihapus, atau null kalau boleh
    public function blocker(User $user): ?string
    {
        if ($user->hasRole('admin') && User::role('admin')->count() <= 1) {
            return 'Admin terakhir tidak bisa dihapus.';
        }

        if ($user->tickets()->berjalan()->exists()) {
            return 'Akun masih punya tiket berjalan. Selesaikan pembayaran atau batalkan tiketnya dulu.';
        }

        $working = Ticket::where('worker_id', $user->id)
            ->whereIn('status', [
                TicketStatus::Menunggu->value, TicketStatus::Diambil->value,
                TicketStatus::Dikerjakan->value, TicketStatus::Dieskalasi->value,
            ])
            ->exists();

        return $working
            ? 'Akun masih memegang tiket yang belum selesai. Selesaikan atau alihkan dulu.'
            : null;
    }

    public function delete(User $user): void
    {
        $files = collect([$user->photo_path])
            ->merge($user->cats()->pluck('photo_path'))
            ->filter()
            ->all();

        DB::transaction(function () use ($user) {
            // Data kontak di tiket lama
            Ticket::withTrashed()->where('user_id', $user->id)->update([
                'contact_name'     => 'Akun dihapus',
                'contact_phone'    => '-',
                'address'          => null,
                'notes'            => null,
                'food_notes'       => null,
                'medication_notes' => null,
            ]);

            // Kucing yang punya tiket harus tetap ada (dipakai riwayat), sisanya dihapus
            $user->cats()->whereDoesntHave('tickets', fn ($q) => $q->withTrashed())->delete();
            $user->cats()->update(['photo_path' => null, 'special_notes' => null]);

            $user->notifications()->delete();
            $user->syncRoles([]);
            $user->syncPermissions([]);

            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            DB::table('sessions')->where('user_id', $user->id)->delete();

            // Email diganti supaya email aslinya bisa dipakai daftar lagi
            $user->forceFill([
                'name'              => 'Akun dihapus',
                'email'             => "deleted-{$user->id}@deleted.invalid",
                'email_verified_at' => null,
                'password'          => Str::random(40),
                'remember_token'    => null,
                'photo_path'        => null,
            ])->save();

            $user->delete();
        });

        Storage::disk('public')->delete($files);
    }
}
