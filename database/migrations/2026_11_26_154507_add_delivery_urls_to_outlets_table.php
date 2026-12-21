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
        Schema::table('outlets', function (Blueprint $table) {
            $table->string('grabfood_url')->nullable()->after('maps_url');
            $table->string('gofood_url')->nullable()->after('grabfood_url');
            $table->string('shopeefood_url')->nullable()->after('gofood_url');
            // koordinat untuk kalkulasi jarak terdekat di browser
            $table->decimal('latitude', 10, 7)->nullable()->after('shopeefood_url');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('outlets', function (Blueprint $table) {
            $table->dropColumn(['grabfood_url', 'gofood_url', 'shopeefood_url', 'latitude', 'longitude']);
        });
    }
};
