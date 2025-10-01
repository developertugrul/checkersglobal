<?php
declare(strict_types=1);

namespace App\Filters;

use App\Filters\Contracts\Filter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

/**
 * Ortak yardımcıları barındıran temel filtre sınıfı.
 * - Güvenli LIKE (escape)
 * - int|array normalizasyonu (tekil/dizi)
 * - tarih parse & aralıklar
 * - whereHas kısayolları
 * - büyük IN listeleri için chunk'lı orWhereIn
 */
abstract class QueryFilter implements Filter
{
    /**
     * Büyük IN listeleri için güvenli parça boyutu.
     */
    protected int $inChunkSize = 1000;

    /**
     * Güvenli LIKE araması için özel karakter kaçışları.
     */
    protected function escapeLike(string $value): string
    {
        // % ve _ joker karakterlerini kaçır
        return addcslashes($value, '%_\\');
    }

    /**
     * Tekil veya dizi gelen ID alanlarını normalize eder.
     *
     * @param int|array<int,int|string>|null $value
     * @return array<int,int>
     */
    protected function normalizeIds(int|array|null $value): array
    {
        if ($value === null) {
            return [];
        }
        $arr = is_array($value) ? $value : [$value];
        // int'e zorla, boş/negatifleri at
        return array_values(array_filter(array_map('intval', $arr), fn ($v) => $v > 0));
    }

    /**
     * Trimlenmiş, boş olmayan string döndürür. Boşsa null.
     */
    protected function strOrNull(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $v = trim($value);
        return $v === '' ? null : $v;
    }

    /**
     * YYYY-MM-DD, ISO, vs. Carbon parse (başarısızsa null).
     */
    protected function parseDate(?string $value): ?Carbon
    {
        if (!$value) {
            return null;
        }
        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Büyük listeler için chunk'lı orWhereIn gruplaması.
     *
     * @param array<int, int|string> $values
     */
    protected function orWhereInChunked(Builder $q, string $column, array $values): void
    {
        $values = array_values(array_unique($values));
        if ($values === []) {
            // Boş liste => sorgu etkilenmesin
            return;
        }
        $chunks = array_chunk($values, $this->inChunkSize);
        $q->where(function (Builder $sub) use ($column, $chunks) {
            foreach ($chunks as $part) {
                $sub->orWhereIn($column, $part);
            }
        });
    }

    /**
     * İlişki üzerinde LIKE araması.
     */
    protected function whereHasLike(Builder $q, string $relation, string $column, string $input): void
    {
        $needle = '%' . $this->escapeLike($input) . '%';
        $q->whereHas($relation, fn (Builder $rq) => $rq->where($column, 'LIKE', $needle));
    }

    /**
     * JSON_SEARCH ile translations[*].name içinde arama örneği.
     * Örn: jsonArrayContainsLike($q, 'translations', '$[*].name', 'term')
     */
    protected function jsonArrayContainsLike(Builder $q, string $jsonColumn, string $jsonArrayPath, string $needle): void
    {
        // Güvenli param bağlama
        $q->whereRaw(
            "JSON_SEARCH(JSON_EXTRACT({$jsonColumn}, ?), 'one', ?) IS NOT NULL",
            [$jsonArrayPath, $needle]
        );
    }

    /**
     * Basit eşitlik filtresi (null değilse).
     */
    protected function whereEq(Builder $q, string $column, mixed $value): void
    {
        if ($value !== null) {
            $q->where($column, $value);
        }
    }

    /**
     * LIKE filtresi (boş değilse).
     */
    protected function whereLike(Builder $q, string $column, ?string $value): void
    {
        $v = $this->strOrNull($value);
        if ($v !== null) {
            $q->where($column, 'LIKE', '%' . $this->escapeLike($v) . '%');
        }
    }

    /**
     * Tarih eşitliği (date cast).
     */
    protected function whereDateEq(Builder $q, string $column, ?string $value): void
    {
        $d = $this->parseDate($value);
        if ($d) {
            $q->whereDate($column, $d);
        }
    }

    /**
     * Tarih aralığı [start, end] (gün sınırlarıyle).
     */
    protected function whereDateBetween(Builder $q, string $column, ?string $start, ?string $end): void
    {
        $s = $this->parseDate($start);
        $e = $this->parseDate($end);
        if ($s && $e) {
            $q->whereBetween($column, [$s->copy()->startOfDay(), $e->copy()->endOfDay()]);
        }
    }
}
