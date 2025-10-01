<?php

namespace App\Services\AI;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiService
{
    protected Client $client;
    protected ?string $apiKey;
    protected ?string $modelName;
    protected ?string $baseUri;

    public function __construct()
    {
        $this->apiKey    = config('services.google.gemini_api_key');
        $this->modelName = config('services.google.gemini_model');      // Örn: 'gemini-1.5-flash'
        $this->baseUri   = config('services.google.gemini_base_uri');   // Örn: 'https://generativelanguage.googleapis.com/v1beta/'

        $this->client = new Client([
            'base_uri' => $this->baseUri,
        ]);
    }

    /**
     * Prompt metnini generateContent endpointine gönderip,
     * dönen cevabı (içinde ```json vb. varsa da) temizleyip dizi olarak döndürür.
     *
     * @param  string  $prompt
     * @return array
     * @throws GuzzleException
     * @throws Exception
     */
    public function generateContent(string $prompt): array
    {
        try {
            $endpoint = "models/{$this->modelName}:generateContent?key={$this->apiKey}";

            $response = $this->client->post($endpoint, [
                'json' => [
                    'contents' => [
                        [
                            'parts' => [
                                [ 'text' => $prompt ]
                            ]
                        ]
                    ]
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);

            // Yanıt örneği: { "candidates": [ { "content":{ "parts":[{"text":"..."}], "role":"model" } } ] }
            // Bu 'parts' alanından asıl text'i çekiyoruz
            $candidates = $data['candidates'][0] ?? [];
            // Bazı sürümlerde "parts" "content" objesinin içinde olabilir. Kontrol edelim:
            if (isset($candidates['content']['parts'])) {
                $parts = $candidates['content']['parts'];
            } elseif (isset($candidates['parts'])) {
                $parts = $candidates['parts'];
            } else {
                $parts = [];
            }

            $text = $parts[0]['text'] ?? '';

            // Ardından text içindeki ```json ...``` bloklarını ve fazlalıkları temizleyip JSON diziye parse edelim
            return $this->cleanResponseText($text);

        } catch (Exception | GuzzleException $e) {
            Log::error('GeminiService error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * React'taki cleanResponseText mantığını PHP'ye uyarladık.
     *
     * 1) Code fence'leri (```json, ``` ) temizler.
     * 2) [ ... ] arasındaki metni bulmaya çalışır (başındaki ve sonundaki fazlalıkları siler).
     * 3) JSON olarak decode edip dizi şeklinde döndürür.
     *
     * Gelen cevap örneğin: "```json\n[\"Пример\"]\n```" gibi bir code fence'li metinse
     * sonunda sadece ["Пример"] haline getiriyoruz.
     */
    protected function cleanResponseText(string $text): array
    {
        try {
            // 1) Triple backtick ve "json" ibaresini temizle
            $cleanText = preg_replace('/```(json)?/i', '', $text);
            $cleanText = preg_replace('/```/', '', $cleanText);

            // 2) Başında [ öncesi, sonunda ] sonrası fazlalıkları temizle
            //    Örn: "some text [\"hello\"] more text" => "[\"hello\"]"
            $cleanText = preg_replace('/^[^\[]*\[/', '[', $cleanText);
            $cleanText = preg_replace('/\][^\]]*$/', ']', $cleanText);

            // 3) Gene de başında [ yoksa substring al
            if (!str_starts_with($cleanText, '[')) {
                $startIndex = strpos($cleanText, '[');
                $endIndex   = strrpos($cleanText, ']');
                if ($startIndex !== false && $endIndex !== false) {
                    $cleanText = substr($cleanText, $startIndex, $endIndex - $startIndex + 1);
                }
            }

            // 4) Şimdi JSON decode (örneğin ["Translated","Text"])
            return json_decode($cleanText, true, 512, JSON_THROW_ON_ERROR);

        } catch (\Exception $e) {
            throw new RuntimeException("Invalid JSON response: " . $e->getMessage());
        }
    }
}
