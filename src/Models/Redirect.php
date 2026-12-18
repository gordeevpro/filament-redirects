<?php

namespace GordeevPro\FilamentRedirects\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class Redirect extends Model
{
    public const STATUS_CODES = [301, 302, 410];

    protected $fillable = [
        'from_path',
        'to_path',
        'status_code',
        'source_type',
        'source_id',
        'hits',
        'last_hit_at',
        'created_by',
    ];

    public function getTable(): string
    {
        return (string) config('filament-redirects.table', 'redirects');
    }

    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
            'hits' => 'integer',
            'last_hit_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Redirect $redirect): void {
            $redirect->from_path = self::normalize($redirect->from_path);

            if ((int) $redirect->status_code === 410) {
                $redirect->to_path = null;
            } elseif (filled($redirect->to_path)) {
                $redirect->to_path = self::isExternal($redirect->to_path)
                    ? trim((string) $redirect->to_path)
                    : self::normalizeTarget($redirect->to_path);
            }

            $redirect->created_by ??= auth()->id() !== null ? (string) auth()->id() : null;
        });
    }

    public function source(): MorphTo
    {
        return $this->morphTo();
    }

    public static function normalize(?string $path): string
    {
        $path = trim((string) $path);
        $path = (string) (parse_url($path, PHP_URL_PATH) ?? $path);
        $path = '/' . trim($path, '/');

        return $path === '' ? '/' : $path;
    }

    public static function normalizeTarget(?string $target): string
    {
        $query = parse_url(trim((string) $target), PHP_URL_QUERY);

        return self::normalize($target) . (filled($query) ? '?' . $query : '');
    }

    public static function isExternal(?string $target): bool
    {
        return (bool) preg_match('~^https?://~i', trim((string) $target));
    }

    public static function isReserved(string $path): bool
    {
        $reserved = (array) config('filament-redirects.reserved_prefixes', []);

        return in_array(Str::before(ltrim(self::normalize($path), '/'), '/'), $reserved, true);
    }

    public static function remember(string $from, string $to, ?Model $source = null, int $statusCode = 301): void
    {
        $from = self::normalize($from);
        $to = self::isExternal($to) ? trim($to) : self::normalizeTarget($to);
        $table = (string) config('filament-redirects.table', 'redirects');

        if ($from === $to || self::isReserved($from) || ! Schema::hasTable($table)) {
            return;
        }

        if (! self::isExternal($to)) {
            static::query()->where('from_path', self::normalize($to))->delete();
        }

        static::query()->where('to_path', $from)->update(['to_path' => $to, 'updated_at' => now()]);

        static::query()->updateOrCreate(['from_path' => $from], [
            'to_path' => $to,
            'status_code' => in_array($statusCode, [301, 302], true) ? $statusCode : 301,
            'source_type' => $source?->getMorphClass(),
            'source_id' => $source?->getKey(),
        ]);
    }

    public static function rememberSlugChange(Model $model, string $prefix = ''): void
    {
        if (! $model->wasChanged('slug') || blank($model->getOriginal('slug')) || blank($model->slug)) {
            return;
        }

        $base = rtrim($prefix, '/');
        self::remember($base . '/' . $model->getOriginal('slug'), $base . '/' . $model->slug, $model);
    }

    public static function findFor(string $path): ?self
    {
        try {
            $table = (string) config('filament-redirects.table', 'redirects');

            if (! Schema::hasTable($table)) {
                return null;
            }

            return static::query()->where('from_path', self::normalize($path))->first();
        } catch (Throwable) {
            return null;
        }
    }

    public function registerHit(): void
    {
        if (! (bool) config('filament-redirects.track_hits', true)) {
            return;
        }

        $this->newQuery()->whereKey($this->getKey())->update([
            'hits' => $this->hits + 1,
            'last_hit_at' => now(),
        ]);
    }
}
