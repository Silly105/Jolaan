<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * DSGVO-konforme AES-256-GCM Verschlüsselung für verschlüsselte und sensible Formularfelder
 * sowie HMAC-SHA256 Blind-Index für die Suche nach verschlüsselten E-Mail-Adressen.
 */
class Crypto
{
    private const CIPHER = 'aes-256-gcm';
    private const PREFIX = 'ENCv1:';
    private const PHP_GUARD_HEADER = "<?php exit; ?>\n";

    /**
     * Extrahiert den Base64-kodierten 32-Byte-Schlüssel sowohl aus PHP-geschützten Schlüsseldateien
     * (mit <?php exit; ?> Kopfzeile für Nginx-/Apache-Schutz) als auch aus reinen Text-Schlüsseldateien.
     */
    public static function extractBase64Key(string $rawContent): string
    {
        $cleaned = preg_replace('/^\s*<\?php\b.*?\?>\s*/is', '', $rawContent);
        return trim((string)$cleaned);
    }

    /**
     * Formatiert einen Base64-Schlüssel als direktaufruf-geschützte PHP-Datei.
     */
    public static function formatArmoredKeyContent(string $base64Key): string
    {
        return self::PHP_GUARD_HEADER . trim($base64Key) . "\n";
    }

    private static function getKey(): string
    {
        $keyPath = Config::keyPath();
        if (!is_file($keyPath)) {
            throw new RuntimeException('Verschlüsselungsschlüssel nicht gefunden.');
        }
        $raw = (string)file_get_contents($keyPath);
        $b64 = self::extractBase64Key($raw);
        $key = base64_decode($b64, true);
        if ($key === false || strlen($key) !== 32) {
            throw new RuntimeException('Ungültiger Verschlüsselungsschlüssel.');
        }
        return $key;
    }

    public static function generateKeyFile(?string $targetPath = null): string
    {
        $key = random_bytes(32);
        $encoded = base64_encode($key);
        $path = $targetPath ?: Config::defaultKeyPath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
        file_put_contents($path, self::formatArmoredKeyContent($encoded), LOCK_EX);
        @chmod($path, 0600);
        return $encoded;
    }

    /**
     * Wandelt eine ältere storage/config/secret.key Datei verlustfrei in die PHP-geschützte
     * storage/config/secret.key.php um (Schutz auf Nicht-Apache-Servern wie Nginx) und setzt Dateirechte 0600.
     */
    public static function upgradeLegacyKeyFileIfPresent(): void
    {
        $custom = trim((string)Config::get('custom_key_path', ''));
        if ($custom !== '') {
            if (is_file($custom)) {
                @chmod($custom, 0600);
            }
            return;
        }

        $legacyPath = Config::legacyKeyPath();
        $newPhpPath = Config::defaultKeyPath();

        if (is_file($legacyPath) && !is_file($newPhpPath)) {
            $raw = (string)@file_get_contents($legacyPath);
            $b64 = self::extractBase64Key($raw);
            $decoded = base64_decode($b64, true);
            if ($decoded !== false && strlen($decoded) === 32) {
                $written = @file_put_contents($newPhpPath, self::formatArmoredKeyContent($b64), LOCK_EX);
                if ($written !== false) {
                    @chmod($newPhpPath, 0600);
                    $verify = self::extractBase64Key((string)@file_get_contents($newPhpPath));
                    if ($verify === $b64) {
                        @unlink($legacyPath);
                    }
                }
            }
        } elseif (is_file($newPhpPath)) {
            @chmod($newPhpPath, 0600);
        }
    }

    public static function encrypt(string $plaintext): string
    {
        if ($plaintext === '' || self::isEncrypted($plaintext)) {
            return $plaintext;
        }
        $key = self::getKey();
        $ivLen = openssl_cipher_iv_length(self::CIPHER);
        $iv = random_bytes($ivLen);
        $tag = '';
        $ciphertext = openssl_encrypt($plaintext, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv, $tag, '', 16);
        if ($ciphertext === false) {
            throw new RuntimeException('Verschlüsselung fehlgeschlagen.');
        }
        return self::PREFIX . base64_encode($iv . $tag . $ciphertext);
    }

    public static function decrypt(string $payload): string
    {
        if ($payload === '' || !str_starts_with($payload, self::PREFIX)) {
            return $payload;
        }
        $key = self::getKey();
        $decoded = base64_decode(substr($payload, strlen(self::PREFIX)), true);
        $ivLen = openssl_cipher_iv_length(self::CIPHER);
        if ($decoded === false || strlen($decoded) < ($ivLen + 16)) {
            return '[Entschlüsselungsfehler]';
        }
        $iv = substr($decoded, 0, $ivLen);
        $tag = substr($decoded, $ivLen, 16);
        $ciphertext = substr($decoded, $ivLen + 16);

        $plaintext = openssl_decrypt($ciphertext, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv, $tag);
        return $plaintext === false ? '[Entschlüsselungsfehler]' : $plaintext;
    }

    public static function isEncrypted(string $value): bool
    {
        return str_starts_with($value, self::PREFIX);
    }

    /**
     * Erzeugt einen deterministischen HMAC-SHA256 Such-Hash (Blind Index) für eine E-Mail-Adresse,
     * damit E-Mails in der Datenbank AES-256-GCM verschlüsselt gespeichert werden können und trotzdem
     * auf Dubletten geprüft werden können.
     */
    public static function blindIndex(string $value): string
    {
        $normalized = mb_strtolower(trim($value), 'UTF-8');
        if ($normalized === '') {
            return '';
        }
        return hash_hmac('sha256', $normalized, self::getKey());
    }
}
