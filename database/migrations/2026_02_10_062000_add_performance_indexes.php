<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index('name');
            $table->index('stock_status');
            $table->index('is_featured');
            $table->index('is_new_arrival');
            $table->index('is_best_seller');
        });

        Schema::table('pc_components', function (Blueprint $table) {
            $table->index('component_type');
            $table->index('socket_type');
            $table->index('chipset');
            $table->index('memory_type');
            $table->index('interface_type');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['stock_status']);
            $table->dropIndex(['is_featured']);
            $table->dropIndex(['is_new_arrival']);
            $table->dropIndex(['is_best_seller']);
        });

        Schema::table('pc_components', function (Blueprint $table) {
            $table->dropIndex(['component_type']);
            $table->dropIndex(['socket_type']);
            $table->dropIndex(['chipset']);
            $table->dropIndex(['memory_type']);
            $table->dropIndex(['interface_type']);
        });
    }
};
