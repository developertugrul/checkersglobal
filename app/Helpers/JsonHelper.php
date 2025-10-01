<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;
use JsonException;
use RuntimeException;

class JsonHelper
{
    /**
     * Cleans unnecessary escape characters (backslashes) from JSON and encodes the data.
     *
     * @param array|string $data Input data (array or JSON string).
     * @return string Cleaned and optimized JSON string.
     */
    public static function cleanAndEncodeJson(array|string $data): string
    {
        try {
            // Decode if data is a string
            if (is_string($data)) {
                $data = json_decode($data, true, 512, JSON_THROW_ON_ERROR);

                if (!is_array($data)) {
                    throw new RuntimeException('Decoded JSON input is not an array.');
                }
            }

            // Encode JSON without unnecessary escape characters
            return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        } catch (JsonException | RuntimeException $exception) {
            // Log the error and return a valid JSON
            Log::error('JSON cleaning failed: ' . $exception->getMessage());
            return '{}';
        }
    }
}
