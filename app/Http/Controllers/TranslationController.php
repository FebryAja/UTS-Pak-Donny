<?php

namespace App\Http\Controllers;

use App\Services\TranslationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class TranslationController extends Controller
{
    public function __construct(private readonly TranslationService $translationService)
    {
    }

    /**
     * Mengubah bahasa tampilan antarmuka portal (ID <-> EN) di session.
     */
    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        $locale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        $request->session()->put('app_locale', $locale);

        return back()->with(
            'success',
            $locale === 'en'
                ? 'Portal language switched to English (EN).'
                : 'Bahasa portal diubah ke Bahasa Indonesia (ID).'
        );
    }

    /**
     * Endpoint JSON untuk menerjemahkan teks / artikel dua arah (ID <-> EN) secara real-time.
     */
    public function translateText(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required_without:fields', 'nullable', 'string', 'max:15000'],
            'fields' => ['required_without:text', 'nullable', 'array', 'max:30'],
            'fields.*' => ['nullable', 'string', 'max:15000'],
            'source_lang' => ['nullable', 'in:id,en'],
            'target_lang' => ['required', 'in:id,en'],
        ]);

        $fields = $validated['fields'] ?? null;
        if (is_array($fields) && collect($fields)->sum(
            fn ($value) => is_string($value) ? mb_strlen($value) : 0
        ) > 20000) {
            return response()->json([
                'success' => false,
                'message' => 'Total teks yang diterjemahkan maksimal 20.000 karakter per permintaan.',
            ], 422);
        }

        $targetLang = $validated['target_lang'];
        $sourceLang = $validated['source_lang'] ?? ($targetLang === 'id' ? 'en' : 'id');

        try {
            if (! empty($validated['fields']) && is_array($validated['fields'])) {
                $translatedFields = [];
                foreach ($validated['fields'] as $key => $value) {
                    $res = $this->translationService->translate((string) $value, $targetLang, $sourceLang);
                    $translatedFields[$key] = $res['translated_text'];
                }

                return response()->json([
                    'success' => true,
                    'source_lang' => $sourceLang,
                    'target_lang' => $targetLang,
                    'fields' => $translatedFields,
                ]);
            }

            $result = $this->translationService->translate(
                (string) ($validated['text'] ?? ''),
                $targetLang,
                $sourceLang
            );

            return response()->json([
                'success' => true,
                'source_lang' => $result['source_lang'],
                'target_lang' => $result['target_lang'],
                'translated_text' => $result['translated_text'],
                'provider' => $result['provider'],
            ]);
        } catch (RuntimeException) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan terjemahan sedang tidak tersedia. Coba lagi beberapa saat.',
            ], 503);
        }
    }
}
