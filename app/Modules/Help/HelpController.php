<?php
declare(strict_types=1);

namespace App\Modules\Help;

use App\Core\Auth;
use App\Modules\Admin\AdminLayout;

class HelpController
{
    public static function handle(): void
    {
        $isAdmin = Auth::isAdmin();

        ob_start();
        ?>
        <style>
            .help-intro {
                margin-top: 0;
                margin-bottom: 0;
                color: #334155;
                font-size: 0.94rem;
            }
            details.help-acc {
                border: 1px solid #cbd5e1;
                border-radius: 7px;
                background: #ffffff;
                margin-bottom: 0.65rem;
                overflow: hidden;
            }
            details.help-acc summary {
                padding: 0.8rem 1.1rem;
                font-weight: 600;
                font-size: 0.96rem;
                color: #0f172a;
                background: #f8fafc;
                cursor: pointer;
                list-style: none;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
            }
            details.help-acc summary::-webkit-details-marker {
                display: none;
            }
            details.help-acc summary::after {
                content: "+";
                font-size: 1.2rem;
                font-weight: 700;
                color: var(--adm-accent);
                line-height: 1;
            }
            details.help-acc[open] summary {
                border-bottom: 1px solid #e2e8f0;
                background: #f1f5f9;
            }
            details.help-acc[open] summary::after {
                content: "−";
            }
            .help-acc-body {
                padding: 1rem 1.2rem;
                font-size: 0.92rem;
                color: #1e293b;
                line-height: 1.65;
            }
            .help-acc-body ol, .help-acc-body ul {
                margin: 0.35rem 0 0.25rem;
                padding-left: 1.35rem;
            }
            .help-acc-body li {
                margin-bottom: 0.35rem;
            }
        </style>

        <div class="card">
            <div class="card-header">
                <h2>Schnellhilfe für den Con-Alltag</h2>
            </div>
            <div class="card-body">
                <p class="help-intro">
                    Klicke einfach auf die Frage, die du gerade lösen möchtest – dort findest du die passende Schritt-für-Schritt-Anleitung ohne langes Suchen.
                </p>
            </div>
        </div>

        <!-- TEIL 1: TÄGLICHE ARBEIT FÜR SL & ORGA -->
        <div class="card">
            <div class="card-header">
                <h2>Tägliche Aufgaben (Anmeldungen, Zahlungen, Warteliste, Listen & Rundmails)</h2>
            </div>
            <div class="card-body">

                <details class="help-acc" open>
                    <summary>Wie wähle ich eine Veranstaltung aus und finde mich im Menü zurecht?</summary>
                    <div class="help-acc-body">
                        <ol>
                            <li>Klicke links im Menü unter <em>Veranstaltungen</em> auf <strong>Übersicht</strong>.</li>
                            <li>Klicke bei der gewünschten Con rechts auf <strong>Anmeldeverwaltung</strong> (oder <em>Listen</em> / <em>Verfügbare Plätze</em>).</li>
                            <li>Ab sofort steht der <strong>Name dieser Veranstaltung dauerhaft links im Menü</strong> – alle Unterpunkte darunter beziehen sich genau auf diese ausgewählte Con, bis du in der Übersicht eine andere wählst.</li>
                        </ol>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Wie verbuche ich Zahlungseingänge, Geldeingangsbestätigungen und Zahlungserinnerungen?</summary>
                    <div class="help-acc-body">
                        <p style="margin-top:0;"><strong>Mehrere Überweisungen schnell eintragen (z. B. beim Kontoauszug-Abgleich):</strong></p>
                        <ol>
                            <li>Öffne links unter der Veranstaltung die <strong>Anmeldeverwaltung</strong>.</li>
                            <li>Nutze oben das Feld <strong>Schnellsuche</strong> (tippe Nachname, Vorname oder E-Mail ein), um die Person sofort zu finden.</li>
                            <li>Trage in der Zeile den <strong>Bezahlten Betrag (€)</strong> ein und setze den Haken bei <strong>Voller Preis bezahlt</strong> (und ggf. <em>Orga bestätigt</em>).</li>
                            <li>Du kannst das für beliebig viele Personen hintereinander machen und am Ende einmal auf <strong>💾 Zahlungen & Haken speichern</strong> klicken.</li>
                        </ol>
                        <p style="margin-bottom:0.25rem;margin-top:0.75rem;"><strong>Bestätigungs-E-Mail oder Zahlungserinnerung an die Person schicken:</strong></p>
                        <ol>
                            <li>Klicke in der Zeile der Person rechts auf <strong>✏️ Öffnen & Mails</strong> (oder auf ihren Namen) – und speichere vorher ggf. den neuen Zahlungsbetrag.</li>
                            <li>Ganz oben findest du die fertigen Versand-Buttons:
                                <ul>
                                    <li><strong>✅ Anmeldebestätigung senden</strong> (bestätigt den Platz & setzt automatisch den Orga-Haken)</li>
                                    <li><strong>💶 Geldeingangsbestätigung senden</strong> (bestätigt den eingetragenen Betrag & setzt automatisch „Voller Preis bezahlt“)</li>
                                    <li><strong>⏰ Zahlungserinnerung senden</strong> (erinnert freundlich an den offenen Beitrag)</li>
                                </ul>
                            </li>
                            <li>Jede gesendete E-Mail wird automatisch mit Datum und Uhrzeit im <strong>Zeitlichen Verlauf</strong> des Teilnehmers protokolliert.</li>
                        </ol>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Wie funktioniert die Warteliste und wie lasse ich jemanden nachrücken?</summary>
                    <div class="help-acc-body">
                        <ul>
                            <li><strong>Wie landet jemand auf der Warteliste?</strong> Sobald eine Teilnehmergruppe voll ist, können sich Interessenten auf die Warteliste anmelden. Standardmäßig entscheidet fair der Zeitpunkt, zu dem der Teilnehmer den Bestätigungslink in seiner E-Mail anklickt. <em>Optional kann ein Admin in den Con-Einstellungen aktivieren, dass bereits unbestätigte Anmeldungen sofort beim Absenden des Formulars einen Platz reservieren, bevor die Warteliste anspringt.</em></li>
                            <li><strong>Kein Vordrängeln bei Absagen:</strong> Solange noch Personen auf der Warteliste stehen, bleibt die Gruppe auf der öffentlichen Webseite automatisch als <em>Ausgebucht / Warteliste</em> markiert – selbst wenn ein regulärer Platz durch eine Absage frei wird. In der Anmeldeverwaltung siehst du dann den orangenen Hinweis <em>„Platz frei für Warteliste“</em>.</li>
                            <li><strong>Wartelistenplatz bestätigen:</strong> Unten im orangenen Kasten der <strong>Anmeldeverwaltung</strong> kannst du mit <strong>✉️ Wartelistenplatz bestätigen</strong> eine Info-Mail mit dem aktuellen Wartelistenplatz senden.</li>
                            <li><strong>Nachrücken lassen (2 Möglichkeiten):</strong>
                                <ul>
                                    <li><strong>✅✉️ Freigeben & Bestätigungsmail senden:</strong> Holt die Person auf die reguläre Teilnehmerliste und schickt ihr sofort die offizielle Anmeldebestätigung (inkl. Zahlungsaufforderung).</li>
                                    <li><strong>✅ Nur freigeben:</strong> Verschiebt die Person ohne automatische E-Mail auf die reguläre Teilnehmerliste (z. B. wenn ihr vorher schon persönlich geschrieben habt).</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Wie verbuche ich eine Absage / Stornierung richtig?</summary>
                    <div class="help-acc-body">
                        <p style="margin-top:0;">Lösche abgesagte Anmeldungen am besten nicht sofort (falls schon Geld geflossen ist oder Rückfragen kommen), sondern verschiebe sie in die interne Gruppe <strong>Absagen</strong>:</p>
                        <ol>
                            <li>Klicke in der <strong>Anmeldeverwaltung</strong> auf den Namen der Person.</li>
                            <li>Stelle oben das Auswahlfeld <strong>Teilnehmergruppe</strong> auf <strong>Absagen (Interne Gruppe)</strong> um und klicke unten auf <strong>💾 Teilnehmerdaten speichern</strong>.</li>
                            <li><strong>Was passiert automatisch?</strong> Der reguläre Platz wird wieder frei, der Vorgang wird im Protokoll vermerkt, und die Person taucht automatisch <strong>nicht</strong> mehr in euren Küchen-, Sanitäter-, U18- oder Offene-Zahlungen-Listen auf!</li>
                        </ol>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Ein Teilnehmer sagt, er hat keine Bestätigungs-E-Mail erhalten – was tun?</summary>
                    <div class="help-acc-body">
                        <ol>
                            <li>Scrolle in der <strong>Anmeldeverwaltung</strong> nach unten zum gelben Kasten <strong>Noch nicht per E-Mail bestätigt</strong>.</li>
                            <li>Prüfe kurz, ob in der E-Mail-Adresse ein Tippfehler steckt (falls ja: über <strong>✏️ Bearbeiten</strong> im Stammsatz korrigieren und speichern).</li>
                            <li>Klicke auf <strong>✉️ E-Mail-Bestätigung erneut senden</strong> – oder klicke auf <strong>✔ Manuell freischalten</strong>, wenn dir die Person persönlich bestätigt hat, dass sie teilnehmen möchte. Offensichtliche Tippfehler-Dubletten kannst du dort auch direkt per <strong>🗑️ Löschen</strong> wieder freigeben.</li>
                        </ol>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Wie stelle ich verfügbare Plätze um oder trage jemanden selbst ein?</summary>
                    <div class="help-acc-body">
                        <ul>
                            <li><strong>Kontingente & Sperren anpassen:</strong> Unter <strong>Verfügbare Plätze</strong> können sowohl SL als auch Admins die maximale Platzzahl ändern, über <em>Override</em> eine feste Zahl freier Plätze für die Startseite vorgeben oder eine einzelne Gruppe per Haken <em>Voll / gesperrt</em> schließen.</li>
                            <li><strong>Interne Orga-Felder pflegen:</strong> Öffnest du einen Teilnehmer, findest du unten blau hinterlegt eure internen Felder (z. B. <em>Zimmerzuweisung, Aufbau-/Abbauhelfer, SL-Notizen</em>), die nur im Backend sichtbar sind. <em>Tipp: Formuliere personenbezogene Notizen stets sachlich, da interne Vermerke zur Person rechtlich bei einer DSGVO-Auskunft (Art. 15 DSGVO) mit ausgegeben werden.</em></li>
                            <li><strong>Teilnehmer manuell eintragen:</strong> Über den Button <strong>➕ Teilnehmer manuell eintragen</strong> oben rechts in der Anmeldeverwaltung kannst du Personen auch direkt selbst anlegen.</li>
                            <li><strong>Familien / Haushalte mit gleicher E-Mail:</strong> Im Online-Formular können mehrere verschiedene Personen (unterschiedlicher Name) problemlos dieselbe E-Mail-Adresse nutzen. Nach dem Absenden der ersten Anmeldung erscheint für Familien direkt der Button <em>„Weitere Person anmelden (Daten übernehmen)“</em>.</li>
                        </ul>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Wie drucke ich Küchen-, Sanitäter-, U18- oder Check-In-Listen (oder exportiere für Excel)?</summary>
                    <div class="help-acc-body">
                        <ol>
                            <li>Klicke links unter der Veranstaltung auf <strong>Listen</strong>.</li>
                            <li>Klicke oben einfach eine der fertigen Vorlagen an (z. B. <em>Minderjährige Teilnehmer (U18)</em>, <em>Offene Zahlungen</em>, <em>Küche & Verpflegung</em>, <em>Sanitäter & Gesundheit</em>, <em>SL-Charakterübersicht</em> oder <em>Check-In & Logistik</em>).</li>
                            <li>Oder stelle dir darunter unter <strong>Neue Auswertungsliste erstellen</strong> eigene Filter und Spalten zusammen und klicke auf <strong>🔍 Liste aktualisieren</strong>.</li>
                            <li>Mit <strong>🖨️ Druckansicht öffnen</strong> erhältst du eine saubere Schwarz-Weiß-Drucktabelle (im Browser auch direkt „Als PDF speichern“ wählbar); mit <strong>📥 Als CSV (Excel) exportieren</strong> lädst du die Tabelle für Excel herunter.</li>
                        </ol>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Wie schicke ich eine Rundmail (z. B. Anreise-Infos) an alle Teilnehmer, ohne im Spam zu landen?</summary>
                    <div class="help-acc-body">
                        <p style="margin-top:0;">Klicke links unter der gewählten Veranstaltung auf <strong>Rundmail</strong> (für Admins und SL freigeschaltet). Wähle oben den Empfängerkreis (z. B. <em>Alle bestätigten regulären Teilnehmer</em> – Absagen und Warteliste werden dort automatisch ausgeschlossen). Danach hast du zwei sichere Wege:</p>
                        <ul>
                            <li><strong>Weg 1 – Direkt über das System versenden (Empfohlen):</strong> Trage Betreff und Text ein (auf Wunsch mit Platzhaltern wie <code>{vorname}</code> oder <code>{condatum}</code>). Teste die Mail kurz über <strong>✉️ Vorschau an mich senden</strong> und starte danach den Versand. Das System verschickt automatisch einzelne Mails in schonenden <strong>5er-Paketen mit kurzer Pause</strong> – so sieht niemand fremde E-Mail-Adressen, Spamfilter bleiben entspannt, und jede Mail wird im Protokoll des Teilnehmers vermerkt.</li>
                            <li><strong>Weg 2 – Im eigenen Mailprogramm öffnen (50er-BCC-Pakete als Fallback):</strong> Wenn du mehrere große PDF-Anhänge mitschicken möchtest, findest du unten auf der Seite fertige <strong>50er-Bündel</strong>. Ein Klick auf <strong>✉️ Paket im E-Mail-Programm öffnen</strong> öffnet Outlook, Thunderbird oder Apple Mail und setzt die 50 Adressen direkt ins unsichtbare <strong>BCC-Feld (Blindkopie)</strong>. Darunter gibt es auch 1-Klick-Kopierfelder (Komma &amp; Semikolon) für Webmail im Browser.</li>
                        </ul>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Wie ändere ich mein Passwort und schütze meinen Zugang mit 2FA?</summary>
                    <div class="help-acc-body">
                        <ol>
                            <li>Klicke ganz unten links in der Seitenleiste auf <strong>Passwort & 2FA</strong>.</li>
                            <li>Links änderst du dein Passwort; rechts kannst du die <strong>Zwei-Faktor-Authentifizierung (2FA)</strong> aktivieren.</li>
                            <li>Scanne dazu einfach den angezeigten QR-Code mit einer Authenticator-App (z. B. <em>Google Authenticator, Aegis, Bitwarden, 1Password, Apple Passwörter</em>) und gib den 6-stelligen Code ein (jeder Code ist durch den Replay-Schutz nur genau einmal gültig).</li>
                            <li><strong>Wichtig:</strong> Speichere dir danach unbedingt die <strong>8 Einmal-Notfallcodes</strong> ab! Selbst ein Administrator kann dein 2FA im Web-Backend nicht ohne gültigen Code ausschalten.</li>
                            <li><strong>Automatischer Logout:</strong> Nach 90 Minuten ohne Aktivität meldet das Backend deine Sitzung aus Sicherheitsgründen automatisch ab (z. B. falls ein Con-Laptop unbeaufsichtigt bleibt).</li>
                        </ol>
                    </div>
                </details>

            </div>
        </div>

        <!-- TEIL 2: ADMINISTRATION & SYSTEM-EINRICHTUNG -->
        <div class="card">
            <div class="card-header">
                <h2>Einrichtung, Design & Datenschutz (nur für Administratoren)</h2>
                <?php if (!$isAdmin): ?>
                    <span class="badge badge-gray">Zur Information – nur mit Admin-Rechten sichtbar</span>
                <?php endif; ?>
            </div>
            <div class="card-body">

                <details class="help-acc">
                    <summary>Neue Veranstaltung anlegen, vom Vorjahr kopieren & Geheim-Link nutzen</summary>
                    <div class="help-acc-body">
                        <ul>
                            <li><strong>Con in 1 Minute anlegen:</strong> Klicke unter <em>Administration & Vorlagen</em> auf <strong>Neue Veranstaltung</strong>. Wähle ganz oben im Feld <em>Vorlage</em> eure letzte Veranstaltung aus – alle Teilnehmergruppen, Abfragefelder und gespeicherten Auswertungslisten werden komplett kopiert.</li>
                            <li><strong>Geheim-Link für Nachzügler:</strong> Nach dem Anlegen findest du ganz oben in den <strong>Con-Einstellungen</strong> den <em>Geheim-Link</em> (mit Kopier-Button). Wer diesen Link bekommt, kann sich auch bei geschlossener Anmeldung oder vollen Gruppen noch anmelden und überspringt automatisch die Warteliste.</li>
                        </ul>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Abfragefelder, Feldvorlagen, Verschlüsselung & Zweisprachigkeit (DE/EN)</summary>
                    <div class="help-acc-body">
                        <ul>
                            <li>Unter <strong>Abfragefelder</strong> bearbeitest du die Fragen der aktuell gewählten Veranstaltung; unter <strong>Feldvorlagen</strong> die globale Vorlage für zukünftige Veranstaltungen.</li>
                            <li><strong>Bedeutung der 5 Feld-Haken:</strong>
                                <ul>
                                    <li><strong>Pflichtfeld:</strong> Muss im Anmeldeformular ausgefüllt bzw. angehakt werden.</li>
                                    <li><strong>Verschlüsselt:</strong> Speichert den Wert verschlüsselt in der Datenbank (standardmäßig für E-Mail & Telefon aktiv; wird nach der Con <em>nicht</em> gelöscht).</li>
                                    <li><strong>Sensibel:</strong> Für Gesundheitsdaten wie Allergien/Krankheiten – wird verschlüsselt gespeichert <strong>und</strong> lässt sich nach der Con im DSGVO-Center mit einem Klick leeren.</li>
                                    <li><strong>Nur für Orga:</strong> Internes Feld, das Teilnehmer im Formular nicht sehen.</li>
                                    <li><strong>Übernahme:</strong> Wird vorausgefüllt, wenn jemand nach einer Anmeldung auf <em>„Weitere Person anmelden“</em> klickt (ideal für Nachname, Adresse, E-Mail, Telefon).</li>
                                </ul>
                            </li>
                            <li><strong>Zweisprachigkeit:</strong> Aktivierst du in den <em>Con-Einstellungen</em> den Haken <em>Zweisprachige Anmeldung</em>, erscheint links im Menü die <strong>Übersetzungstabelle</strong>, in der du alle englischen Bezeichnungen gesammelt eintragen (oder per Copy & Paste übersetzen) kannst.</li>
                        </ul>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Designs (Themes), Header-Modus, Veranstaltungs-Bild & Flyer-Upload</summary>
                    <div class="help-acc-body">
                        <ul>
                            <li><strong>Globales Design vs. Con-Design:</strong> Unter <strong>Seiteneinstellungen</strong> wählst du das Standard-Theme für Startseite und Backend. Unter <strong>Con-Einstellungen</strong> kannst du jeder Veranstaltung ein eigenes Theme geben (z. B. <em>Keltensiegel, Feuervogel, Eisen & Banner, Reisechronik, Art Déco, Western, Orbital Terminal</em> oder <em>Arkham Grimoire</em>).</li>
                            <li><strong>Header-Modus & Stimmungsbild:</strong> Du kannst zwischen <em>Kompakter Kopfleiste</em>, <em>Zentriertem Wappen-/Banner-Header</em> und <em>Großem Hero-Header</em> wählen. Zusätzlich kannst du in den <em>Con-Einstellungen</em> ein <strong>eigenes Stimmungsbild in voller Formularbreite</strong> hochladen, das auf der Anmeldeseite direkt über dem Einführungstext erscheint.</li>
                            <li><strong>Flyer als Link oder Datei-Upload:</strong> In den <em>Con-Einstellungen</em> kannst du für den Veranstaltungs-Flyer entweder eine externe Web-Adresse eintragen <strong>oder</strong> direkt eine eigene PDF- oder Bilddatei (<code>.pdf, .jpg, .png, .webp</code>) hochladen, die dann auf der Startseite verlinkt wird.</li>
                        </ul>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>E-Mail-Versand, Vorlagen & Test-E-Mail</summary>
                    <div class="help-acc-body">
                        <ul>
                            <li><strong>Versand ohne Technik-Aufwand:</strong> Standardmäßig verschickt das System E-Mails direkt über deinen eigenen Webserver (keine SMTP-Daten nötig, solange die Absenderadresse zu deiner Domain gehört). Optional kannst du unter <strong>Seiteneinstellungen</strong> einen externen SMTP-Server eintragen und jederzeit über <strong>Test-E-Mail senden</strong> prüfen.</li>
                            <li><strong>E-Mail-Vorlagen anpassen:</strong> Unter <strong>E-Mail-Vorlagen</strong> bearbeitest du die Texte aller automatischen Mails auf Deutsch und Englisch. Du kannst normalen Text mit Zeilenumbrüchen (Enter-Taste) schreiben; Platzhalter wie <code>{vorname}</code>, <code>{conname}</code> oder <code>{wartelistenplatz}</code> werden beim Senden automatisch ersetzt.</li>
                        </ul>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Nach der Con: Zweistufige Datenbereinigung, Aufbewahrungsfristen & DSGVO-Auskunft</summary>
                    <div class="help-acc-body">
                        <ul>
                            <li><strong>Automatische Einwilligungen im Formular:</strong> Sobald ein Teilnehmer etwas in ein als <em>Sensibel</em> markiertes Feld (Allergien, Krankheiten etc.) einträgt, holt das Formular automatisch die gesetzlich vorgeschriebene ausdrückliche Einwilligung nach Art. 9 DSGVO ein. Bei einem U18-Geburtsdatum zum Con-Start wird ebenso automatisch die Zustimmung der Erziehungsberechtigten abgefragt – beides wird im Teilnehmer-Protokoll vermerkt.</li>
                            <li><strong>Stufe 1 direkt nach Con-Ende (Gesundheitsdaten leeren):</strong> Sobald eine Veranstaltung vorbei ist, erinnert dich das Dashboard automatisch daran, falls noch sensible Gesundheitsdaten gespeichert sind. Klicke im <strong>DSGVO-Center</strong> auf <strong>🧹 Sensible Daten jetzt leeren</strong> – damit werden alle Gesundheitsangaben dieser Con restlos gelöscht, während Namen, Zahlungs- und Kontaktdaten erhalten bleiben.</li>
                            <li><strong>Stufe 2 nach Abschluss der Nachbereitung (Alle Anmeldungen löschen, Struktur behalten):</strong> Wenn Nachbereitung und Kassenprüfung erledigt sind (Vereine/Gewerbe exportieren Buchungsbelege vorher für ihre steuerliche Aufbewahrungsfrist nach § 147 AO), kannst du im <strong>DSGVO-Center</strong> über <strong>🗑️ Alle Anmeldungen löschen (Struktur behalten)</strong> sämtliche Teilnehmer- und unbestätigten Anmeldedaten dieser Con vom Webserver entfernen – die leere Veranstaltung samt Abfragefeldern, Gruppen und Listen bleibt als Vorlage für das nächste Jahr erhalten!</li>
                            <li><strong>Auskunft oder Einzel-Löschung auf Anfrage:</strong> Oben im <strong>DSGVO-Center</strong> kannst du nach Name oder E-Mail suchen, einen bereinigten Auskunftsbericht (Druck/PDF oder JSON nach Art. 15 DSGVO) erstellen oder alle Einträge einer Person endgültig löschen (Art. 17 DSGVO).</li>
                        </ul>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Spickzettel: Was gehört über dieses Anmeldesystem in unsere Datenschutzerklärung?</summary>
                    <div class="help-acc-body">
                        <p style="margin-top:0;">Trage unter <strong>Seiteneinstellungen</strong> unbedingt die Links zu eurem <strong>Impressum</strong> und eurer <strong>Datenschutzerklärung</strong> ein (solange einer fehlt, warnt dich das Dashboard). Für den Abschnitt „Online-Anmeldung“ in eurer Datenschutzerklärung helfen euch diese technischen Eckdaten des Systems:</p>
                        <ul>
                            <li><strong>Kein Datenabfluss an Dritte:</strong> Das System läuft vollständig auf eurem eigenen Webserver. Es bindet <strong>keine</strong> externen Schriftarten (kein Google Fonts), <strong>keine</strong> externen Skripte/CDNs, <strong>keine</strong> externen Captchas und <strong>kein</strong> Analyse-/Tracking-Tool ein.</li>
                            <li><strong>Technisch notwendiges Session-Cookie:</strong> Es wird ausschließlich ein technisch erforderliches PHP-Session-Cookie gesetzt (Schutz vor Formular-Manipulation/CSRF, Sprachauswahl DE/EN, Login-Status der Orga). Dafür ist kein Cookie-Werbe-Banner nötig (§ 25 Abs. 2 TDDDG).</li>
                            <li><strong>Zwecke &amp; Rechtsgrundlagen:</strong>
                                <ul>
                                    <li>Stamm-, Kontakt-, Zahlungs- und Spielangaben zur Durchführung der Veranstaltung: <em>Art. 6 Abs. 1 lit. b DSGVO (Vertragserfüllung / vorvertragliche Maßnahmen)</em>.</li>
                                    <li>Freiwillige Gesundheitsangaben (z. B. Allergien, Krankheiten, Medikamente) zur Verpflegung und Notfallversorgung vor Ort: <em>Art. 9 Abs. 2 lit. a DSGVO (ausdrückliche, jederzeit widerrufliche Einwilligung im Formular)</em>.</li>
                                    <li>Kurzzeitige Speicherung eines gehashten IP-Index (<code>HMAC-SHA256</code>, max. 15 Minuten) zur Abwehr automatisierter Brute-Force- und Spam-Angriffe: <em>Art. 6 Abs. 1 lit. f DSGVO (berechtigtes Interesse an der IT-Sicherheit)</em>.</li>
                                </ul>
                            </li>
                            <li><strong>Technische Schutzmaßnahmen (Art. 32 DSGVO):</strong> Verschlüsselte Ablage von Kontakt- und Gesundheitsdaten in der Datenbank mittels <code>AES-256-GCM</code>; Zwei-Faktor-Authentifizierung und Rollenbeschränkung für Orga-Zugriffe.</li>
                            <li><strong>Speicherdauer:</strong> Sensible Gesundheitsdaten werden unmittelbar nach Ende der Veranstaltung gelöscht; übrige Anmeldedaten nach Abschluss der Veranstaltungsnachbereitung bzw. nach Ablauf etwaiger gesetzlicher steuerlicher Aufbewahrungspflichten (§ 147 AO).</li>
                        </ul>
                    </div>
                </details>

                <details class="help-acc">
                    <summary>Wichtig für Backups & Notfall-Hilfe (Schlüsseldatei & 2FA-Reset per FTP)</summary>
                    <div class="help-acc-body">
                        <ul>
                            <li><strong>Schlüsseldatei <code>secret.key.php</code> sichern:</strong> Alle verschlüsselten Teilnehmerdaten können nur zusammen mit der Schlüsseldatei <code>secret.key.php</code> (Standardpfad: <code>storage/config/secret.key.php</code> – sowohl auf Apache- als auch auf Nginx-Servern gegen Direktabruf geschützt und unter <em>Seiteneinstellungen</em> zusätzlich außerhalb des Webroots verschiebbar) entschlüsselt werden. Sichere diese Datei einmalig an einem sicheren Ort!</li>
                            <li><strong>Notfall-Reset bei verlorenem 2FA-Gerät + verlorenen Notfallcodes:</strong> Falls sich ein Benutzer komplett ausgesperrt hat, legt der Server-Inhaber per FTP/Dateimanager im Ordner <code>storage/config/</code> eine Textdatei namens <code>reset_2fa.txt</code> an, in der als einzige Zeile die Login-E-Mail-Adresse des betroffenen Accounts steht. Beim nächsten Login mit dem richtigen Passwort wird 2FA für diesen Account einmalig abgeschaltet und die Datei automatisch wieder gelöscht.</li>
                        </ul>
                    </div>
                </details>

            </div>
        </div>
        <?php
        AdminLayout::render('Hilfe & Handbuch', 'help', (string)ob_get_clean());
    }
}
