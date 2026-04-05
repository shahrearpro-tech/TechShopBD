<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw SQL to check and add columns if they don't exist
        DB::statement('ALTER TABLE product_images 
            ADD COLUMN IF NOT EXISTS `image_url` VARCHAR(1000) NULL AFTER `product_id`,
            MODIFY COLUMN `image_path` VARCHAR(255) NULL,
            ADD COLUMN IF NOT EXISTS `is_primary` TINYINT(1) NOT NULL DEFAULT 0 AFTER `image_path`,
            ADD COLUMN IF NOT EXISTS `display_order` INT NOT NULL DEFAULT 0 AFTER `is_primary`
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
            if (Schema::hasColumn('product_images', 'image_url')) {
                $table->dropColumn('image_url');
            }
            if (Schema::hasColumn('product_images', 'display_order')) {
                $table->dropColumn('display_order');
            }
        });
    }
};
