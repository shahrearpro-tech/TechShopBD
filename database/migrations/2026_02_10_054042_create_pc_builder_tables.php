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
        Schema::create('pc_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('component_type'); // processor, motherboard, ram, etc.
            $table->json('compatibility_info')->nullable(); // socket, chipset, etc.
            $table->integer('power_consumption_watts')->nullable();
            $table->string('form_factor')->nullable();
            
            // Specific fields for better querying
            $table->string('socket_type')->nullable(); // e.g., AM4, LGA1700
            $table->string('chipset')->nullable();
            $table->string('memory_type')->nullable(); // e.g., DDR4, DDR5
            $table->string('interface_type')->nullable(); // SATA, NVMe
            $table->integer('wattage')->nullable(); // For PSU or power consumption
            $table->string('storage_capacity')->nullable(); // For storage devices
            
            $table->timestamps();
        });

        Schema::create('component_compatibility_rules', function (Blueprint $table) {
            $table->id();
            $table->string('component_type_1');
            $table->string('component_type_2');
            $table->json('compatibility_rule'); // e.g., {"socket_type": "must_match"}
            $table->timestamps();
        });

        Schema::create('pc_builds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('build_name')->nullable();
            $table->string('build_category')->nullable(); // gaming, workstation
            $table->decimal('total_price', 15, 2)->default(0);
            $table->integer('total_wattage')->default(0);
            $table->boolean('is_public')->default(false);
            $table->string('share_token')->unique()->nullable();
            $table->string('status')->default('draft'); // draft, completed, ordered
            $table->timestamps();
        });

        Schema::create('pc_build_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pc_build_id')->constrained()->cascadeOnDelete();
            $table->string('component_type');
            $table->foreignId('product_id')->constrained()->cascadeOnDelete(); // The product being used
            $table->integer('quantity')->default(1);
            $table->decimal('price_at_time', 15, 2);
            $table->timestamps();
        });

        Schema::create('pc_build_templates', function (Blueprint $table) {
            $table->id();
            $table->string('template_name');
            $table->string('category');
            $table->decimal('price_range_min', 15, 2)->nullable();
            $table->decimal('price_range_max', 15, 2)->nullable();
            $table->text('recommended_use_case')->nullable();
            $table->json('components'); // List of component product IDs or specs
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pc_build_templates');
        Schema::dropIfExists('pc_build_components');
        Schema::dropIfExists('pc_builds');
        Schema::dropIfExists('component_compatibility_rules');
        Schema::dropIfExists('pc_components');
    }
};
