<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\PcComponent;

class PCBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_components()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(); 
        PcComponent::create([
            'product_id' => $product->id,
            'component_type' => 'processor',
            // 'socket' => 'AM4', // Socket is likely in specs or shared columns
            'compatibility_info' => json_encode(['socket' => 'AM4', 'cores' => 6])
        ]);

        $response = $this->getJson('/api/pc-builder/components/processor');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     '*' => ['id', 'component_type', 'product']
                 ]);
    }

    public function test_compatibility_check()
    {
        $user = User::factory()->create();
        
        // 1. Create Processor (AM4)
        $cpuProduct = Product::factory()->create();
        $cpu = PcComponent::create([
            'product_id' => $cpuProduct->id,
            'component_type' => 'processor',
            'compatibility_info' => ['socket' => 'AM4'] // Casts should handle array to JSON conversion on save if configured
        ]);

        // 2. Create Compatible Motherboard (AM4)
        $mbProduct = Product::factory()->create();
        $mb = PcComponent::create([
            'product_id' => $mbProduct->id,
            'component_type' => 'motherboard',
            'compatibility_info' => ['socket' => 'AM4']
        ]);

        // Check Compatibility (Should Pass)
        $response = $this->postJson('/api/pc-builder/check-compatibility', [
            'components' => [$cpu->id, $mb->id]
        ]);

        $response->assertStatus(200)
                 ->assertJson(['compatible' => true]);

        // 3. Create Incompatible Motherboard (LGA1700)
        $mbIncompatibleProduct = Product::factory()->create();
        $mbIncompatible = PcComponent::create([
            'product_id' => $mbIncompatibleProduct->id,
            'component_type' => 'motherboard',
            'compatibility_info' => ['socket' => 'LGA1700']
        ]);

        // Check Compatibility (Should Fail)
        $responseFail = $this->postJson('/api/pc-builder/check-compatibility', [
            'components' => [$cpu->id, $mbIncompatible->id]
        ]);

        $responseFail->assertStatus(200)
                     ->assertJson(['compatible' => false]);
    }
}
