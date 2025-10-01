<?php

namespace App\Services\Maps;

use GuzzleHttp\Client;

class GoogleRoutesService
{
    public function __construct(private readonly Client $http = new Client()) {}

    public function computeRoute(array $origin, array $destination): ?array
    {
        $apiKey = config('maps.google_routes_api_key');
        if (!$apiKey) { return null; }

        $url = 'https://routes.googleapis.com/directions/v2:computeRoutes';
        $headers = [
            'X-Goog-Api-Key' => $apiKey,
            'X-Goog-FieldMask' => 'routes.distanceMeters,routes.duration,routes.polyline.encodedPolyline',
            'Content-Type' => 'application/json'
        ];

        $body = [
            'origin' => [ 'location' => [ 'latLng' => [ 'latitude' => $origin['lat'], 'longitude' => $origin['lng'] ] ] ],
            'destination' => [ 'location' => [ 'latLng' => [ 'latitude' => $destination['lat'], 'longitude' => $destination['lng'] ] ] ],
            'travelMode' => 'DRIVE',
            'routingPreference' => 'TRAFFIC_AWARE'
        ];

        $resp = $this->http->post($url, [ 'headers' => $headers, 'json' => $body ]);
        $json = json_decode((string)$resp->getBody(), true);
        return $json['routes'][0] ?? null;
    }
}


