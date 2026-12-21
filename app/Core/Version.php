<?php
declare(strict_types=1);

namespace App\Core;

class Version
{
    public const CURRENT   = '1.0.3';
    public const COPYRIGHT = '(C) 2026 J. Gerhard';
    public const LICENSE   = 'GPL-3.0';

    /**
     * Öffentliche Änderungshistorie & Migrations-Schritte ab Release 1.0.0.
     * Zukünftige Versionen (z. B. 1.0.1, 1.1.0) werden hier fortlaufend ergänzt.
     */
    public static function history(): array
    {
        return [
            '1.0.0' => [
                'date'    => '2026-11-26',
                'title'   => 'Erstes öffentliches Release (Version 1.0.0)',
                'changes' => [
                    '1-Klick Web-Installer ohne externe Abhängigkeiten für klassisches PHP-8.3+- / MySQL-Webhosting',
                    'Veranstaltungsverwaltung mit Vorjahres-Klonfunktion, Kontingenten, Wartelisten-System, Geheim-Link und Haushalts-Mehrfachanmeldung',
                    'Dynamischer Formular-Baukasten inkl. Dokumenten-Upload, internen Orga-Feldern und zweisprachiger Übersetzungstabelle (DE/EN)',
                    'Anmeldeverwaltung mit Zahlungsabgleich, Protokollverlauf, Listen-Generator (inkl. U18-Stichtagsprüfung, Druck & CSV) sowie Rundmail-Modul (Systemversand & 50er-BCC-Pakete)',
                    '14 enthaltene Themes (6 schlichte Farb-Themes & 8 Genre-Themes) mit 3 Header-Modi, Logo-, Banner- und Flyer-Upload',
                    'Zweistufige AES-256-GCM-Verschlüsselung, DSGVO-Center, lokale TOTP-Zwei-Faktor-Authentifizierung mit nativem QR-Code und Brute-Force-Schutz',
                ],
            ],
            '1.0.1' => [
                'date'    => '2026-11-27',
                'title'   => 'Benutzerverwaltung erweitert & Footer-Anpassung',
                'changes' => [
                    'Unter „Benutzer & Rollen“ können bestehende Konten nun vollständig bearbeitet (inkl. Name & E-Mail-Adresse) sowie gelöscht werden',
                    'Frontend-Footer verschlankt: Dezenter Lizenz- und Urhebervermerk links unten statt doppelter Namenszeile',
                ],
            ],
            '1.0.2' => [
                'date'    => '2026-11-29',
                'title'   => 'Mobile Karten-Ansicht im Backend, kompakte Platz-Tabelle, Button-Layout & Passwort-Autofill-Schutz',
                'changes' => [
                    'Automatische mobile Karten-Ansicht für breite Backend-Tabellen (Veranstaltungsübersicht, Anmeldeverwaltung, Verfügbare Plätze, DSGVO-Center und Benutzer & Rollen)',
                    'Kompaktes 7-Spalten-Layout auf der Seite „Verfügbare Plätze“ ohne horizontales Scrollen sowie verkürzte Gruppen-Vorlage (SC/PC & NSC/NPC)',
                    'Mobiler CSS-Fix für mehrzeilig umbrechende Aktions-Buttons im Anmeldeformular und Backend',
                    'Browser-Autofill-Schutz für Passwort-Felder in der Benutzerverwaltung ergänzt, damit keine eigenen Login-Daten vorgeschlagen werden',
                    'Dezenter Projekt-Link im Footer sowie Versandsperre für reservierte .invalid-Testadressen im Mailer ergänzt',
                ],
            ],
            '1.0.3' => [
                'date'    => '2026-12-21',
                'title'   => 'DSGVO- & Sicherheits-Härtung sowie Anhebung auf PHP 8.3+',
                'changes' => [
                    'Mindestanforderung im Web-Installer und in der Dokumentation auf PHP 8.3+ angehoben',
                    'Anmeldeformular: Dynamische ausdrückliche Einwilligung für sensible Gesundheitsdaten (Art. 9 DSGVO) sowie Erziehungsberechtigten-Bestätigung bei Minderjährigen (U18) inkl. Protokollierung',
                    'DSGVO-Center & Dashboard: Komplettlöschung aller Anmeldungen vergangener Cons unter Erhalt der Vorlagenstruktur, Bereinigung des Art.-15-JSON-Exports sowie automatische Admin-Warnhinweise bei überfälligen Gesundheitsdaten oder fehlendem Impressum/Datenschutz-Link',
                    'Nginx- & Apache-sichere PHP-Schlüsseldatei (secret.key.php mit <?php exit; ?> und Dateirechten 0600, inkl. automatischer Migration bestehender secret.key-Dateien)',
                    'Erweiterter Schutz: Rate-Limiting für Anmeldeformular & Geheim-Link-Passwörter, TOTP-Replay-Schutz (RFC 6238), Einmal-Entwertung von Bestätigungstokens, 90-Minuten-Session-Timeout, strikte No-Store-/No-Index-Header im Backend, HTTP(S)-URL-Prüfung, Produktions-Fehlerabschottung und explizite SMTP-TLS-Zertifikatsprüfung',
                    'Neue Option in den Con-Einstellungen: Unbestätigte Anmeldungen können auf Wunsch sofort beim Absenden des Formulars auf freie Plätze angerechnet werden (inkl. transparenter Reservierungs-Anzeige und 1-Klick-Löschung unbestätigter Einträge)',
                    'Admin-geschützter Zufalls-Testdaten-Generator (seed_testdata.php) für Testinstallationen regulär ins Projekt aufgenommen und in der README dokumentiert',
                    'Hilfe & Handbuch um Aufbewahrungsfristen und einen Datenschutzerklärungs-Spickzettel für Orgas ergänzt',
                ],
            ],
        ];
    }
}
