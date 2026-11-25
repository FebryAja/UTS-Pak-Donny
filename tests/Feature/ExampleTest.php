<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        Http::fake([
            'https://dev.to/*' => Http::response([], 200),
            'https://hn.algolia.com/*' => Http::response(['hits' => []], 200),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('CyberPost');
    }
}
