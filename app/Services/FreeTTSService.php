<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class FreeTTSService
{
    private array $voices = [
        'ms' => 'ms-MY-YasminNeural',
        'en' => 'ultra-en-Selena',
        'ar' => 'ultra-ar-Faisal',
        'zh' => 'prime-zh-Tinglan',
        'es' => 'prime-es-Vega',
        'fr' => 'prime-fr-Isabelle',
        'ja' => 'prime-ja-Saku',
        'ko' => 'prime-ko-Daon',
        'id' => 'prime-id-Laras',
    ];

    public function generate(string $text, string $language = 'ms'): string
    {
        $text = trim($text);

        if ($text === '') {
            throw new RuntimeException('Text content cannot be empty.');
        }

        if (mb_strlen($text) > 5000) {
            throw new RuntimeException('Text exceeds the 5000-character FreeTTS limit.');
        }

        $voice = $this->voices[$language] ?? $this->voices['ms'];

        $apiKey = config('services.freetts.api_key');

        if (!$apiKey) {
            throw new RuntimeException('FreeTTS API key is not configured.');
        }

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'Accept' => 'application/json',
        ])->timeout(60)->post(config('services.freetts.url'), [
            'text' => $text,
            'voice' => $voice,
            'rate' => '+0%',
            'pitch' => '+0Hz',
        ]);

        if (!$response->successful()) {
            throw new RuntimeException(
                'FreeTTS generation failed: ' . $response->body()
            );
        }

        $fileId = $response->json('file_id');

        if (!$fileId) {
            throw new RuntimeException('FreeTTS did not return an audio file ID.');
        }

        $audioResponse = Http::timeout(60)->get(
            'https://freetts.org/api/audio/' . urlencode($fileId)
        );

        if (!$audioResponse->successful()) {
            throw new RuntimeException('Unable to download generated audio.');
        }

        return $audioResponse->body();
    }
}
