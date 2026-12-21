<?php
declare(strict_types=1);

namespace App\Core;

class Config
{
    private static array $config = [];
    private static bool $loaded = false;

    public static function configPath(): string
    {
        return dirname(__DIR__, 2) . '/storage/config/config.php';
    }

    /**
     * Nginx- & Apache-sicherer Standardpfad (mit vorangestelltem <?php exit; ?> Schutz).
     */
    public static function defaultKeyPath(): string
    {
        return dirname(__DIR__, 2) . '/storage/config/secret.key.php';
    }

    /**
     * Älterer Schlüsselpfad (Rückwärtskompatibilität für bestehende Installationen vor Upgrade).
     */
    public static function legacyKeyPath(): string
    {
        return dirname(__DIR__, 2) . '/storage/config/secret.key';
    }

    /**
     * Liefert den aktuellen Pfad zur Schlüsseldatei (benutzerdefinierter Pfad außerhalb des Webroots,
     * PHP-geschützte secret.key.php oder Legacy-Fallback secret.key).
     */
    public static function keyPath(): string
    {
        self::load();
        $custom = trim((string)(self::$config['custom_key_path'] ?? ''));
        if ($custom !== '' && is_file($custom)) {
            return $custom;
        }
        $defaultPhpKey = self::defaultKeyPath();
        if (is_file($defaultPhpKey)) {
            return $defaultPhpKey;
        }
        $legacyKey = self::legacyKeyPath();
        if (is_file($legacyKey)) {
            return $legacyKey;
        }
        return $defaultPhpKey;
    }

    public static function isInstalled(): bool
    {
        return is_file(self::configPath()) && is_file(self::keyPath());
    }

    public static function load(): void
    {
        if (self::$loaded) {
            return;
        }
        $path = self::configPath();
        if (is_file($path)) {
            $data = require $path;
            if (is_array($data)) {
                self::$config = $data;
            }
        }
        self::$loaded = true;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::load();
        return self::$config[$key] ?? $default;
    }

    public static function all(): array
    {
        self::load();
        return self::$config;
    }

    public static function save(array $newConfig): bool
    {
        self::load();
        self::$config = array_merge(self::$config, $newConfig);
        $export = var_export(self::$config, true);
        $content = "<?php\ndeclare(strict_types=1);\n\n// Automatisch generierte Konfigurationsdatei\nreturn " . $export . ";\n";
        $path = self::configPath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
        $ok = file_put_contents($path, $content, LOCK_EX) !== false;
        if ($ok) {
            @chmod($path, 0600);
        }
        return $ok;
    }
}
