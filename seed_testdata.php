<?php
declare(strict_types=1);

/**
 * Integrierter Zufalls-Testdaten-Generator für Test- und Demo-Installationen.
 * Nur für eingeloggte Administratoren zugänglich. Erzeugt realistische Zufalls-Anmeldungen
 * mit @testdaten.invalid-Adressen, für die Mailer::send() garantiert KEINE echten E-Mails versendet.
 *
 * Aufruf im Browser (als eingeloggter Administrator):
 *   https://deine-domain.de/seed_testdata.php
 */

require_once __DIR__ . '/app/bootstrap.php';
send_nocache_noindex_headers();

use App\Core\Auth;
use App\Core\Config;
use App\Core\Database;
use App\Modules\Admin\AdminLayout;
use App\Modules\Events\EventRepository;
use App\Modules\Registration\RegistrationRepository;

if (!Config::isInstalled()) {
    header('Location: install.php');
    exit;
}

Auth::initSession();
if (!Auth::isAdmin()) {
    $_SESSION['flash_error'] = 'Bitte melde dich zuerst als Administrator an, um Testdaten zu verwalten.';
    header('Location: admin.php');
    exit;
}

$events  = EventRepository::all();
$tRegs   = Database::table('registrations');
$tVals   = Database::table('registration_values');
$tEvents = Database::table('events');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $action  = (string)($_POST['seed_action'] ?? '');
    $eventId = (int)($_POST['event_id'] ?? 0);

    if ($action === 'create_demo_event') {
        $start = date('Y-m-d', strtotime('+45 days'));
        $end   = date('Y-m-d', strtotime('+48 days'));
        Database::query(
            "INSERT INTO {$tEvents}
             (title, subtitle, start_date, end_date, show_on_index, show_countdown, location_prefix, location, location_suffix, status, waitlist_enabled, unlock_password, is_bilingual, admin_email)
             VALUES (:t, :st, :sd, :ed, 1, 0, 'auf', 'Burg Nebelstein', 'im Weserbergland', 'open', 1, 'demo-geheim', 1, '')",
            [
                't'  => 'Nebelwacht Demo-Con',
                'st' => 'Testveranstaltung mit Zufallsdaten',
                'sd' => $start,
                'ed' => $end,
            ]
        );
        $newEventId = Database::lastInsertId();
        EventRepository::cloneStructure(null, $newEventId);
        $_SESSION['flash_success'] = 'Demo-Veranstaltung „Nebelwacht Demo-Con“ wurde angelegt. Du kannst sie jetzt direkt mit Zufalls-Anmeldungen befüllen.';
        header('Location: seed_testdata.php?event_id=' . $newEventId);
        exit;
    }

    $event = $eventId > 0 ? EventRepository::find($eventId) : null;
    if (!$event) {
        $_SESSION['flash_error'] = 'Bitte wähle eine gültige Veranstaltung aus.';
        header('Location: seed_testdata.php');
        exit;
    }

    if ($action === 'purge_invalid') {
        $allRegs = RegistrationRepository::allForEvent($eventId, $event['start_date']);
        $deleted = 0;
        foreach ($allRegs as $r) {
            $em = strtolower(trim((string)($r['email'] ?? '')));
            if (str_ends_with($em, '.invalid')) {
                $rid = (int)$r['id'];
                Database::query("DELETE FROM {$tVals} WHERE registration_id = :rid", ['rid' => $rid]);
                Database::query("DELETE FROM {$tRegs} WHERE id = :id AND event_id = :eid", ['id' => $rid, 'eid' => $eventId]);
                $deleted++;
            }
        }
        $_SESSION['flash_success'] = "{$deleted} Test-Anmeldungen (@*.invalid) wurden aus „{$event['title']}“ entfernt.";
        header('Location: seed_testdata.php?event_id=' . $eventId);
        exit;
    }

    if ($action === 'generate') {
        $count  = max(5, min(200, (int)($_POST['count'] ?? 45)));
        $groups = EventRepository::getGroupsWithSeats($eventId);
        $fields = EventRepository::getFields($eventId, true);

        if (empty($groups)) {
            $_SESSION['flash_error'] = 'Diese Veranstaltung besitzt noch keine Teilnehmergruppen.';
            header('Location: seed_testdata.php?event_id=' . $eventId);
            exit;
        }

        // Gruppen nach Rolle zuordnen
        $publicGroups   = [];
        $internalGroups = [];
        foreach ($groups as $g) {
            if ((int)($g['show_in_registration'] ?? 1) === 1) {
                $publicGroups[] = $g;
            } else {
                $internalGroups[] = $g;
            }
        }
        if (empty($publicGroups)) {
            $publicGroups = $groups;
        }

        $firstNames = [
            'Lukas', 'Miriam', 'Tobias', 'Hannah', 'Jan', 'Katharina', 'Felix', 'Sarah', 'Daniel', 'Laura',
            'Sebastian', 'Julia', 'Florian', 'Lena', 'Markus', 'Annika', 'Philipp', 'Marie', 'Christian', 'jasmin',
            'Alexander', 'Svenja', 'Matthias', 'Nadine', 'Simon', 'Carolin', 'tim', 'Theresa', 'Benjamin', 'Meike',
            'Fabian', 'Kerstin', 'jonas', 'Franziska', 'Dominik', 'Ronja', 'Patrick', 'Elena', 'Moritz', 'Alina',
        ];
        $lastNames = [
            'Weber', 'Schneider', 'Fischer', 'Meyer', 'Wagner', 'Becker', 'Schulz', 'Hoffmann', 'Schäfer', 'Koch',
            'Bauer', 'Richter', 'Klein', 'Wolf', 'Schröder', 'Neumann', 'Schwarz', 'Zimmermann', 'Braun', 'Krüger',
            'Hofmann', 'Hartmann', 'Lange', 'Schmitt', 'Werner', 'Schmitz', 'Krause', 'Meier', 'Lehmann', ' Köhler',
        ];
        $cities = [
            ['50667', 'Köln', 'Domstraße'],
            ['44135', 'Dortmund', 'Westenhellweg'],
            ['20095', 'Hamburg', 'Speicherweg'],
            ['80331', 'München', 'Talstraße'],
            ['60311', 'Frankfurt', 'Berger Straße'],
            ['30159', 'Hannover', 'Lister Meile'],
            ['48143', 'Münster', 'Prinzipalmarkt'],
            ['33602', 'Bielefeld', 'Niederwall'],
            ['34117', 'Kassel', 'Königsplatz'],
            ['04109', 'Leipzig', 'Nikolaistraße'],
        ];
        $charNames = [
            'Alrik vom Walde', 'Seraphina Lichtbringer', 'Grimmbart Eisenfaust', 'Lyra Nachtwind', 'Thorin Steinhauer',
            'Ylva Rabentochter', 'Cedric von Falkenstein', 'Morgana Nebelweber', 'Kaelen Schattenklinge', 'Freya Schildmaid',
            'Balthasar Funkenschlag', 'Tabea Kräuterfrau', 'Gideon Silberzunge', 'Rowena Dornenkrone', 'Vitus Kesselring',
        ];
        $charClasses = ['Krieger', 'Heiler', 'Magier', 'Waldläufer', 'Alchemist', 'Barde', 'Kleriker', 'Späher', 'Handwerker'];
        $factions    = ['Nordwacht', 'Freie Handelsgilde', 'Orden der Flamme', 'Waldläuferbund', 'Nebelklan', 'Einzelreisend'];
        $allergies   = ['', '', '', '', 'Erdnüsse & Haselnüsse', 'Laktoseintoleranz', 'Wespenstich-Allergie (Notfallset dabei)', 'Glutenunverträglichkeit'];
        $conditions  = ['', '', '', '', '', 'Asthma (Spray vorhanden)', 'Leichter Heuschnupfen'];
        $diets       = ['Allesesser', 'Allesesser', 'Allesesser', 'Vegetarisch', 'Vegetarisch', 'Vegan'];
        $medSkills   = ['Keine', 'Keine', 'Keine', 'Ersthelfer', 'Ersthelfer', 'Sanitäter', 'Mediziner / Arzt'];
        $rooms       = ['', '', 'Haupthaus Zi. 101', 'Haupthaus Zi. 104', 'Wehrturm Lager 2', 'eigenes IT-Zelt'];

        $evStartTs = strtotime((string)$event['start_date']) ?: time();
        $createdCount = 0;
        $sharedFamilyEmail = '';

        for ($i = 0; $i < $count; $i++) {
            $fn = ucfirst(trim($firstNames[array_rand($firstNames)]));
            $ln = trim($lastNames[array_rand($lastNames)]);

            // 2 Haushalts-Mehrfachanmeldungen simulieren (gleiche .invalid-Adresse, verschiedener Vorname)
            if ($i === 1) {
                $sharedFamilyEmail = strtolower(preg_replace('/[^a-z0-9]/i', '', $fn) . '.' . preg_replace('/[^a-z0-9]/i', '', $ln)) . '@testdaten.invalid';
                $email = $sharedFamilyEmail;
            } elseif (($i === 2 || $i === 3) && $sharedFamilyEmail !== '') {
                $email = $sharedFamilyEmail;
            } else {
                $slugFn = strtr(mb_strtolower($fn, 'UTF-8'), ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'ß' => 'ss']);
                $slugLn = strtr(mb_strtolower($ln, 'UTF-8'), ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'ß' => 'ss']);
                $slugFn = preg_replace('/[^a-z0-9]/', '', $slugFn);
                $slugLn = preg_replace('/[^a-z0-9]/', '', $slugLn);
                $email  = "{$slugFn}.{$slugLn}." . ($i + 1) . '@testdaten.invalid';
            }

            // Ca. 10 % Minderjährige (14–17 Jahre zum Con-Beginn), Rest Erwachsene (19–54 Jahre)
            if ($i % 9 === 4) {
                $ageYears = random_int(14, 17);
            } else {
                $ageYears = random_int(19, 54);
            }
            $birthTs   = strtotime("-{$ageYears} years -" . random_int(15, 320) . " days", $evStartTs);
            $birthDate = date('Y-m-d', $birthTs ?: strtotime('1995-05-15'));

            // Status-Mix: ca. 6 % Absagen, 7 % unbestätigt (DOI offen), 11 % Warteliste, Rest regulär bestätigt
            $isConfirmed    = 1;
            $isWaitlist     = 0;
            $waitConfirmed  = 0;
            $orgaConfirmed  = 1;
            $amountPaid     = 0.0;
            $isFullyPaid    = 0;
            $chosenGroup    = $publicGroups[0];

            if (!empty($internalGroups) && $i % 16 === 15) {
                // Interne Gruppe (z. B. Absagen)
                $chosenGroup   = $internalGroups[0];
                $orgaConfirmed = 0;
            } elseif ($i % 14 === 13) {
                // Noch nicht per E-Mail bestätigt
                $chosenGroup   = $publicGroups[$i % count($publicGroups)];
                $isConfirmed   = 0;
                $orgaConfirmed = 0;
            } elseif ($i % 9 === 8) {
                // Auf der Warteliste
                $chosenGroup   = $publicGroups[0];
                $isWaitlist    = 1;
                $waitConfirmed = ($i % 2 === 0) ? 1 : 0;
                $orgaConfirmed = 0;
            } else {
                // Reguläre Anmeldung (Schwerpunkt SC/NSC)
                $grpIdx      = ($i % 5 === 4 && count($publicGroups) > 2) ? 2 : (($i % 3 === 2 && count($publicGroups) > 1) ? 1 : 0);
                $chosenGroup = $publicGroups[min($grpIdx, count($publicGroups) - 1)];

                $payRoll = $i % 4;
                if ($payRoll === 0 || $payRoll === 1) {
                    $amountPaid  = ($grpIdx === 0) ? 115.00 : 65.00;
                    $isFullyPaid = 1;
                } elseif ($payRoll === 2) {
                    $amountPaid  = 50.00;
                    $isFullyPaid = 0;
                } else {
                    $amountPaid    = 0.00;
                    $isFullyPaid   = 0;
                    $orgaConfirmed = ($i % 8 === 3) ? 0 : 1;
                }
            }

            $cityRow     = $cities[array_rand($cities)];
            $street      = $cityRow[2] . ' ' . random_int(1, 98);
            $phone       = '+49 15' . random_int(1, 7) . ' ' . random_int(1000000, 9999999);
            $confirmedAt = date('Y-m-d H:i:s', time() - random_int(3600, 86400 * 20) + ($i * 60));
            $lang        = ((int)($event['is_bilingual'] ?? 0) === 1 && $i % 10 === 7) ? 'en' : 'de';

            $dynVals = [
                'vorname'         => $fn,
                'nachname'        => $ln,
                'email'           => $email,
                'strasse'         => $street,
                'plz'             => $cityRow[0],
                'ort'             => $cityRow[1],
                'geburtsdatum'    => $birthDate,
                'geschlecht'      => ['Weiblich', 'Männlich', 'Divers'][random_int(0, 2)],
                'telefon'         => $phone,
                'verpflegung'     => $diets[array_rand($diets)],
                'medausbildung'   => $medSkills[array_rand($medSkills)],
                'allergien'       => $allergies[array_rand($allergies)],
                'krankheiten'     => $conditions[array_rand($conditions)],
                'schwanger'       => '0',
                'charaktername'   => $charNames[array_rand($charNames)],
                'klasse'          => $charClasses[array_rand($charClasses)],
                'spielergruppe'   => $factions[array_rand($factions)],
                'contage'         => (string)random_int(0, 85),
                'magiekundig'     => (random_int(1, 5) === 1) ? '1' : '0',
                'alchemist'       => (random_int(1, 7) === 1) ? '1' : '0',
                'dieben'          => (random_int(1, 8) === 1) ? '1' : '0',
                'kennzeichen'     => ($i % 3 === 0) ? ('K-LR ' . random_int(100, 999)) : '',
                'bemerkungen'     => ($i % 6 === 0) ? 'Reise voraussichtlich erst Freitag gegen 20:30 Uhr an.' : '',
                'agb_akzeptiert'  => '1',
                'orga_zimmer'     => $rooms[array_rand($rooms)],
                'orga_helfer'     => ($i % 7 === 0) ? 'Aufbauhelfer' : 'Nein',
                'orga_notizen'    => ($i % 10 === 0) ? 'Testdatensatz (automatisch generiert)' : '',
            ];

            // Falls benutzerdefinierte Pflichtfelder existieren, sinnvoll vorbelegen
            foreach ($fields as $f) {
                $fk = $f['field_key'];
                if (!isset($dynVals[$fk])) {
                    if ($f['field_type'] === 'checkbox' || $f['field_type'] === 'document') {
                        $dynVals[$fk] = ((int)$f['is_required'] === 1) ? '1' : '0';
                    } elseif ($f['field_type'] === 'select') {
                        $opts = json_decode((string)$f['options_json'], true)['de'] ?? [];
                        $dynVals[$fk] = $opts[0] ?? '';
                    } elseif ((int)$f['is_required'] === 1 && $f['field_type'] !== 'heading') {
                        $dynVals[$fk] = 'Testwert';
                    }
                }
            }

            $logLines = [
                date('d.m.Y H:i:s', strtotime($confirmedAt) - 600) . ' – Test-Anmeldung über seed_testdata.php erzeugt (@testdaten.invalid)',
            ];
            if ($isConfirmed === 1) {
                $logLines[] = date('d.m.Y H:i:s', strtotime($confirmedAt)) . ($isWaitlist === 1
                    ? ' – E-Mail-Bestätigung simuliert (Warteliste)'
                    : ' – E-Mail-Bestätigung simuliert (Reguläre Teilnehmerliste)');
            }

            RegistrationRepository::create(
                $eventId,
                (int)$chosenGroup['id'],
                [
                    'email'              => $email,
                    'first_name'         => $fn,
                    'last_name'          => $ln,
                    'birth_date'         => $birthDate,
                    'doi_token'          => bin2hex(random_bytes(20)),
                    'is_confirmed'       => $isConfirmed,
                    'is_waitlist'        => $isWaitlist,
                    'waitlist_confirmed' => $waitConfirmed,
                    'is_secret_unlock'   => 0,
                    'is_orga_confirmed'  => $orgaConfirmed,
                    'amount_paid'        => $amountPaid,
                    'is_fully_paid'      => $isFullyPaid,
                    'language'           => $lang,
                    'confirmed_at'       => $isConfirmed === 1 ? $confirmedAt : null,
                    'history_log'        => implode("\n", $logLines),
                ],
                $fields,
                $dynVals
            );
            $createdCount++;
        }

        $_SESSION['flash_success'] = "{$createdCount} realistische Zufalls-Anmeldungen (@testdaten.invalid – garantiert ohne Mail-Versand) wurden für „{$event['title']}“ angelegt!";
        header('Location: seed_testdata.php?event_id=' . $eventId);
        exit;
    }
}

$selectedEventId = (int)($_GET['event_id'] ?? ($_SESSION['active_event_id'] ?? ($events[0]['id'] ?? 0)));

ob_start();
?>
<div class="card" style="border-left:4px solid #0284c7;">
    <div class="card-header">
        <h2>Zufalls-Testdaten-Generator für Testinstallationen (<code>seed_testdata.php</code>)</h2>
    </div>
    <div class="card-body">
        <p style="margin-top:0;font-size:0.92rem;color:#334155;">
            Dieses Hilfswerkzeug ist ausschließlich für eingeloggte Administratoren zugänglich, um das System nach der Installation bequem mit realistischen Beispieldaten auszuprobieren.
            Alle erzeugten Personen erhalten E-Mail-Adressen auf <strong><code>@testdaten.invalid</code></strong>:
        </p>
        <ul style="font-size:0.88rem;color:#475569;margin-bottom:1.25rem;">
            <li>Alle Backend-Funktionen (Anmeldeverwaltung, mobile Karten-Ansicht, U18-/Küchen-/Sanitäter-Listen, Zahlungen, Warteliste, Absagen, Haushalts-Deduplizierung, DSGVO-Suche) lassen sich damit realistisch testen.</li>
            <li><strong>Kein E-Mail-Versand / Keine Bounce-Mails:</strong> <code>Mailer::send()</code> blockiert jede Adresse auf <code>.invalid</code> bereits vor der Übergabe an den Mailserver. Es gehen garantiert keine E-Mails nach außen raus.</li>
        </ul>

        <?php if (empty($events)): ?>
            <p>Aktuell existiert noch keine Veranstaltung in der Datenbank.</p>
            <form method="post" action="seed_testdata.php">
                <?= Auth::csrfField() ?>
                <input type="hidden" name="seed_action" value="create_demo_event">
                <button type="submit" class="btn btn-primary">➕ Demo-Veranstaltung „Nebelwacht Demo-Con“ anlegen</button>
            </form>
        <?php else: ?>
            <form method="post" action="seed_testdata.php" style="margin-bottom:1.5rem;">
                <?= Auth::csrfField() ?>
                <input type="hidden" name="seed_action" value="generate">

                <div class="grid-2">
                    <div class="form-group">
                        <label for="seed_event_id">Ziel-Veranstaltung auswählen</label>
                        <select id="seed_event_id" name="event_id">
                            <?php foreach ($events as $ev): ?>
                                <option value="<?= (int)$ev['id'] ?>" <?= (int)$ev['id'] === $selectedEventId ? 'selected' : '' ?>>
                                    <?= e($ev['title']) ?> (<?= e(format_date($ev['start_date'])) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="seed_count">Anzahl neuer Zufalls-Anmeldungen (5–200)</label>
                        <input type="number" id="seed_count" name="count" min="5" max="200" value="45">
                        <div class="help-text">Erzeugt automatisch einen realistischen Mix aus SC, NSC, Team, Warteliste, unbestätigten Mails, Absagen, U18 &amp; Familien.</div>
                    </div>
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:0.65rem;align-items:center;">
                    <button type="submit" class="btn btn-primary">🎲 Zufalls-Anmeldungen jetzt erzeugen</button>
                    <a href="admin.php?module=registrations&event_id=<?= $selectedEventId ?>" class="btn btn-secondary">Zur Anmeldeverwaltung &rarr;</a>
                </div>
            </form>

            <div style="padding-top:1rem;border-top:1px solid #e2e8f0;display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;justify-content:space-between;">
                <form method="post" action="seed_testdata.php" onsubmit="return confirm('Alle @*.invalid Test-Anmeldungen der gewählten Veranstaltung wieder löschen? Echte Anmeldungen bleiben unberührt.');" style="margin:0;display:flex;flex-wrap:wrap;gap:0.6rem;align-items:center;">
                    <?= Auth::csrfField() ?>
                    <input type="hidden" name="seed_action" value="purge_invalid">
                    <select name="event_id" style="width:auto;min-width:220px;">
                        <?php foreach ($events as $ev): ?>
                            <option value="<?= (int)$ev['id'] ?>" <?= (int)$ev['id'] === $selectedEventId ? 'selected' : '' ?>>
                                <?= e($ev['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-danger btn-sm">🧹 Nur .invalid-Testdaten aus dieser Con löschen</button>
                </form>

                <form method="post" action="seed_testdata.php" style="margin:0;">
                    <?= Auth::csrfField() ?>
                    <input type="hidden" name="seed_action" value="create_demo_event">
                    <button type="submit" class="btn btn-secondary btn-sm">➕ Separate Demo-Con anlegen</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php
AdminLayout::render('Testdaten-Generator', 'dashboard', (string)ob_get_clean(), $selectedEventId > 0 ? $selectedEventId : null);
