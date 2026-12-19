<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Database-backed website settings. Keys mirror config paths: keys under
 * "mail." override Laravel's mail config, every other key overrides the
 * matching "wellsports.*" config value the frontend already reads.
 */
class Settings
{
    public const CACHE_KEY = 'site_settings.v1';

    /** Keys that are stored encrypted. */
    public const ENCRYPTED = ['mail.password'];

    public static function all(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function () {
                if (! Schema::hasTable('settings')) {
                    return [];
                }

                return Setting::query()->pluck('value', 'key')
                    ->map(fn ($value) => json_decode($value, true))
                    ->all();
            });
        } catch (Throwable) {
            return [];
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = static::all();

        if (! array_key_exists($key, $all)) {
            return $default;
        }

        $value = $all[$key];

        if (in_array($key, self::ENCRYPTED, true) && filled($value)) {
            try {
                return Crypt::decryptString($value);
            } catch (Throwable) {
                return null;
            }
        }

        return $value;
    }

    public static function set(array $values): void
    {
        foreach ($values as $key => $value) {
            if (in_array($key, self::ENCRYPTED, true) && filled($value)) {
                $value = Crypt::encryptString($value);
            }

            Setting::updateOrCreate(['key' => $key], ['value' => json_encode($value)]);
        }

        static::flush();
    }

    public static function forget(string $key): void
    {
        Setting::where('key', $key)->delete();
        static::flush();
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Apply stored settings on top of the runtime configuration.
     */
    public static function apply(): void
    {
        foreach (static::all() as $key => $value) {
            if (str_starts_with($key, 'mail.')) {
                continue;
            }
            config(['wellsports.'.$key => $value]);
        }

        static::applyMail();
    }

    protected static function applyMail(): void
    {
        $all = static::all();

        if (filled($all['mail.from_address'] ?? null)) {
            config(['mail.from.address' => $all['mail.from_address']]);
        }
        if (filled($all['mail.from_name'] ?? null)) {
            config(['mail.from.name' => $all['mail.from_name']]);
        }

        if (($all['mail.mailer'] ?? null) === 'smtp' && filled($all['mail.host'] ?? null)) {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $all['mail.host'],
                'mail.mailers.smtp.port' => (int) ($all['mail.port'] ?? 587),
                'mail.mailers.smtp.username' => $all['mail.username'] ?? null,
                'mail.mailers.smtp.password' => static::get('mail.password'),
                'mail.mailers.smtp.scheme' => ($all['mail.encryption'] ?? '') === 'ssl' ? 'smtps' : null,
            ]);
        } elseif (in_array($all['mail.mailer'] ?? null, ['log', 'sendmail'], true)) {
            config(['mail.default' => $all['mail.mailer']]);
        }
    }
}
