<?php
declare(strict_types=1);

namespace App\Core;

class Updater
{
    /**
     * Prüft, ob die Datenbank-Version hinter Version::CURRENT liegt, und führt alle fehlenden
     * Migrationsschritte ab v1.0.0 der Reihe nach automatisch aus.
     * Nutzt einen schnellen Config-Cache, damit im laufenden Betrieb keine SQL-Query pro Seitenaufruf nötig ist.
     */
    public static function runPendingMigrations(bool $forceDbCheck = false): array
    {
        if (!Config::isInstalled()) {
            return [];
        }

        $cachedVersion = (string)Config::get('db_version_cache', '');
        if (!$forceDbCheck && $cachedVersion !== '' && version_compare($cachedVersion, Version::CURRENT, '>=')) {
            return [];
        }

        $installedVersion = (string)Database::getSetting('db_version', '1.0.0');
        if (version_compare($installedVersion, Version::CURRENT, '>=')) {
            if ($forceDbCheck) {
                self::migrateTo(Version::CURRENT);
            }
            Config::save(['db_version_cache' => Version::CURRENT]);
            return [];
        }

        $executed = [];
        $history = Version::history();
        uksort($history, 'version_compare');

        foreach ($history as $ver => $meta) {
            if (version_compare($ver, $installedVersion, '>') && version_compare($ver, Version::CURRENT, '<=')) {
                self::migrateTo($ver);
                Database::setSetting('db_version', $ver);
                $installedVersion = $ver;
                $executed[] = $ver;
            }
        }

        Database::setSetting('db_version', Version::CURRENT);
        Config::save(['db_version_cache' => Version::CURRENT]);
        return $executed;
    }

    /**
     * Prüft direkt über PDO::query, ob eine Spalte in einer Tabelle existiert.
     */
    private static function columnExists(string $tableSql, string $columnName): bool
    {
        $pdo = Database::connect();
        $cleanCol = preg_replace('/[^a-zA-Z0-9_]/', '', $columnName);
        $stmt = $pdo->query("SHOW COLUMNS FROM {$tableSql} LIKE '{$cleanCol}'");
        return $stmt !== false && $stmt->fetch() !== false;
    }

    /**
     * Führt die spezifischen Datenbank-/System-Änderungen zukünftiger Versionen (ab 1.0.1+) aus.
     */
    private static function migrateTo(string $version): void
    {
        $pdo = Database::connect();

        if ($version === '1.0.2') {
            $tGroups = Database::table('event_groups');
            Database::query("UPDATE {$tGroups} SET name_de = 'SC' WHERE event_id IS NULL AND name_de = 'SC (Spielercharakter)'");
            Database::query("UPDATE {$tGroups} SET name_en = 'PC' WHERE event_id IS NULL AND name_en = 'PC (Player Character)'");
            Database::query("UPDATE {$tGroups} SET name_de = 'NSC' WHERE event_id IS NULL AND name_de = 'NSC (Nichtspielercharakter)'");
            Database::query("UPDATE {$tGroups} SET name_en = 'NPC' WHERE event_id IS NULL AND name_en = 'NPC (Non-Player Character)'");
        }

        if ($version === '1.0.3') {
            $tUsers    = Database::table('users');
            $tEvents   = Database::table('events');
            $tAttempts = Database::table('login_attempts');

            $pdo->exec("CREATE TABLE IF NOT EXISTS {$tAttempts} (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                `ip_hash` VARCHAR(64) NOT NULL,
                `identifier` VARCHAR(190) NOT NULL DEFAULT '',
                `attempted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_login_attempts_lookup` (`ip_hash`, `attempted_at`),
                INDEX `idx_login_attempts_ident` (`identifier`, `attempted_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            if (!self::columnExists($tUsers, 'last_totp_slice')) {
                $pdo->exec("ALTER TABLE {$tUsers} ADD COLUMN `last_totp_slice` BIGINT NULL DEFAULT NULL AFTER `totp_backup_codes`");
            }
            if (!self::columnExists($tEvents, 'count_unconfirmed')) {
                $pdo->exec("ALTER TABLE {$tEvents} ADD COLUMN `count_unconfirmed` TINYINT(1) NOT NULL DEFAULT 0 AFTER `waitlist_enabled`");
            }
            if (!self::columnExists($tEvents, 'flyer_file_path')) {
                $pdo->exec("ALTER TABLE {$tEvents} ADD COLUMN `flyer_file_path` VARCHAR(255) NOT NULL DEFAULT '' AFTER `flyer_url`");
            }

            $tFields = Database::table('form_fields');
            Database::query(
                "UPDATE {$tFields}
                 SET help_de = 'Wird verschlüsselt gespeichert und nach der Veranstaltung gelöscht.',
                     help_en = 'Stored encrypted and deleted after the event.'
                 WHERE event_id IS NULL AND field_key IN ('allergien', 'schwanger') AND (help_de IS NULL OR help_de = '')"
            );

            Crypto::upgradeLegacyKeyFileIfPresent();
            if (is_file(Config::configPath())) {
                @chmod(Config::configPath(), 0600);
            }
        }
    }
}
