<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Alamat syarikat berstandard: address = Alamat 1, tambah Alamat 2, Poskod, Daerah.
 * Lajur baharu nullable supaya rekod sedia ada tidak rosak.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('address_line2')->nullable()->after('address');
            $table->char('postcode', 5)->nullable()->after('address_line2');
            $table->string('district', 80)->nullable()->after('city');
        });

        // Selaraskan nama negeri lama dengan senarai baharu
        DB::table('companies')->where('state', 'Kuala Lumpur')->update(['state' => 'W.P. Kuala Lumpur']);
        DB::table('companies')->where('state', 'Putrajaya')->update(['state' => 'W.P. Putrajaya']);
        DB::table('companies')->where('state', 'Labuan')->update(['state' => 'W.P. Labuan']);
        DB::table('companies')->where('state', 'Penang')->update(['state' => 'Pulau Pinang']);
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['address_line2', 'postcode', 'district']);
        });
    }
};
