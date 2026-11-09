<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wash', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();                    // pelanggan
            $table->foreignId('worker_id')->nullable()->constrained('users')->nullOnDelete(); // pekerja yang mengambil
            $table->string('status')->default('menunggu'); // menunggu, dicuci, siap, ditolak
            $table->text('rejection_reason')->nullable();  // diisi kalau ditolak
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wash');
    }
};