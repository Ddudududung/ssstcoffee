<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->string('tokopedia_url')->nullable()->after('description');
            $table->string('shopee_url')->nullable()->after('tokopedia_url');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->timestamp('po_starts_at')->nullable()->after('price');
            $table->timestamp('po_ends_at')->nullable()->after('po_starts_at');
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn(['tokopedia_url', 'shopee_url']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['po_starts_at', 'po_ends_at']);
        });
    }
};
