<?php
declare(strict_types=1);

namespace App\Modules\Gdpr;

use App\Core\Auth;
use App\Core\Crypto;
use App\Core\Database;
use App\Modules\Admin\AdminLayout;
use App\Modules\Events\EventRepository;

class GdprController
{
    public static function handle(): void
    {
        if (!Auth::isAdmin()) {
            header('Location: admin.php');
            exit;
        }

        send_nocache_noindex_headers();

        $tRegs   = Database::table('registrations');
        $tVals   = Database::table('registration_values');
        $tFields = Database::table('form_fields');
        $tEvents = Database::table('events');
        $tGroups = Database::table('event_groups');

        $searchQuery = trim((string)($_REQUEST['q'] ?? ''));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireCsrf();
            $subAction = (string)($_POST['sub_action'] ?? '');

            if ($subAction === 'purge_sensitive_event') {
                // 1-Klick-Bereinigung aller als "Sensible Daten" markierten Felder einer Veranstaltung
                $eventId = (int)($_POST['event_id'] ?? 0);
                if ($eventId > 0) {
                    $stmt = Database::query(
                        "UPDATE {$tVals} rv
                         INNER JOIN {$tFields} f ON f.id = rv.field_id
                         INNER JOIN {$tRegs} r ON r.id = rv.registration_id
                         SET rv.field_value = '', rv.is_encrypted = 0
                         WHERE r.event_id = :eid AND f.is_sensitive = 1 AND rv.field_value != ''",
                        ['eid' => $eventId]
                    );
                    $affected = $stmt->rowCount();
                    $_SESSION['flash_success'] = "Sensible Daten bereinigt: Es wurden {$affected} sensible Feldeinträge für diese Veranstaltung unwiderruflich geleert.";
                }
                header('Location: admin.php?module=gdpr');
                exit;
            } elseif ($subAction === 'purge_all_registrations_event') {
                // Alle Teilnehmer-Anmeldungen (inkl. unbestätigter Anmeldungen) einer Con löschen, Formular-/Gruppenstruktur als Vorlage behalten
                $eventId = (int)($_POST['event_id'] ?? 0);
                $confirm = trim((string)($_POST['confirm_word'] ?? ''));
                $evRow   = $eventId > 0 ? EventRepository::find($eventId) : null;

                if (!$evRow || $confirm !== 'LÖSCHEN') {
                    $_SESSION['flash_error'] = 'Bitte gib zur Bestätigung das Wort „LÖSCHEN“ ein.';
                } else {
                    Database::query(
                        "DELETE rv FROM {$tVals} rv INNER JOIN {$tRegs} r ON r.id = rv.registration_id WHERE r.event_id = :eid",
                        ['eid' => $eventId]
                    );
                    $stmt = Database::query("DELETE FROM {$tRegs} WHERE event_id = :eid", ['eid' => $eventId]);
                    $deletedCount = $stmt->rowCount();
                    $_SESSION['flash_success'] = "Alle {$deletedCount} Anmeldungen (inkl. unbestätigter Einträge) der Veranstaltung „{$evRow['title']}“ wurden gelöscht. Die Veranstaltung selbst sowie ihre Gruppen, Abfragefelder und Listen bleiben als Vorlage erhalten.";
                }
                header('Location: admin.php?module=gdpr');
                exit;
            } elseif ($subAction === 'delete_person_all') {
                // Komplette Löschung (Recht auf Vergessenwerden Art. 17 DSGVO) für eine E-Mail-Adresse
                $targetEmail = trim((string)($_POST['target_email'] ?? ''));
                if ($targetEmail !== '' && trim((string)($_POST['confirm_word'] ?? '')) === 'LÖSCHEN') {
                    $targetHash = Crypto::blindIndex($targetEmail);
                    Database::query(
                        "DELETE rv FROM {$tVals} rv INNER JOIN {$tRegs} r ON r.id = rv.registration_id WHERE r.email_hash = :ehash OR r.email = :email",
                        ['ehash' => $targetHash, 'email' => $targetEmail]
                    );
                    $stmt = Database::query("DELETE FROM {$tRegs} WHERE email_hash = :ehash OR email = :email", ['ehash' => $targetHash, 'email' => $targetEmail]);
                    $count = $stmt->rowCount();
                    $_SESSION['flash_success'] = "DSGVO-Löschung durchgeführt: Alle {$count} Anmeldungen zu „{$targetEmail}“ wurden vollständig gelöscht.";
                } else {
                    $_SESSION['flash_error'] = 'Bitte gib zur Bestätigung das Wort „LÖSCHEN“ ein.';
                }
                header('Location: admin.php?module=gdpr');
                exit;
            }
        }

        // DSGVO-Datenauskunft (Art. 15) suchen & ggf. als JSON oder Druckbericht exportieren
        $foundRecords = [];
        if ($searchQuery !== '') {
            $emailHash = Crypto::blindIndex($searchQuery);
            $allCandidates = Database::fetchAll(
                "SELECT r.*, e.title AS event_title, e.start_date, e.end_date, g.name_de AS group_name
                 FROM {$tRegs} r
                 LEFT JOIN {$tEvents} e ON e.id = r.event_id
                 LEFT JOIN {$tGroups} g ON g.id = r.group_id
                 ORDER BY r.created_at DESC"
            );

            $regs = [];
            foreach ($allCandidates as $cand) {
                $cand['email'] = Crypto::decrypt((string)$cand['email']);
                $fullName = $cand['first_name'] . ' ' . $cand['last_name'];
                if (
                    ($emailHash !== '' && ($cand['email_hash'] ?? '') === $emailHash) ||
                    mb_stripos($cand['email'], $searchQuery) !== false ||
                    mb_stripos($fullName, $searchQuery) !== false
                ) {
                    $regs[] = $cand;
                }
            }

            foreach ($regs as $r) {
                $rid = (int)$r['id'];
                $vals = Database::fetchAll(
                    "SELECT f.label_de, f.field_key, f.is_sensitive, f.is_orga_only, rv.field_value, rv.is_encrypted
                     FROM {$tVals} rv
                     INNER JOIN {$tFields} f ON f.id = rv.field_id
                     WHERE rv.registration_id = :rid
                     ORDER BY f.sort_order ASC",
                    ['rid' => $rid]
                );

                $decodedFields = [];
                foreach ($vals as $v) {
                    $raw = (string)$v['field_value'];
                    if ((int)$v['is_encrypted'] === 1 || Crypto::isEncrypted($raw)) {
                        $raw = Crypto::decrypt($raw);
                    }
                    $decodedFields[] = [
                        'label'        => $v['label_de'],
                        'key'          => $v['field_key'],
                        'value'        => $raw,
                        'is_sensitive' => (int)$v['is_sensitive'] === 1,
                        'is_orga_only' => (int)$v['is_orga_only'] === 1,
                    ];
                }
                $r['field_details'] = $decodedFields;
                $foundRecords[] = $r;
            }

            if (($_GET['export'] ?? '') === 'json') {
                // Bereinigtes Auskunfts-Array ohne interne Sicherheits-Tokens (doi_token, email_hash)
                $cleanExportRecords = [];
                foreach ($foundRecords as $rec) {
                    $cleanExportRecords[] = [
                        'event_title'       => (string)($rec['event_title'] ?? ''),
                        'event_start_date'  => (string)($rec['start_date'] ?? ''),
                        'event_end_date'    => (string)($rec['end_date'] ?? ''),
                        'first_name'        => (string)$rec['first_name'],
                        'last_name'         => (string)$rec['last_name'],
                        'email'             => (string)$rec['email'],
                        'birth_date'        => $rec['birth_date'],
                        'participant_group' => (string)($rec['group_name'] ?? ''),
                        'language'          => (string)($rec['language'] ?? 'de'),
                        'email_confirmed'   => (int)$rec['is_confirmed'] === 1,
                        'confirmed_at'      => $rec['confirmed_at'],
                        'on_waitlist'       => (int)($rec['is_waitlist'] ?? 0) === 1,
                        'orga_confirmed'    => (int)$rec['is_orga_confirmed'] === 1,
                        'amount_paid_eur'   => (float)$rec['amount_paid'],
                        'is_fully_paid'     => (int)$rec['is_fully_paid'] === 1,
                        'registered_at'     => (string)$rec['created_at'],
                        'history_log'       => (string)($rec['history_log'] ?? ''),
                        'fields'            => $rec['field_details'],
                    ];
                }

                header('Content-Type: application/json; charset=UTF-8');
                header('Content-Disposition: attachment; filename="dsgvo_auskunft_' . date('Ymd_His') . '.json"');
                echo json_encode([
                    'generated_at' => date('c'),
                    'legal_basis'  => 'Art. 15 DSGVO',
                    'query'        => $searchQuery,
                    'records'      => $cleanExportRecords,
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                exit;
            }

            if (($_GET['export'] ?? '') === 'print') {
                ?>
                <!DOCTYPE html>
                <html lang="de">
                <head>
                    <meta charset="UTF-8">
                    <meta name="robots" content="noindex, nofollow">
                    <title>DSGVO-Datenauskunft (Art. 15 DSGVO)</title>
                    <style>
                        body { font-family: Arial, sans-serif; font-size: 13px; color: #111; margin: 1.5cm; line-height: 1.45; }
                        h1 { font-size: 20px; border-bottom: 2px solid #222; padding-bottom: 6px; }
                        .record { border: 1px solid #888; border-radius: 6px; padding: 14px; margin-bottom: 18px; page-break-inside: avoid; }
                        .record h2 { margin: 0 0 8px 0; font-size: 15px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
                        th, td { border: 1px solid #ccc; padding: 5px 8px; text-align: left; vertical-align: top; }
                        th { width: 35%; background: #f3f3f3; }
                        @media print { .no-print { display: none; } }
                    </style>
                </head>
                <body>
                    <div class="no-print" style="margin-bottom:15px;">
                        <button onclick="window.print()" style="padding:6px 14px;font-weight:bold;cursor:pointer;">🖨️ Auskunft drucken / als PDF speichern</button>
                    </div>
                    <h1>Auskunft nach Art. 15 DSGVO – Gespeicherte personenbezogene Daten</h1>
                    <p>Suchkriterium: <strong><?= e($searchQuery) ?></strong> &middot; Erstellt am: <?= date('d.m.Y H:i') ?> Uhr &middot; Gefundene Datensätze: <?= count($foundRecords) ?></p>
                    <?php foreach ($foundRecords as $rec): ?>
                        <div class="record">
                            <h2>Veranstaltung: <?= e($rec['event_title'] ?? 'Unbekannt') ?> (<?= e(format_date($rec['start_date'] ?? '')) ?> – <?= e(format_date($rec['end_date'] ?? '')) ?>)</h2>
                            <table>
                                <tr><th>Name</th><td><?= e($rec['first_name'] . ' ' . $rec['last_name']) ?></td></tr>
                                <tr><th>E-Mail-Adresse</th><td><?= e($rec['email']) ?></td></tr>
                                <tr><th>Geburtsdatum</th><td><?= e(format_date($rec['birth_date'])) ?></td></tr>
                                <tr><th>Teilnehmergruppe</th><td><?= e($rec['group_name'] ?? '') ?></td></tr>
                                <tr><th>Anmeldedatum</th><td><?= e($rec['created_at']) ?> (E-Mail bestätigt: <?= (int)$rec['is_confirmed'] === 1 ? 'Ja' : 'Nein' ?>)</td></tr>
                                <tr><th>Verbuchter Zahlungsbetrag</th><td><?= number_format((float)$rec['amount_paid'], 2, ',', '.') ?> € (Voll bezahlt: <?= (int)$rec['is_fully_paid'] === 1 ? 'Ja' : 'Nein' ?>)</td></tr>
                                <?php foreach ($rec['field_details'] as $fd): ?>
                                    <tr>
                                        <th><?= e($fd['label']) ?> <?= $fd['is_sensitive'] ? '(Sensibel / Verschlüsselt)' : '' ?></th>
                                        <td><?= nl2br(e($fd['value'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (trim((string)($rec['history_log'] ?? '')) !== ''): ?>
                                    <tr>
                                        <th>Verlaufs- &amp; Einwilligungsprotokoll</th>
                                        <td style="font-family:monospace;font-size:11.5px;"><?= nl2br(e((string)$rec['history_log'])) ?></td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    <?php endforeach; ?>
                </body>
                </html>
                <?php
                exit;
            }
        }

        // Übersicht der Veranstaltungen inkl. Anzahl sensibler Feldeinträge & Gesamtanmeldungen
        $events = EventRepository::all();
        $today  = date('Y-m-d');
        foreach ($events as &$ev) {
            $eid = (int)$ev['id'];
            $ev['sensitive_values_count'] = (int)Database::fetchScalar(
                "SELECT COUNT(*) FROM {$tVals} rv
                 INNER JOIN {$tFields} f ON f.id = rv.field_id
                 INNER JOIN {$tRegs} r ON r.id = rv.registration_id
                 WHERE r.event_id = :eid AND f.is_sensitive = 1 AND rv.field_value != ''",
                ['eid' => $eid]
            );
            $ev['sensitive_field_names'] = Database::fetchAll(
                "SELECT label_de FROM {$tFields} WHERE event_id = :eid AND is_sensitive = 1 ORDER BY sort_order ASC",
                ['eid' => $eid]
            );
            $ev['all_regs_count'] = (int)Database::fetchScalar(
                "SELECT COUNT(*) FROM {$tRegs} WHERE event_id = :eid",
                ['eid' => $eid]
            );
            $ev['unconfirmed_regs_count'] = (int)Database::fetchScalar(
                "SELECT COUNT(*) FROM {$tRegs} WHERE event_id = :eid AND is_confirmed = 0",
                ['eid' => $eid]
            );
            $ev['is_past'] = (!empty($ev['end_date']) && $ev['end_date'] < $today);
        }
        unset($ev);

        ob_start();
        ?>
        <!-- Orientierungsbox zu Aufbewahrungsfristen & zweistufigem Löschkonzept -->
        <div class="card" style="border-left:4px solid var(--adm-accent);">
            <div class="card-header">
                <h2>Aufbewahrungsfristen &amp; empfohlener Lösch-Ablauf (Art. 5 DSGVO)</h2>
            </div>
            <div class="card-body" style="font-size:0.9rem;color:#334155;line-height:1.6;">
                <ul style="margin:0;padding-left:1.25rem;">
                    <li style="margin-bottom:0.4rem;">
                        <strong>Stufe 1 – Direkt nach Ende der Veranstaltung (Gesundheitsdaten leeren):</strong>
                        Angaben zu Allergien, Krankheiten oder Medikamenten wurden ausschließlich für die Verpflegung und Notfallhilfe vor Ort erhoben. Nach Ende der Con fällt diese Rechtsgrundlage weg – leere sie unten per <strong>🧹 Sensible Daten jetzt leeren</strong>.
                    </li>
                    <li>
                        <strong>Stufe 2 – Nach Abschluss der Nachbereitung / Abrechnung (Alle Anmeldungen der Con löschen):</strong>
                        Private Hobby-Orgas ohne Buchführungspflicht löschen die übrigen Teilnehmerdaten, sobald Nachbereitung und Abrechnung erledigt sind.
                        Eingetragene Vereine oder gewerbliche Veranstalter unterliegen für Zahlungs-/Buchungsbelege gesetzlichen steuerlichen Aufbewahrungsfristen (i. d. R. 8–10 Jahre nach § 147 AO): exportiere relevante Abrechnungslisten zuvor für deine Buchhaltung und lösche anschließend unten über <strong>🗑️ Alle Anmeldungen löschen (Struktur behalten)</strong> sämtliche Online-Anmeldungen inklusive nie bestätigter Anmelde-Leichen aus dem Webserver. Die leere Veranstaltung samt Abfragefeldern, Gruppen und Listen-Vorlagen bleibt zum Klonen für Folgejahre erhalten!
                    </li>
                </ul>
            </div>
        </div>

        <!-- 1. DSGVO-Auskunft & Datenexport (Art. 15 & Art. 17) -->
        <div class="card">
            <div class="card-header">
                <h2>DSGVO-Datenauskunft &amp; Einzel-Löschung (Art. 15 / Art. 17 DSGVO)</h2>
            </div>
            <div class="card-body">
                <p style="margin-top:0;color:#475569;font-size:0.9rem;">
                    Gib eine E-Mail-Adresse oder den Namen einer Person ein, um alle über sämtliche Veranstaltungen hinweg gespeicherten Daten einzusehen, als druckfertigen Bericht / JSON zu exportieren oder komplett zu löschen.
                </p>
                <form method="get" action="admin.php" style="display:flex;flex-wrap:wrap;gap:0.75rem;max-width:600px;">
                    <input type="hidden" name="module" value="gdpr">
                    <input type="text" name="q" value="<?= e($searchQuery) ?>" placeholder="E-Mail-Adresse oder Vorname Nachname..." style="flex:1 1 240px;" required>
                    <button type="submit" class="btn btn-primary">🔍 Suchen</button>
                </form>

                <?php if ($searchQuery !== ''): ?>
                    <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid #e2e8f0;">
                        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.75rem;margin-bottom:1rem;">
                            <h3 style="margin:0;font-size:1.05rem;">Gefundene Anmeldungen für „<?= e($searchQuery) ?>“: <?= count($foundRecords) ?></h3>
                            <?php if (!empty($foundRecords)): ?>
                                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                                    <a href="admin.php?module=gdpr&q=<?= urlencode($searchQuery) ?>&export=print" target="_blank" class="btn btn-secondary btn-sm">🖨️ Druckbericht / PDF-Ansicht</a>
                                    <a href="admin.php?module=gdpr&q=<?= urlencode($searchQuery) ?>&export=json" class="btn btn-secondary btn-sm">📥 JSON-Datenexport</a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php foreach ($foundRecords as $rec): ?>
                            <div style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:6px;padding:1rem;margin-bottom:1rem;">
                                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;justify-content:space-between;margin-bottom:0.5rem;">
                                    <strong><?= e($rec['event_title'] ?? '') ?> – <?= e($rec['first_name'] . ' ' . $rec['last_name']) ?> (<?= e($rec['email']) ?>)</strong>
                                    <span class="badge badge-blue"><?= e($rec['group_name'] ?? '') ?></span>
                                </div>
                                <div style="font-size:0.85rem;display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:0.4rem;">
                                    <?php foreach ($rec['field_details'] as $fd): if ($fd['value'] === '') continue; ?>
                                        <div>
                                            <span style="color:#64748b;"><?= e($fd['label']) ?>:</span>
                                            <strong><?= e($fd['value']) ?></strong>
                                            <?= $fd['is_sensitive'] ? '<span title="Sensibel">🔒</span>' : '' ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <?php
                        $foundEmails = array_values(array_unique(array_filter(array_column($foundRecords, 'email'))));
                        foreach ($foundEmails as $delEmail):
                        ?>
                            <form method="post" action="admin.php?module=gdpr" onsubmit="return confirm('Alle Anmeldungen dieser E-Mail-Adresse unwiderruflich löschen?');" style="background:#fef2f2;border:1px solid #fca5a5;padding:1rem;border-radius:6px;margin-top:1rem;">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="sub_action" value="delete_person_all">
                                <input type="hidden" name="target_email" value="<?= e($delEmail) ?>">
                                <strong style="color:#991b1b;">Recht auf Löschung (Art. 17 DSGVO)</strong>
                                <p style="margin:0.35rem 0;font-size:0.88rem;">Um alle gespeicherten Anmeldungen zu <code><?= e($delEmail) ?></code> restlos zu löschen, tippe <strong>LÖSCHEN</strong> ein</p>
                                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;max-width:360px;">
                                    <input type="text" name="confirm_word" placeholder="LÖSCHEN" style="flex:1 1 160px;" required>
                                    <button type="submit" class="btn btn-danger btn-sm">Endgültig löschen</button>
                                </div>
                            </form>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 2. Datenbereinigung pro Veranstaltung (Sensible Daten leeren & Alle Anmeldungen löschen unter Erhalt der Struktur) -->
        <div class="card">
            <div class="card-header">
                <h2>Datenbereinigung nach Veranstaltungsende (Sensible Daten &amp; Anmeldungen)</h2>
            </div>
            <div class="card-body table-responsive">
                <p style="margin-top:0;color:#475569;font-size:0.9rem;">
                    Hier kannst du pro Veranstaltung zuerst die <strong>sensiblen Gesundheitsdaten mit einem Klick leeren</strong> und später – wenn keine Teilnehmerdaten dieser Con mehr auf dem Server benötigt werden – <strong>alle Anmeldungen (inklusive unbestätigter Einträge) komplett löschen</strong>, ohne deine Formularfelder, Gruppen oder Listen-Vorlagen zu verlieren.
                </p>
                <table class="data-table mobile-cards-table">
                    <thead>
                        <tr>
                            <th>Veranstaltung</th>
                            <th>Zeitraum</th>
                            <th>Sensible Gesundheitsdaten</th>
                            <th>Gespeicherte Anmeldungen</th>
                            <th>Bereinigung</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $ev):
                            $eid    = (int)$ev['id'];
                            $fNames = array_column($ev['sensitive_field_names'], 'label_de');
                            $cnt    = (int)$ev['sensitive_values_count'];
                            $allCnt = (int)$ev['all_regs_count'];
                            $uncCnt = (int)$ev['unconfirmed_regs_count'];
                            $isPast = (bool)$ev['is_past'];
                        ?>
                            <tr>
                                <td class="mcard-head">
                                    <div>
                                        <strong><?= e($ev['title']) ?></strong>
                                        <?php if ($isPast): ?>
                                            <span class="badge badge-gray" style="margin-left:0.35rem;">Vergangen</span>
                                        <?php else: ?>
                                            <span class="badge badge-blue" style="margin-left:0.35rem;">Aktuell / Kommend</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td data-label="Zeitraum"><span class="mcard-val"><?= e(format_date($ev['start_date'])) ?> – <?= e(format_date($ev['end_date'])) ?></span></td>
                                <td data-label="Sensible Daten">
                                    <div class="mcard-val">
                                        <?php if ($cnt > 0): ?>
                                            <span class="badge <?= $isPast ? 'badge-red' : 'badge-amber' ?>"><?= $cnt ?> sensible Einträge gespeichert</span>
                                            <?php if ($isPast): ?>
                                                <div style="font-size:0.78rem;color:#b91c1c;margin-top:0.2rem;font-weight:600;">Con beendet – bitte jetzt bereinigen!</div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge badge-green">0 (Leer / Bereinigt)</span>
                                        <?php endif; ?>
                                        <?php if (!empty($fNames)): ?>
                                            <div style="font-size:0.76rem;color:#64748b;margin-top:0.2rem;">Felder: <?= e(implode(', ', $fNames)) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td data-label="Anmeldungen">
                                    <div class="mcard-val">
                                        <strong><?= $allCnt ?></strong> gesamt
                                        <?php if ($uncCnt > 0): ?>
                                            <div style="font-size:0.78rem;color:#64748b;">davon <?= $uncCnt ?> unbestätigt</div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="mcard-actions">
                                    <div style="display:flex;flex-direction:column;gap:0.5rem;width:100%;">
                                        <?php if ($cnt > 0): ?>
                                            <form method="post" action="admin.php?module=gdpr" onsubmit="return confirm('Alle sensiblen Gesundheitsdaten (Allergien, Krankheiten etc.) für „<?= e($ev['title']) ?>“ jetzt unwiderruflich leeren?');" style="margin:0;">
                                                <?= Auth::csrfField() ?>
                                                <input type="hidden" name="sub_action" value="purge_sensitive_event">
                                                <input type="hidden" name="event_id" value="<?= $eid ?>">
                                                <button type="submit" class="btn btn-warning btn-sm">🧹 Sensible Daten jetzt leeren</button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($allCnt > 0): ?>
                                            <form method="post" action="admin.php?module=gdpr" onsubmit="return confirm('Wirklich ALLE <?= $allCnt ?> Anmeldungen (inkl. unbestätigter Einträge) für „<?= e($ev['title']) ?>“ unwiderruflich löschen? Die Veranstaltung selbst sowie Formularfelder, Gruppen und Listen bleiben als Vorlage erhalten.');" style="margin:0;display:flex;flex-wrap:wrap;gap:0.35rem;align-items:center;">
                                                <?= Auth::csrfField() ?>
                                                <input type="hidden" name="sub_action" value="purge_all_registrations_event">
                                                <input type="hidden" name="event_id" value="<?= $eid ?>">
                                                <input type="text" name="confirm_word" placeholder="LÖSCHEN" style="width:98px;padding:0.28rem 0.45rem;font-size:0.78rem;" required>
                                                <button type="submit" class="btn btn-danger btn-sm">🗑️ Alle Anmeldungen löschen (Struktur behalten)</button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($cnt === 0 && $allCnt === 0): ?>
                                            <span style="color:#94a3b8;font-size:0.84rem;">Keine Teilnehmerdaten vorhanden</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
        AdminLayout::render('DSGVO-Center & Datenbereinigung', 'gdpr', (string)ob_get_clean());
    }
}
