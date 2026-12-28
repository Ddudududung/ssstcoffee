<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the landing page renders with SSST Coffee elements.
     */
    public function test_landing_page_renders_successfully(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Start');
        $response->assertSee('with');
        $response->assertSee('Titik singgah,');
        $response->assertSee('Ringkas,');
        $response->assertSee('familiar.');
        $response->assertSee('Bawa pulang');
        $response->assertSee('yang lain.');
        $response->assertSee('07.00');
        $response->assertSee('21.00');
        $response->assertSee('#AlwaySSST');
        $response->assertSee('data-nearest-trigger', false);
        $response->assertSee('data-nearest-area', false);
        $response->assertSee('Atau pilih area kamu…');
    }
}

