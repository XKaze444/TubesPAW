<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->unsignedInteger('pickup_fee')->default(0)->after('price_snapshot');
        });

        // Tiket dijemput yang belum dibayar ikut kena ongkir 7.500.
        // Tiket yang sudah dibayar tidak diubah supaya nominalnya tetap sama.
        DB::table('tickets')
            ->where('pickup_method', 'dijemput')
            ->where('payment_status', 'belum_bayar')
            ->update([
                'pickup_fee'  => 7500,
                'total_price' => DB::raw('total_price + 7500'),
            ]);
    }

    public function down(): void
    {
        DB::table('tickets')
            ->where('pickup_method', 'dijemput')
            ->where('payment_status', 'belum_bayar')
            ->where('pickup_fee', 7500)
            ->update(['total_price' => DB::raw('total_price - 7500')]);

        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('pickup_fee');
        });
    }
};
