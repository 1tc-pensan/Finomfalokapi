<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Dish;

class IndexTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_index(): void
    {
        Dish::factory()->count(3)->create();
        $response = $this->getJson('/api/dishes');
        $response->assertStatus(200)
            ->assertJsonCount(3);
    }
}
