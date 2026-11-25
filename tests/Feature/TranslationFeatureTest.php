<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TranslationFeatureTest extends TestCase
{
    public function test_user_can_switch_locale_between_id_and_en(): void
    {
        $responseEn = $this->from('/')->get(route('locale.switch', 'en'));
        $responseEn->assertRedirect('/');
        $responseEn->assertSessionHas('app_locale', 'en');

        $responseId = $this->from('/')->get(route('locale.switch', 'id'));
        $responseId->assertRedirect('/');
        $responseId->assertSessionHas('app_locale', 'id');
    }

    public function test_translate_endpoint_translates_bidirectional_id_and_en(): void
    {
        Http::fake([
            'translate.googleapis.com/*' => Http::response([
                [
                    ['Cybersecurity is critical for modern infrastructure.', 'Keamanan siber sangat penting bagi infrastruktur modern.'],
                ],
            ], 200),
        ]);

        $response = $this->postJson(route('translate.text'), [
            'text' => 'Keamanan siber sangat penting bagi infrastruktur modern.',
            'source_lang' => 'id',
            'target_lang' => 'en',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'source_lang' => 'id',
                'target_lang' => 'en',
                'translated_text' => 'Cybersecurity is critical for modern infrastructure.',
            ]);
    }
}
