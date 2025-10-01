<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use JsonException;

class Json implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param array<string, mixed> $attributes
     * @throws JsonException
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): array
    {
        // Eğer value zaten array ise, direkt döndür
        if (is_array($value)) {
            return $value;
        }
        
        // Eğer value null ise, boş array döndür
        if (is_null($value)) {
            return [];
        }
        
        // Eğer value string ise
        if (is_string($value)) {
            // Boş string ise boş array döndür
            if (empty($value)) {
                return [];
            }
            
            // JSON olup olmadığını kontrol et
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            } else {
                // JSON değilse veya decode başarısızsa, default değer döndür
                return [
                    'en' => $value,
                    'tr' => $value,
                    'ru' => $value
                ];
            }
        }
        
        // Diğer durumlar için boş array
        return [];
    }

    /**
     * Prepare the given value for storage.
     *
     * @param array<string, mixed> $attributes
     * @throws JsonException
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): string|false
    {
        return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
