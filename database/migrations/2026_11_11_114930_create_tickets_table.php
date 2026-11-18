<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('tickets', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique();            // contoh: TKT-20261111-0001

    // relasi
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('cat_id')->constrained()->restrictOnDelete();
    $table->foreignId('service_id')->constrained()->restrictOnDelete();
    $table->foreignId('worker_id')->nullable()->constrained('users')->nullOnDelete();

    $table->string('type');                      // ServiceType (denormalisasi buat filter cepat)
    $table->string('status')->default('menunggu'); // TicketStatus

    // data kontak dan antar/jemput
    $table->string('contact_name');
    $table->string('contact_phone');
    $table->string('pickup_method');             // PickupMethod
    $table->text('address')->nullable();         // wajib kalau dijemput
    $table->text('notes')->nullable();

    // khusus penitipan (nullable untuk grooming)
    $table->date('check_in_date')->nullable();
    $table->date('check_out_date')->nullable();
    $table->unsignedSmallInteger('total_days')->nullable();
    $table->text('food_notes')->nullable();
    $table->text('medication_notes')->nullable();

    // harga dan pembayaran
    $table->unsignedInteger('price_snapshot');
    $table->unsignedInteger('total_price');
    $table->string('payment_status')->default('belum_bayar'); // PaymentStatus
    $table->timestamp('paid_at')->nullable();

    // jejak waktu status
    $table->timestamp('taken_at')->nullable();
    $table->timestamp('started_at')->nullable();
    $table->timestamp('completed_at')->nullable();
    $table->timestamp('escalated_at')->nullable();

    // penolakan
    $table->text('rejection_reason')->nullable();
    $table->timestamp('rejected_at')->nullable();
    $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();

    $table->timestamps();
    $table->softDeletes();

    $table->index(['status', 'created_at']);     // buat query eskalasi
    $table->index(['type', 'check_in_date', 'check_out_date']); // buat cek kapasitas nanti
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
