<?php

namespace App\Http\Controllers\APIs;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PlacesController
{
    public function autocomplete(Request $request): JsonResponse
    {
        $data = $request->validate([
            'input' => 'required|string|min:1',
            'languageCode' => 'nullable|string',
            'includedRegionCodes' => 'array',
            'includedRegionCodes.*' => 'string|size:2',
            'locationBias' => 'nullable|array',
            'sessionToken' => 'nullable|string',
        ]);

        $apiKey = config('services.google.api_key');
        if (!$apiKey) {
            return response()->json(['ok' => false, 'error' => 'Google API key not configured'], 500);
        }

        $payload = [
            'input' => $data['input'],
        ];
        if (!empty($data['languageCode'])) $payload['languageCode'] = $data['languageCode'];
        if (!empty($data['includedRegionCodes'])) $payload['includedRegionCodes'] = $data['includedRegionCodes'];
        if (!empty($data['locationBias'])) $payload['locationBias'] = $data['locationBias'];
        if (!empty($data['sessionToken'])) $payload['sessionToken'] = $data['sessionToken'];

        try {
            $resp = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'X-Goog-Api-Key' => $apiKey,
                    'X-Goog-FieldMask' => 'suggestions.placePrediction.placeId,suggestions.placePrediction.text'
                ])->post('https://places.googleapis.com/v1/places:autocomplete', $payload);

            if (!$resp->ok()) {
                return response()->json(['ok' => false, 'status' => $resp->status(), 'error' => $resp->body()], $resp->status());
            }

            $json = $resp->json();
            $sugs = [];
            foreach ((array)($json['suggestions'] ?? []) as $s) {
                if (!empty($s['placePrediction'])) {
                    $pp = $s['placePrediction'];
                    $sugs[] = [
                        'placeId' => $pp['placeId'] ?? null,
                        'text' => $pp['text']['text'] ?? '',
                    ];
                }
            }
            return response()->json(['ok' => true, 'suggestions' => $sugs]);
        } catch (\Throwable $e) {
            Log::error('Places autocomplete error', ['e' => $e->getMessage()]);
            return response()->json(['ok' => false, 'error' => 'Autocomplete failed'], 500);
        }
    }

    public function details(Request $request): JsonResponse
    {
        $data = $request->validate([
            'placeId' => 'required|string',
            'languageCode' => 'nullable|string',
            'sessionToken' => 'nullable|string',
        ]);

        $apiKey = config('services.google.api_key');
        if (!$apiKey) {
            return response()->json(['ok' => false, 'error' => 'Google API key not configured'], 500);
        }

        // places/{placeId}?fields=... (v1 supports fields param)
        $fields = 'id,placeId,displayName,formattedAddress,location';
        $place = $data['placeId'];
        $url = 'https://places.googleapis.com/v1/places/' . urlencode($place) . '?fields=' . urlencode($fields);
        if (!empty($data['languageCode'])) {
            $url .= '&languageCode=' . urlencode($data['languageCode']);
        }
        if (!empty($data['sessionToken'])) {
            $url .= '&sessionToken=' . urlencode($data['sessionToken']);
        }

        try {
            $resp = Http::withHeaders([
                'X-Goog-Api-Key' => $apiKey,
            ])->get($url);

            if (!$resp->ok()) {
                return response()->json(['ok' => false, 'status' => $resp->status(), 'error' => $resp->body()], $resp->status());
            }

            $j = $resp->json();
            $lat = data_get($j, 'location.latitude');
            $lng = data_get($j, 'location.longitude');
            $addr = data_get($j, 'formattedAddress');
            $name = data_get($j, 'displayName.text');

            return response()->json([
                'ok' => true,
                'placeId' => $j['placeId'] ?? null,
                'address' => $addr ?: $name,
                'lat' => $lat,
                'lng' => $lng,
            ]);
        } catch (\Throwable $e) {
            Log::error('Places details error', ['e' => $e->getMessage()]);
            return response()->json(['ok' => false, 'error' => 'Details failed'], 500);
        }
    }
}

