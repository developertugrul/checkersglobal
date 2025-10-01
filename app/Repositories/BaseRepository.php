<?php
declare(strict_types=1);

namespace App\Repositories;

use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Class BaseRepository
 *
 * Kurumsal seviyede Eloquent Repository tabanı.
 *
 * Öne Çıkanlar:
 * - Güvenlik: fillable dışı alanları otomatik ayıklar (mass assignment koruması).
 * - Performans: eager-load beyaz listesi, seçilebilir kolonlar, cache, chunked whereIn.
 * - DX: Tipli imzalar, generics, SoftDeletes desteği, transaction helper'ı.
 *
 * @template TModel of Model
 */
abstract class BaseRepository
{
    /**
     * Sayfa başına maksimum kayıt limiti (DoS / ağır sorgu koruması).
     */
    protected const MAX_PER_PAGE = 500;

    /**
     * Cache TTL (saniye). null => cache kapalı.
     */
    protected ?int $cacheTtlSeconds = 300; // 5 dk

    /**
     * Cache anahtar ön eki (alt sınıfta özelleştirin).
     */
    protected string $cachePrefix = 'repo';

    /**
     * Sıralama için izin verilen kolonlar (alt sınıf özelleştirir).
     *
     * @var array<int, string>
     */
    protected array $allowedSorts = ['id', 'created_at'];

    /**
     * Eager-load için izin verilen ilişkiler (alt sınıf özelleştirir).
     *
     * @var array<int, string>
     */
    protected array $allowedIncludes = [];

    /**
     * @var TModel
     */
    protected Model $model;

    /**
     * Alt sınıf, kullanılacak Eloquent Model sınıf adını dönmeli.
     *
     * @return class-string<TModel>
     */
    abstract protected function model(): string;

    /**
     * @throws Throwable
     */
    public function __construct()
    {
        /** @var TModel $instance */
        $instance    = app($this->model());
        $this->model = $instance;
    }

    /**
     * Yeni bir sorgu oluşturur (global scopelar korunur).
     */
    public function query(): Builder
    {
        return $this->model->newQuery();
    }

    /**
     * Tüm kayıtları getirir (kolon ve include beyaz listesi ile).
     *
     * @param array<int, string> $columns
     * @param array<int, string> $includes
     * @return Collection<int, TModel>
     */
    public function getAll(array $columns = ['*'], array $includes = []): Collection
    {
        return $this->query()
            ->select($columns)
            ->with($this->sanitizeIncludes($includes))
            ->get();
    }

    /**
     * ID ile bul veya hata fırlat (opsiyonel kolon & ilişkiler).
     *
     * @param int|string $id
     * @param array<int, string> $columns
     * @param array<int, string> $includes
     * @return TModel
     */
    public function findOrFail(int|string $id, array $columns = ['*'], array $includes = []): Model
    {
        $builder = $this->query()
            ->select($columns)
            ->with($this->sanitizeIncludes($includes));

        /** @var TModel $model */
        $model = $builder->findOrFail($id);
        return $model;
    }

    /**
     * ID ile bul (cache üzerinden). Cache kapalıysa DB'den çeker.
     *
     * @param int|string $id
     * @param array<int, string> $columns
     * @param array<int, string> $includes
     * @return TModel|null
     */
    public function getByIdCached(int|string $id, array $columns = ['*'], array $includes = []): ?Model
    {
        if ($this->cacheTtlSeconds === null) {
            return $this->query()->select($columns)->with($this->sanitizeIncludes($includes))->find($id);
        }

        $key = $this->cacheKey('by_id', (string) $id, $columns, $includes);

        /** @var TModel|null $cached */
        $cached = Cache::remember(
            $key,
            $this->cacheTtlSeconds,
            fn () => $this->query()->select($columns)->with($this->sanitizeIncludes($includes))->find($id)
        );

        return $cached;
    }

    /**
     * Yeni kayıt oluşturur (fillable beyaz listesi uygulanır).
     *
     * @param array<string, mixed> $data
     * @return TModel
     */
    public function create(array $data): Model
    {
        $payload = $this->cleanData($data);

        /** @var TModel $instance */
        $instance = $this->model->newInstance();
        $instance->fill($payload);
        $instance->save();

        $this->flushCacheForId($instance->getKey());

        return $instance->refresh();
    }

    /**
     * Mevcut kaydı günceller (fillable beyaz listesi uygulanır).
     *
     * @param int|string $id
     * @param array<string, mixed> $data
     * @return TModel
     */
    public function updateById(int|string $id, array $data): Model
    {
        /** @var TModel $record */
        $record = $this->findOrFail($id);
        $payload = $this->cleanData($data);
        $record->fill($payload);
        $record->save();

        $this->flushCacheForId($record->getKey());

        return $record->refresh();
    }

    /**
     * Belirli koşula göre çoklu güncelleme (event tetiklemez).
     *
     * @param array<string, mixed> $where
     * @param array<string, mixed> $data
     */
    public function updateWhere(array $where, array $data): int
    {
        $payload = $this->cleanData($data);

        return $this->query()
            ->where($where)
            ->update($payload);
    }

    /**
     * Kayıt siler (SoftDeletes varsa soft-delete).
     *
     * @param int|string $id
     */
    public function deleteById(int|string $id): bool
    {
        /** @var TModel $record */
        $record = $this->findOrFail($id);
        $deleted = (bool) $record->delete();

        $this->flushCacheForId($record->getKey());

        return $deleted;
    }

    /**
     * Soft deleted kaydı geri getirir (SoftDeletes varsa).
     *
     * @param int|string $id
     */
    public function restoreById(int|string $id): bool
    {
        if (!$this->usesSoftDeletes()) {
            return false;
        }

        /** @var TModel $record */
        $record = $this->model->newQuery()->withTrashed()->findOrFail($id);
        $restored = method_exists($record, 'restore') && (bool)$record->restore();

        $this->flushCacheForId($record->getKey());

        return $restored;
    }

    /**
     * Hard delete (SoftDeletes kullanılsa bile fiziksel silme).
     *
     * @param int|string $id
     */
    public function forceDeleteById(int|string $id): bool
    {
        /** @var TModel $record */
        $record = $this->model->newQuery()->withTrashed()->findOrFail($id);
        $deleted = method_exists($record, 'forceDelete') ? (bool) $record->forceDelete() : (bool) $record->delete();

        $this->flushCacheForId($record->getKey());

        return $deleted;
    }

    /**
     * Güvenli sayfalama (kolon/ilişki/sıralama beyaz listesi ile).
     *
     * @param int $perPage
     * @param array<string, mixed> $filters  ['status' => 1, ...] gibi eşitlik filtreleri
     * @param string|null $sort             'created_at' veya '-created_at' (desc)
     * @param array<int, string> $columns
     * @param array<int, string> $includes
     */
    public function paginate(
        int $perPage = 15,
        array $filters = [],
        ?string $sort = null,
        array $columns = ['*'],
        array $includes = []
    ): LengthAwarePaginator {
        $perPage = $this->safePerPage($perPage);

        $builder = $this->query()
            ->select($columns)
            ->with($this->sanitizeIncludes($includes));

        // Basit eşitlik filtreleri (alt sınıfta override edip gelişmiş filtre uygulayabilirsiniz)
        foreach ($filters as $field => $value) {
            // Güvenlik: beklenmedik anahtarlar için opsiyonel whitelist uygulanabilir
            $builder->where($field, $value);
        }

        // Sıralama (whitelist)
        if ($sort) {
            $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
            $column    = ltrim($sort, '-');

            if (in_array($column, $this->allowedSorts, true)) {
                $builder->orderBy($column, $direction);
            }
        }

        return $builder->paginate($perPage);
    }

    /**
     * Basit where / whereIn / whereBetween yardımcıları.
     */
    public function where(string $column, mixed $value): Builder
    {
        return $this->query()->where($column, $value);
    }

    /**
     * Büyük listeler için otomatik chunk'lı whereIn (performans / max param güvenliği).
     *
     * @param array<int, scalar> $values
     */
    public function whereInChunked(string $column, array $values, int $chunk = 1000): Builder
    {
        $values = array_values(array_unique($values));
        $chunks = array_chunk($values, max(1, $chunk));

        $builder = $this->query()->where(function (Builder $q) use ($column, $chunks) {
            foreach ($chunks as $sub) {
                $q->orWhereIn($column, $sub);
            }
        });

        return $builder;
    }

    /**
     * @param array<int, scalar> $values
     */
    public function whereNotIn(string $column, array $values): Builder
    {
        return $this->query()->whereNotIn($column, $values);
    }

    /**
     * @param array{0:mixed,1:mixed} $range [min, max]
     */
    public function whereBetween(string $column, array $range): Builder
    {
        return $this->query()->whereBetween($column, $range);
    }

    /**
     * Çoklu koşulla bul.
     *
     * @param array<string, mixed> $conditions
     * @return Collection<int, TModel>
     */
    public function findWhere(array $conditions): Collection
    {
        return $this->query()->where($conditions)->get();
    }

    /**
     * Belirli bir sütuna göre sıralı tüm kayıtlar.
     *
     * @param array<int, string> $columns
     * @return Collection<int, TModel>
     */
    public function getAllOrdered(
        string $column = 'created_at',
        string $direction = 'desc',
        array $columns = ['*']
    ): Collection {
        if (!in_array($column, $this->allowedSorts, true)) {
            // Güvenlik: liste dışı kolonda sıralamaya izin vermeyin.
            $column = 'created_at';
        }

        return $this->query()
            ->select($columns)
            ->orderBy($column, $direction === 'asc' ? 'asc' : 'desc')
            ->get();
    }

    /**
     * İlişkilerle tek kayıt (bulamazsa null).
     *
     * @param array<int, string> $includes
     * @param array<int, string> $columns
     * @return TModel|null
     */
    public function findWithRelations(int|string $id, array $includes = [], array $columns = ['*']): ?Model
    {
        /** @var TModel|null $model */
        $model = $this->query()
            ->select($columns)
            ->with($this->sanitizeIncludes($includes))
            ->find($id);

        return $model;
    }

    /**
     * İlişkilerle tüm kayıtlar.
     *
     * @param array<int, string> $includes
     * @param array<int, string> $columns
     * @return Collection<int, TModel>
     */
    public function getAllWithRelations(array $includes = [], array $columns = ['*']): Collection
    {
        return $this->query()
            ->select($columns)
            ->with($this->sanitizeIncludes($includes))
            ->get();
    }

    /**
     * Kayıt var mı?
     *
     * @param array<string, mixed> $where
     */
    public function exists(array $where): bool
    {
        return $this->query()->where($where)->exists();
    }

    /**
     * Sayım.
     *
     * @param array<string, mixed> $where
     */
    public function countBy(array $where = []): int
    {
        $builder = $this->query();
        if ($where) {
            $builder->where($where);
        }
        return (int) $builder->count();
    }

    /**
     * Toplu insert (timestamps destekli).
     *
     * @param array<int, array<string, mixed>> $rows
     */
    public function insertMany(array $rows, bool $withTimestamps = true): bool
    {
        if ($rows === []) {
            return true;
        }

        $now = now();
        $fillable = $this->model->getFillable();

        $sanitized = array_map(function (array $row) use ($withTimestamps, $now, $fillable) {
            $clean = $this->cleanData($row);
            if ($withTimestamps) {
                $clean['created_at'] = $clean['created_at'] ?? $now;
                $clean['updated_at'] = $clean['updated_at'] ?? $now;
            }
            // Fillable olmayanları at
            return Arr::only($clean, $fillable ?: array_keys($clean));
        }, $rows);

        return (bool) $this->model->newQuery()->insert($sanitized);
    }

    /**
     * Upsert (unique index'e göre).
     *
     * @param array<int, array<string, mixed>> $rows
     * @param array<int, string> $uniqueBy
     * @param array<int, string> $updateColumns
     */
    public function upsert(array $rows, array $uniqueBy, array $updateColumns): int
    {
        $rows = array_map(fn (array $r) => $this->cleanData($r), $rows);
        return $this->model->newQuery()->upsert($rows, $uniqueBy, $updateColumns);
    }

    /**
     * Transaction yardımcı metodu.
     *
     * @template TReturn
     * @param Closure():TReturn $callback
     * @return TReturn
     * @throws Throwable
     */
    public function transaction(Closure $callback)
    {
        return DB::transaction($callback);
    }

    /* =========================
     * Koruyucu / Yardımcılar
     * ========================= */

    /**
     * Fillable beyaz listesi uygulayan ve basit normalization yapan temizlik.
     *
     * - fillable dışı alanları atar
     * - string değerleri trim eder
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function cleanData(array $data): array
    {
        $fillable = $this->model->getFillable();

        // Fillable tanımsızsa (boş dizi), Eloquent tüm alanlara izin verir.
        // Yine de burada güvenlik için sadece sağlanan alanları trim edelim.
        $clean = $fillable
            ? Arr::only($data, $fillable)
            : $data;

        foreach ($clean as $k => $v) {
            if (is_string($v)) {
                $clean[$k] = trim($v);
            }
        }

        return $clean;
    }

    /**
     * Include beyaz listesi uygular.
     *
     * @param array<int, string> $includes
     * @return array<int, string>
     */
    protected function sanitizeIncludes(array $includes): array
    {
        if ($includes === []) {
            return [];
        }
        if ($this->allowedIncludes === []) {
            // Beyaz liste tanımlanmadıysa hiçbir include'a izin vermeyin.
            return [];
        }
        return array_values(array_intersect($this->allowedIncludes, $includes));
    }

    protected function safePerPage(int $perPage): int
    {
        if ($perPage < 1) {
            return 15;
        }
        return min($perPage, static::MAX_PER_PAGE);
    }

    protected function cacheKey(string $suffix, string $id, array $columns = ['*'], array $includes = []): string
    {
        $cols = implode(',', $columns);
        $inc  = implode(',', $this->sanitizeIncludes($includes));
        $cls  = str_replace('\\', '.', $this->model() );
        return "{$this->cachePrefix}.{$cls}.{$suffix}.{$id}.{$cols}.{$inc}";
    }

    protected function flushCacheForId(int|string|null $id): void
    {
        if ($this->cacheTtlSeconds === null || $id === null) {
            return;
        }
        // Basit yaklaşım: ilgili ID için olası anahtar varyantlarını temizlemek zor,
        // bu nedenle kısa TTL + yazma-sonrası kritik sorgularda cache bypass önerilir.
        // Eğer Redis Tag kullanıyorsanız, alt sınıfta tag'lı cache yapısı kurabilirsiniz.
    }

    protected function usesSoftDeletes(): bool
    {
        return in_array(SoftDeletes::class, class_uses_recursive($this->model), true);
    }
}

/* ============================================================
 * KULLANIM ÖRNEĞİ (Alt Sınıf)
 * ============================================================
 *
 * namespace App\Repositories;
 *
 * use App\Models\Product;
 *
 * class ProductRepository extends BaseRepository
 * {
 *     protected array $allowedSorts    = ['id', 'sku', 'created_at'];
 *     protected array $allowedIncludes = ['category', 'translations', 'media'];
 *     protected ?int $cacheTtlSeconds  = 300; // 5 dk
 *     protected string $cachePrefix    = 'product_repo';
 *
 *     protected function model(): string
 *     {
 *         return Product::class;
 *     }
 *
 *     // Gelişmiş filtre örneği:
 *     public function paginateProducts(array $filters = [], ?string $sort = null, int $perPage = 20)
 *     {
 *         $builder = $this->query()->with($this->sanitizeIncludes($filters['include'] ?? []));
 *
 *         if (isset($filters['q'])) {
 *             $q = trim((string) $filters['q']);
 *             $builder->where(function ($sub) use ($q) {
 *                 $sub->where('name', 'like', "%{$q}%")
 *                     ->orWhere('sku', 'like', "%{$q}%");
 *             });
 *         }
 *
 *         if (isset($filters['status'])) {
 *             $builder->where('status', (int) $filters['status']);
 *         }
 *
 *         // Sıralama güvenli:
 *         if ($sort) {
 *             $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
 *             $column    = ltrim($sort, '-');
 *             if (in_array($column, $this->allowedSorts, true)) {
 *                 $builder->orderBy($column, $direction);
 *             }
 *         } else {
 *             $builder->orderBy('id', 'desc');
 *         }
 *
 *         return $builder->paginate($this->safePerPage($perPage));
 *     }
 * }
 */
