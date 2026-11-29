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

    public function test_translate_endpoint_rejects_an_oversized_batch(): void
    {
        $this->postJson(route('translate.text'), [
            'fields' => ['content' => str_repeat('a', 20001)],
            'source_lang' => 'id',
            'target_lang' => 'en',
        ])->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Total teks yang diterjemahkan maksimal 20.000 karakter per permintaan.',
            ]);
    }

    public function test_translate_endpoint_reports_provider_outages_instead_of_returning_original_text(): void
    {
        Http::fake([
            '*' => Http::response([], 503),
        ]);

        $this->postJson(route('translate.text'), [
            'text' => 'Teks yang perlu diterjemahkan.',
            'source_lang' => 'id',
            'target_lang' => 'en',
        ])->assertStatus(503)
            ->assertJson([
                'success' => false,
                'message' => 'Layanan terjemahan sedang tidak tersedia. Coba lagi beberapa saat.',
            ]);
    }
}
