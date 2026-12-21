# Jonas LARP Anmeldesystem

Eine eigenständige, datenschutzfreundliche und leicht zu bedienende Online-Anmeldung sowie eine Teilnehmerverwaltung für LARP-Veranstaltungen.
Entwickelt für den direkten Einsatz auf jedem klassischen Shared-Webhosting (**PHP 8.3+** & **MySQL / MariaDB**) – **100 % ohne externe Bibliotheken, ohne komplizierte Technik und ohne Daten bei externen Dienstleistern (Google etc.)**.

---

## Was das hier kann
### Die Kurzfassung
- Eine Online-Anmeldung mit ausfüllbaren Feldern, ähnlich wie z.B. Google Forms.
- Alle Eingabefelder sind frei anpassbar und decken üblichen Fälle ab. Für die TeilnehmerInnen gibt es nicht viel Unterschied zu bekannten Systemen.
- Die Anmeldung kann optional zweisprachig auch auf Englisch angeboten werden.
- Es gibt 14 Themes: Eins für die Übersicht und optional ein anderes für jede Veranstaltung
<p align="center"><img src="docs/designs.jpg" alt="Beispieldesigns" width="600"></p>

- Hinter dem Orga-Login: Anleitungen und Hilfen für alle Funktionen, geschrieben für Menschen im Orgastress
- Teilnehmerverwaltung mit Filtern, Listen, Zahlungseingängen, Anmeldebestätigungen etc.
- Automatische Anzeige freier Plätze (lässt sich abstellen), Wartelistenverwaltung und Nachrückfunktionen
- Mailversand direkt aus dem System heraus oder alternativ über einen externen Anbieter (GMX, Gmail, etc...)
- Mailtexte für Bestätigungen, Zahlungserinnerungen etc. können frei angepasst werden.
- Rundmailfunktion für Mails an alle
- Zwei Berechtigungsebenen: Orgas können alles verstellen, SLs sehen nur, was für die Teilnehmerverwaltung nötig ist.
- Datenschutzfunktionen: Sensible Informationen können nach dem Con mit einem Klick gelöscht werden, ein DSGVO-Datenauszug kann für einen Teilnehmer erstellt werden.
- Und wenn das alles erstmal eingestellt ist für eine Veranstaltung, können alle Einstellungen bei der nächsten mit einem Klick übernommen werden.
- GPL-3.0: Kommerzielle und private Nutzung, Veränderung und Weiterentwicklung erlaubt, Weitergabe unter Namensnennung und gleichen Lizenzbedingungen.

---

## About
### Über mich und diesen Code
Ich bin Jonas und habe sicher 10 Jahre lang ein Anmeldesystem für eine Conreihe gepflegt und immer weiter ausgebaut, bis es diverse seltsame Sonderfälle abdecken konnte und für den Einsatz rundgeschliffen war. Das System kam für mehrere Conreihen zum Einsatz aber auch in die Jahre. Der Code war veraltet und musste neu. Aber Leben und anderer Zeitvertreib wie ...arbeiten... haben jede Chance gefressen, genug Zeit dafür zu finden. Nun kam aber die KI-Revolution daher und hat eine interessante Option eröffnet: Die Möglichkeit, den alten Code zu analysieren und automatisch auf den Stand der Technik zu bringen. Dies ist das Ergebnis davon: Ein System mit ausgereiften Workflows und Funktionen, das aber von der KI schneller und besser neu aufgesetzt wurde, als ich das je hätte tun können.

### Also nur vibecodeder KI-Slop?
Ja - und Nein. Während die KI zwar durchaus den Code geschrieben hat, kam das Know-How an welchen Stellen das System wie aussehen muss aus der Erfahrung vieler Orgas, die den Vorgänger durch immer neue Ideen weiter verbessert hatten. Der Code ist außerdem nicht nur durch andere KIs, sondern durchaus von Menschen geprüft - und zuletzt auch genau deshalb hier veröffentlicht: Damit jeder nachsehen kann, was da passiert.

### Warum das Ganze?
Es gibt sicher auch andere Umsetzungen, aber in meiner Bubble werden sehr viele Anmeldungen über Google Forms abgehandelt. Das hat mehrere Nachteile: 
- Erstens (und das ist kein kleiner Punkt): Die Daten der Teilnehmer liegen gespeichert auf den Servern von Google. Ob und wie das von Google ausgewertet wird ist nicht klar, aber alles im Google Drive ist im Zweifelsfall nur einen Klick auf das Gemini-Logo davon entfernt zu KI-Trainingsdaten zu werden.
- Zweitens: Während die Listen der Anmeldung sich ähnlich wie Excel, LibreCalc oder ähnliche Software organisieren lassen, sind manche Filter doch eher umständlich und es braucht eigentlich immer diese eine technisch besonders gute Person in der Orga, welche den ganzen Kram einstellt. Von da aus weiter zu machen und die Adressen in ein Email-Programm oder so zu bekommen ist umständlich und fehleranfällig.
- Drittens: Wenn man nicht gerade die bestehende Anmeldung für die nächste Con verändert, landet man wieder bei null und fängt für die nächste Con wieder an, alles einzustellen.
Mir war wichtig, eine All-In-One Lösung für die Teilnehmerverwaltung zu haben, bei der man nicht für den Mailversand oder die Wartelisten Daten aus dem System raus kopieren muss. Zusätzlich gibt es jetzt endlich eine gute Installationsroutine, mit der sich das schnell, einfach und unkompliziert auf jeden anderen Server installieren lässt.

---

## Die volle Featureliste wenn ihr es gern ausführlich haben wollt:
### Veranstaltungsorganisation & Online-Anmeldung
- **1-Klick-Übernahme (Klonen):** Neue Veranstaltungen starten wahlweise aus der globalen Standard-Vorlage oder übernehmen mit einem Klick alle Teilnehmergruppen, Abfragefelder und Auswertungslisten einer früheren Con.
- **Teilnehmergruppen & automatische Platzberechnung:** Voreingestellt mit *SC*, *NSC*, *Team* und der internen Gruppe *Absagen* (beliebig erweiterbar). Automatische Berechnung freier Plätze auf der Startseite inkl. optionalem manuellem Override.
- **Interne Teilnehmergruppen („Absagen“):** Gruppen ohne Anzeige im öffentlichen Formular anlegen, um abgesagte Anmeldungen sauber auszusortieren (werden bei Zählern, Zahlungssummen und Standard-Listen automatisch ausgeschlossen).
- **Wartelisten-System mit Nachrück-Schutz:** Pro Veranstaltung aktivierbar. Wahlweise entscheidet der Zeitpunkt der **E-Mail-Bestätigung** (Standard) oder bereits das **Absenden des Formulars** (Option *Unbestätigte Anmeldungen sofort anrechnen*) über einen regulären Platz bzw. den Rang auf der Warteliste. Solange Personen auf der Warteliste stehen, bleibt die Gruppe nach außen für Neuanmeldungen gesperrt, bis die Orga Plätze freigibt (*„Nur freigeben“* oder *„Freigeben & Bestätigungsmail senden“*).
- **Geheim-Link für Nachzügler:** Erlaubt ausgewählten Personen die Anmeldung auch bei geschlossener Veranstaltung oder vollen Gruppen und überspringt automatisch die Warteliste.
- **Haushalts- & Familien-Anmeldungen („Übernahme“):** Mehrere verschiedene Personen können mit derselben E-Mail-Adresse angemeldet werden. Nach erfolgreicher Anmeldung bietet ein Button an, eine weitere Person anzumelden und alle als *„Übernahme“* markierten Kontaktdaten (z. B. Nachname, Adresse, E-Mail, Telefon) automatisch vorauszufüllen.
- **Startseiten-Übersicht & Flyer-Upload:** Automatische Trennung nach laufenden und kommenden Veranstaltungen, optionaler Live-Countdown, Flyer-Anbindung (wahlweise per externer URL **oder** direktem PDF-/Bild-Upload), Foren-Links und anklickbarer Karten-/Google-Maps-Link zum Veranstaltungsort.

### Formular-Baukasten & Zweisprachigkeit (DE / EN)
- **Frei gestaltbare Abfragefelder:** Einzeiliger Text, mehrzeiliger Text, E-Mail, Zahl, Datum, Auswahl-Dropdown, Checkbox, Abschnitts-Überschriften sowie **Dokumenten-Upload + Pflicht-Checkbox** (z. B. für AGB, Hausordnung oder Einverständniserklärungen).
- **Interne Orga-Felder:** Als *„Nur für Orga sichtbar“* markierte Felder (z. B. Zimmerzuweisung, Aufbauhelfer, SL-Notizen) erscheinen nur im Backend (inkl. automatischem Kollisionsschutz mit Pflichtfeldern).
- **Zweisprachigkeit & Übersetzungstabelle:** Optional pro Veranstaltung aktivierbar (DE/EN) – mit zentraler zweispaltiger Übersetzungstabelle, Vollständigkeitsprüfung und schnellem Tabellen-Copy-&-Paste (TSV) für Übersetzungen.

### Anmeldeverwaltung, Listen & E-Mail-System
- **Übersichtliche Anmeldeverwaltung:** Schnellerfassung von Zahlungsbeträgen, Live-Schnellsuche nach Name/E-Mail, 1-Klick-Versand zweisprachiger Systemmails (E-Mail-Bestätigung, Wartelistenplatz-Bestätigung mit aktuellem `{wartelistenplatz}`, Anmeldebestätigung, Zahlungserinnerung, Geldeingangsbestätigung) und automatisches, schreibgeschütztes **Verlaufs- & Zeitprotokoll** pro Teilnehmer.
- **Dynamischer Listen-Generator:** Vorgefertigte und frei speicherbare Listen (inkl. automatischer **U18-Minderjährigen-Berechnung zum Con-Beginndatum**, Wartelisten-Filter, Küchen-, Sanitäter-, Zahlungs- und SL-Listen) mit sauberer Druck-/PDF-Ansicht und Excel-kompatiblem CSV-Export.
- **Rundmail-Modul für Orga & SL (Spam- & Datenschutz-sicher):** Eigene Veranstaltungsseite *Rundmail* (z. B. für Anreise-Infos an alle bestätigten Teilnehmer, einzelne Gruppen, offene Zahlungen oder die Warteliste – inkl. Haushalts-Deduplizierung):
  - *Empfohlener System-Versand:* Versendet personalisierte Einzel-Mails (`{vorname}`, `{condatum}`, `{gruppe}` …) schonend gedrosselt in 5er-Paketen mit Live-Fortschrittsbalken, Vorab-Vorschaumail an die eigene Adresse und automatischem Vermerk im Teilnehmer-Protokoll.
  - *Fallback fürs eigene E-Mail-Programm:* Automatische Aufteilung in 50er-Bündel mit direkten `mailto:?bcc=...`-Buttons (setzt alle Adressen sofort ins unsichtbare `BCC`-Feld) sowie 1-Klick-Kopierfeldern (Komma- und Semikolon-getrennt).
- **100 % nativer E-Mail- & SMTP-Versand:** Funktioniert sofort über den lokalen Webserver (`PHP mail()`) oder optional über einen eigenen externen SMTP-Server (`STARTTLS` / `SSL/TLS`) – inkl. **Test-E-Mail-Funktion** im Backend.

### Designs (14 Themes) & Header-Optionen
- **6 schlichte Farb-Themes:** *Western Forest (Waldgrün)*, *Warm Parchment (Sand & Braun)*, *Modern Clean (Schiefer & Petrol)*, *Fire & Ash (Glutrot & Schwarz)*, *Arctic Storm (Eisblau & Weiß)* und *Mystic Twilight (Violett & Amethyst)*.
- **8 aufwändige Genre-Themes mit eigenen Texturen & SVG-Ornamentik:**
  - *Keltensiegel (Mittelalter / Fantasy – Feiern)*
  - *Eisen & Banner (Mittelalter / Fantasy – Kampf)*
  - *Reisechronik & Pergament (Mittelalter / Fantasy – Abenteuer)*
  - *Feuervogel (Mittelalter / Fantasy – Tanzball)*
  - *Art Déco & Salon (1920er Jahre)*
  - *Frontier Gazette & Saloon (Western)*
  - *Orbital Terminal (Generisches Sci-Fi / Dark HUD)*
  - *Arkham Grimoire (Mystery / Cthulhu)*
- **Flexible Header-Gestaltung:** Drei Header-Modi (*Kompakte Kopfleiste*, *Zentrierter Wappen-/Banner-Header*, *Großer Hero-Header*), eigenes Favicon, globales/veranstaltungsbezogenes Header-Logo sowie ein optionales **individuelles Veranstaltungs-Bild in voller Formularbreite** über dem Einführungstext. Das globale Theme färbt automatisch auch das Orga-Backend passend ein.

### Datenschutz (DSGVO) & Sicherheit
- **Zweistufige `AES-256-GCM`-Verschlüsselung:**
  - *Verschlüsselt in DB speichern* (standardmäßig u. a. für E-Mail-Adresse mit `HMAC-SHA256`-Suchindex sowie Telefonnummer – selbst bei einem Datenbank-Abfluss unlesbar).
  - *Sensible Daten* (z. B. Allergien, Krankheiten, Medikamente) werden verschlüsselt gespeichert, holen im Formular bei Eingabe automatisch die **ausdrückliche Einwilligung nach Art. 9 DSGVO** ein (ebenso automatisch die **Erziehungsberechtigten-Bestätigung bei U18-Anmeldungen**) **und** lassen sich nach der Con im **DSGVO-Center per 1-Klick restlos leeren** (inkl. automatischer Erinnerung im Admin-Dashboard nach Con-Ende).
- **DSGVO-Auskunft & zweistufiges Löschkonzept (Art. 5 / Art. 15 / Art. 17):** Veranstaltungsübergreifende Suche nach Name oder E-Mail mit druckfertigem Auskunftsbericht, bereinigtem JSON-Export und Einzel-Löschung – sowie einer Funktion, nach Abschluss einer vergangenen Con **alle Anmeldungen (inkl. unbestätigter Einträge) komplett zu löschen**, während Formularfelder, Gruppen und Listen-Vorlagen für Folgejahre erhalten bleiben.
- **Apache- & Nginx-geschützte Schlüsseldatei (`secret.key.php`) + 1-Klick-Verschiebung:** Die Schlüsseldatei ist durch einen PHP-Ausführungsschutz (`<?php exit; ?>`), restriktive Dateirechte (`0600`) und `.htaccess` selbst auf Nicht-Apache-Servern gegen Direktabruf geschützt und kann über die Seiteneinstellungen zusätzlich mit einem Klick außerhalb des öffentlichen Webroots (`public_html` / `httpdocs`) verschoben werden.
- **Rollen, lokale 2FA & Rate-Limiting:** Zwei Rollen (`Admin` und `SL`), lokal berechnete Zwei-Faktor-Authentifizierung (TOTP mit Replay-Schutz) samt **nativ erzeugtem SVG-QR-Code**, 8 Einmal-Notfallcodes, Echtzeit-Rechteabgleich, 90-Minuten-Inaktivitäts-Timeout, `no-store`-Browser-Cache-Schutz im Backend sowie Brute-Force- und Spam-Rate-Limiting für Login, 2FA, Geheim-Links und Formular-Absendungen.

---

## Schritt-für-Schritt-Installation (ohne Technik-Vorkenntnisse)

Du benötigst lediglich ein normales Webhosting-Paket (z. B. bei Dogado, Plesk, IONOS, Strato, All-Inkl oder Netcup).

### Schritt 1: Im Kundenmenü deines Hosters vorbereiten (einmalig 2 Minuten)
1. **PHP aktivieren:** Prüfe in deinem Hosting-Menü (z. B. unter *Webseiten & Domains -> PHP-Einstellungen*), dass **PHP** aktiviert ist und auf **Version 8.3 oder höher** (mindestens 8.3) steht.
2. **Leere Datenbank anlegen:** Klicke in deinem Hosting-Menü auf **Datenbanken -> Datenbank erstellen**. Notiere dir diese drei Angaben, die dir dein Hoster dabei anzeigt:
   - **Datenbank-Name**
   - **Datenbank-Benutzername**
   - **Datenbank-Passwort**  
   *(Als Datenbank-Host gilt fast immer `localhost`, als Port `3306`.)*

### Schritt 2: Dateien auf den Webspace hochladen
1. Lade alle Projektdateien und Ordner (`app/`, `storage/`, `themes/`, `index.php`, `register.php`, `admin.php`, `install.php` usw.) mit einem FTP-Programm (z. B. *FileZilla* oder *WinSCP*) oder über den Dateimanager deines Hosters in das gewünschte Verzeichnis deiner Webseite hoch (z. B. direkt ins Hauptverzeichnis `httpdocs` oder in einen Unterordner wie `httpdocs/anmeldung`).
2. Du musst keine Konfigurationsdateien von Hand bearbeiten – falls versteckte `.htaccess`-Schutzdateien beim Kopieren fehlen sollten, legt der Installer sie automatisch selbst an.

### Schritt 3: Setup-Assistenten im Browser ausführen
1. Öffne deine Webseite im Browser (z. B. `https://deine-domain.de/` oder `https://deine-domain.de/anmeldung/`). Du wirst automatisch zum **Setup-Assistenten (`install.php`)** weitergeleitet.
2. Trage die Datenbank-Zugangsdaten aus Schritt 1, den Namen deiner Orga, eine Absender-E-Mail-Adresse deiner Domain (z. B. `orga@deine-domain.de`) sowie deine gewünschte Admin-Login-E-Mail und ein Passwort ein.
3. Klicke auf **„System jetzt installieren“** – fertig! Der Installer sperrt sich danach automatisch selbst. Im Backend findest du ganz oben links unter **„Hilfe & Handbuch“** alle Abläufe für dein Team erklärt.

### Optional zum Ausprobieren: Zufalls-Testdaten erzeugen (`seed_testdata.php`)
Wenn du das System auf einer Testinstallation erst einmal mit realistischen Teilnehmerlisten, Wartelistenplätzen, U18-Einträgen und Zahlungsständen durchspielen möchtest:
1. Melde dich im Backend (`admin.php`) als **Administrator** an (ohne Admin-Login ist das Werkzeug gesperrt).
2. Rufe im Browser `seed_testdata.php` in deinem Installationsverzeichnis auf (z. B. `https://deine-domain.de/seed_testdata.php` bzw. `https://deine-domain.de/anmeldung/seed_testdata.php`).
3. Dort kannst du mit einem Klick eine Demo-Veranstaltung sowie beliebig viele Zufalls-Anmeldungen erzeugen – und sie später genauso mit einem Klick wieder restlos entfernen.  
   *(Alle Testpersonen erhalten reservierte `@testdaten.invalid`-Adressen, für die das System garantiert keine echten E-Mails nach außen verschickt, sodass keine Unzustellbarkeits-Rückläufer entstehen.)*

---

## Spätere Updates einspielen (ohne Datenverlust)

Wenn es eine neue Programmversion gibt:
1. Lade einfach die neuen Programmdateien (`app/`, `themes/`, `index.php`, `register.php`, `admin.php` usw.) per FTP über die bestehenden Dateien auf deinem Server.
2. **Wichtig:** Lösche oder überschreibe auf dem Server **niemals** den Ordner `storage/config/` (dort liegen deine `config.php` und deine Schlüsseldatei `secret.key.php`) und den Ordner `storage/uploads/` (dort liegen deine hochgeladenen Logos und Dokumente).
3. Rufe danach einfach deine Seite oder das Backend im Browser auf – das integrierte **Auto-Update-Modul** erkennt Versionssprünge vollautomatisch und aktualisiert die Datenbank im Hintergrund, ohne dass Daten verloren gehen.

---

## Backup & Notfall-Hilfe

- **Vollständiges Backup:** Zu einer vollständigen Datensicherung gehören immer **zwei Dinge**:
  1. Ein Backup deiner **MySQL-Datenbank** (über dein Hosting-Menü / phpMyAdmin),
  2. Eine Sicherheitskopie deiner Schlüsseldatei **`secret.key.php`** (standardmäßig unter `storage/config/secret.key.php`, oder an dem Pfad, den du unter *Seiteneinstellungen* gewählt hast).  
  *Ohne die zugehörige Schlüsseldatei können die in der Datenbank verschlüsselten E-Mail-Adressen, Telefonnummern und Gesundheitsdaten nicht wieder entschlüsselt werden!*
- **Notfall-Reset bei verlorenem 2FA-Smartphone + verlorenen Notfallcodes:**
  Falls sich ein Teammitglied komplett ausgesperrt hat, lege per FTP im Ordner `storage/config/` eine einfache Textdatei mit dem Namen **`reset_2fa.txt`** an und schreibe als einzige Zeile die Login-E-Mail-Adresse der betroffenen Person hinein (oder `all` für alle Konten). Beim nächsten Login mit dem regulären Passwort wird 2FA für diesen Account zurückgesetzt und die Datei `reset_2fa.txt` sofort automatisch wieder gelöscht.

---

## Lizenz & Urheberrecht

**(C) 2026 J. Gerhard**

Dieses Projekt ist freie Open-Source-Software und wird unter der **[GNU General Public License v3.0 (GPL-3.0)](LICENSE)** veröffentlicht:
- Kommerzielle und private Nutzung erlaubt
- Veränderung und Weiterentwicklung erlaubt
- Weitergabe nur unter Namensnennung und gleichen Lizenzbedingungen (`GPL-3.0` Copyleft)
- Bereitstellung ohne Gewährleistung und Haftung
