<?php
declare(strict_types=1);

// Produktions-Fehlerabschottung: Keine internen Pfade oder Stacktraces im Browser ausgeben
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);

set_exception_handler(static function (\Throwable $e): void {
    error_log('[ConManagement Uncaught Exception] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    }
    echo '<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Systemfehler</title>'
       . '<style>body{font-family:system-ui,-apple-system,"Segoe UI",sans-serif;background:#f8fafc;color:#1e293b;display:flex;align-items:center;justify-content:center;min-height:90vh;margin:0;padding:1rem;}'
       . '.box{max-width:520px;background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:1.75rem;box-shadow:0 2px 8px rgba(0,0,0,.05);}'
       . 'h1{margin:0 0 .65rem;font-size:1.22rem;color:#991b1b;}p{margin:0;line-height:1.55;font-size:.94rem;color:#475569;}</style></head>'
       . '<body><div class="box"><h1>Ein technischer Fehler ist aufgetreten</h1>'
       . '<p>Die Anfrage konnte momentan nicht verarbeitet werden. Der Vorfall wurde im Server-Protokoll vermerkt. Bitte versuche es in Kürze erneut oder wende dich an die Orga.</p></div></body></html>';
    exit;
});

// Sicherstellen, dass UTF-8 und mitteleuropäische Zeitzone Standard sind
mb_internal_encoding('UTF-8');
date_default_timezone_set('Europe/Berlin');

// Basis-Sicherheits-Header für alle Seiten
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
}

// PSR-4-artiger Autoloader für den Namespace App\
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

/**
 * Sendet strikte No-Cache- und No-Index-Header (für Backend, Exporte, Installer und Geheim-Links).
 */
function send_nocache_noindex_headers(): void
{
    if (!headers_sent()) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('X-Robots-Tag: noindex, nofollow');
    }
}

/**
 * Prüft, ob eine optionale externe URL leer ist oder ein sicheres http(s)://-Schema besitzt (Schutz vor javascript:-XSS).
 */
function is_valid_http_url(string $url): bool
{
    $trimmed = trim($url);
    if ($trimmed === '') {
        return true;
    }
    return filter_var($trimmed, FILTER_VALIDATE_URL) !== false
        && (bool)preg_match('~^https?://~i', $trimmed);
}

/**
 * HTML-Escaping Hilfsfunktion gegen XSS
 */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Formatiert ein ISO-Datum (YYYY-MM-DD) ins deutsche oder englische Format
 */
function format_date(?string $date, string $lang = 'de'): string
{
    if (!$date || $date === '0000-00-00') {
        return '';
    }
    $ts = strtotime($date);
    if ($ts === false) {
        return (string)$date;
    }
    return $lang === 'en' ? date('Y-m-d', $ts) : date('d.m.Y', $ts);
}

/**
 * Berechnet das exakte Alter einer Person an einem Stichtag (z. B. Veranstaltungsbeginn für U18-Prüfung)
 */
function calculate_age_at(?string $birthDate, ?string $referenceDate): ?int
{
    if (!$birthDate || !$referenceDate) {
        return null;
    }
    try {
        $b = new DateTimeImmutable($birthDate);
        $r = new DateTimeImmutable($referenceDate);
        return $b->diff($r)->y;
    } catch (Throwable) {
        return null;
    }
}
