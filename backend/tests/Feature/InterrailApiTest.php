<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InterrailApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_can_list_all_destinations(): void
    {
        $response = $this->getJson('/api/destinations');

        $response->assertOk()
            ->assertJsonCount(31, 'data');
    }

    public function test_can_filter_one_country_destinations(): void
    {
        $response = $this->getJson('/api/destinations?area_type=one_country');

        $response->assertOk()
            ->assertJsonCount(30, 'data');
    }

    public function test_global_destination_has_flex_and_continuous_passes(): void
    {
        $response = $this->getJson('/api/destinations/global');

        $response->assertOk()
            ->assertJsonPath('data.slug', 'global')
            ->assertJsonPath('data.area_type', 'global')
            ->assertJsonPath('data.available_validity_types', ['flex', 'continuous'])
            ->assertJsonPath('data.available_age_groups', ['adult', 'youth', 'senior'])
            ->assertJsonCount(60, 'data.passes');
    }

    public function test_germany_has_twin_and_no_senior_passes(): void
    {
        $response = $this->getJson('/api/destinations/nemetorszag');

        $response->assertOk()
            ->assertJsonPath('data.slug', 'nemetorszag')
            ->assertJsonPath('data.category.code', 'G')
            ->assertJsonPath('data.available_age_groups', ['adult', 'youth', 'twin'])
            ->assertJsonPath('data.min_adult_price', 223)
            ->assertJsonCount(36, 'data.passes');
    }

    public function test_can_filter_passes_by_age_group_and_class(): void
    {
        $response = $this->getJson('/api/passes?destination=ausztria&age_group=youth&travel_class=2');

        $response->assertOk()
            ->assertJsonCount(8, 'data')
            ->assertJsonPath('data.0.age_group', 'youth')
            ->assertJsonPath('data.0.travel_class', 2);
    }

    public function test_can_list_price_categories(): void
    {
        $response = $this->getJson('/api/categories');

        $response->assertOk()
            ->assertJsonCount(8, 'data');
    }

    public function test_unknown_destination_returns_404(): void
    {
        $response = $this->getJson('/api/destinations/non-existent-country');

        $response->assertNotFound();
    }
}
