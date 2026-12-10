# Rezepte – „Am Tisch“

Ernestos Rezeptsammlung als Website: **http://heger.earth/rezepte/**

Einzige Quelle ist das GitHub-Repo `ernesto-earth/rezepte` (E-035); was nicht gepusht ist, zählt nicht. Dieser
Ordner ist die Arbeitskopie am Mac Studio (ohne die lokalen Teile, siehe unten). Bearbeitet wird über einen
COS-Auftrag von Hermes oder Claude, nach denselben Regeln in `.hermes.md`: Push auf `main` geht auf Vorprod
(http://heger.earth/vorprod/rezepte/), live erst nach Prüfung und Freigabe nach `prod`.

## Inhalt

| Pfad | Zweck | im Repo |
|---|---|---|
| `claude-seite/rezepte.json` | alle Rezepte (einzige Datenquelle der Seite) | ja |
| `claude-seite/img/` | Rezeptfotos | ja |
| `claude-seite/styles.css`, `site.js`, `fonts/` | Aussehen und Verhalten | ja |
| `claude-seite/build.mjs` | baut `claude-seite/dist/` und prüft jedes Rezept auf Vollständigkeit | ja |
| `.github/workflows/deploy.yml` | baut und lädt bei jedem Push nach heger.earth/rezepte hoch | ja |
| `README.md`, `STATUS.md` | diese Anleitung, aktueller Stand | ja |
| `.hermes.md`, `CLAUDE.md` | gemeinsame Arbeitsregeln für Hermes und Claude (`CLAUDE.md` lädt `.hermes.md`) | ja |
| `pdf/` | Original-Rezept-PDFs aus den Zeitschriften | nein (nur lokal) |
| `rezept-sammlung/` | frühere ChatGPT-Site; seit 2026-11-18 nicht mehr im Projektordner, sondern in `iCloud Drive/COS-Sicherung/altlasten-2026-11-18/Rezepte/` | nein |
| `tmp/`, `work/` | Arbeitsdateien, Designentwürfe | nein |

Der Ordnername `claude-seite` ist historisch; er wird von Chief of Staff referenziert und bleibt vorerst so.

## Neues Rezept ergänzen

Neue Rezepte trägt Hermes ein und veröffentlicht sie (E-024/E-025). Es gibt zwei Wege, beide immer mit
Anzahl der Personen; Mengen werden übernommen, wie die Quelle sie angibt (fehlende bleiben leer):

- **Weg 1 – Link zu einer Rezeptseite:** Auftrag im Cockpit (heger.earth/cos, Projekt Rezepte, „ändern erlaubt“),
  z. B. „Neues Rezept: https://… – eintragen und veröffentlichen“. Hermes führt
  `node rezept-neu.mjs link "<URL>"` aus; das Skript liest Titel, Bild, Zutaten, Schritte, Personen und Zeit aus den
  Rezeptdaten der Seite (schema.org). Fehlt die Personenzahl auf der Seite, im Auftrag dazuschreiben („für 4 Personen“). Seiten ohne
  Rezeptdaten werden aus dem Text gelesen (Abschnitte „Zutaten“ und „Zubereitung“). Fehlt die Personenzahl,
  legt das Skript einen ausgefüllten Entwurf in `eingang/<name>/` an: dort die Personen eintragen, dann Weg 2.
- **Weg 2 – eigenes Bild mit Zutaten und Schritten:** Ordner `eingang/_vorlage` kopieren und umbenennen
  (z. B. `eingang/gulasch`), Foto hineinlegen, `rezept.txt` ausfüllen – geht auch am iPhone in der Dateien-App
  (iCloud Drive › Dokumente › a.5. Projekte › Rezepte › eingang). Dann Auftrag im Cockpit:
  „Neues Rezept aus eingang/gulasch – eintragen und veröffentlichen“. Hermes führt
  `node rezept-neu.mjs ordner eingang/gulasch` aus; der Ordner wandert danach nach `eingang/erledigt/`.

Fehlt etwas (Titel, Personen, Zutaten, Schritte, Bild), trägt das Skript nichts ein und nennt, was fehlt.
Vorschau ohne Änderung: `--probe`. Kategorie erzwingen: `--kategorie fleisch`.

Von Hand (ohne Skript), z. B. für Zeitschriftenrezepte mit PDF:

1. Original-PDF nach `pdf/`, Foto (verkleinert) nach `claude-seite/img/`.
2. Eintrag in `claude-seite/rezepte.json` anlegen (gleiche Felder wie die vorhandenen).
3. Optional lokal prüfen: im Ordner `claude-seite` `node build.mjs` ausführen, `dist/index.html` im Browser öffnen.
4. `STATUS.md` aktualisieren.
5. **Veröffentlichen:** im Projektordner `./veroeffentlichen.sh "COS-…: Kurze Beschreibung"` ausführen
   (macht Hermes bzw. Claude nach jedem Auftrag selbst). Das Skript baut, committet, pusht auf `main`, wartet auf die
   GitHub Action und prüft die Vorprod-Seite; die letzte Zeile `ERGEBNIS:` sagt, ob alles geklappt hat.
   Live geht es erst nach Prüfung mit `./veroeffentlichen.sh --freigeben <commit>` (siehe `.hermes.md`).
6. Nach ca. 1 Minute ist die Seite aktualisiert. Kontrolle auf github.com/ernesto-earth/rezepte unter
   **Actions**: grüner Haken = online, rotes X = Fehler (Log anklicken, siehe Fehlersuche).

## Rezepte auf der Seite bearbeiten (E-027)

Auf **http://heger.earth/rezepte/bearbeiten/** (Benutzer `ernesto`, Passwort aus dem Secret `REZEPTE_EDIT_PASSWORD`)
lassen sich alle Rezepte bearbeiten – Foto austauschen, Titel, Personen, Zeit, Kategorie, Zutaten mit Mengen,
Arbeitsschritte, Tipp – und neue Rezepte anlegen. Jedes Rezept hat unten den Link „Bearbeiten“.
Neue Kategorien: im Formular unter „Neue Kategorie“ Name und Farbe angeben – sie wird in `claude-seite/site.js`
(Liste `CAT`) eingetragen, dem Rezept zugeordnet und erscheint danach überall (Filter, Formular, `rezept-neu.mjs`).
Das Foto wird im Browser auf 800 px verkleinert (geht auch am iPhone).

Speichern schreibt direkt ins Repo (`claude-seite/rezepte.json`, `claude-seite/img/`) und geht **sofort live**
(Branch `prod`, auch wenn auf `main` noch nicht freigegebener Code liegt – Vorprod ist nur für Code-Änderungen);
`main` bekommt die Änderung mit. Nach etwa 1–2 Minuten ist die Seite aktualisiert. Der Projektordner holt die Änderung
automatisch beim nächsten `veroeffentlichen.sh` oder `rezept-neu.mjs` (nur Vorspulen, nie erzwingen).
Zusätzlich holt Hermes jede volle Stunde alle Bearbeitungen ab und dokumentiert sie (E-028):
`aenderungen-abholen.mjs` trägt je Bearbeitung Rezept und geänderte Felder in `AENDERUNGEN.md` ein,
zieht `STATUS.md` nach und pusht nur diese beiden Dateien; der anschließende stündliche Statusabgleich
bringt den Stand ins Cockpit (heger.earth/cos).
Code: `bearbeiten/index.php` (PHP, läuft am Webspace), Zugangsdatei am Server außerhalb des Webordners
unter `rezepte-data/config.php` (schreibt das Deployment aus den Secrets).

## Neu aufsetzen (z. B. neuer Mac oder neues Repo)

1. Voraussetzungen: Git, Node.js ≥ 18 (nur für lokale Tests), GitHub-Konto `ernesto-earth`.
2. Repo anlegen bzw. klonen, Inhalt dieses Ordners hineinlegen, pushen.
3. **FTP-Zugang** im Domaintechnik Control Panel → Modul **FTP**: eigenen FTP-Benutzer nur fürs Deployment anlegen.
   Startordner = Hauptverzeichnis (dort liegen `www`, `logs`, `stats`) → keine weitere Einstellung.
   Startordner = `www` → Repo-Variable `FTP_WEBROOT` mit Wert `./` anlegen.
4. **Secrets** im Repo unter Settings → Secrets and variables → Actions: `FTP_SERVER` (`host28.ssl-net.net`),
   `FTP_USERNAME`, `FTP_PASSWORD`. Anderer Port als 21 → Variable `FTP_PORT`.
   Für das Bearbeiten auf der Seite zusätzlich `REZEPTE_EDIT_PASSWORD` (frei wählbar) und `REZEPTE_GITHUB_TOKEN`
   (fine-grained Token nur für das Repo `rezepte`, Contents: Read and write). Fehlen sie, wird nur die Seite veröffentlicht.
5. Actions → Deploy → **Run workflow**.

## Fehlersuche

- **Build rot:** Die Meldung nennt das Rezept und das fehlende Feld bzw. Bild.
- **Upload rot:** Servername, Port, Benutzer, Passwort prüfen (Secrets).
- **Prüfschritt rot, Upload grün:** Ordner landet woanders → `FTP_WEBROOT` anpassen; oder `.htaccess` leitet um.
- Am Server wird nie gelöscht. Entfernte Bilder bleiben liegen und müssen bei Bedarf im Dateimanager gelöscht werden.
- heger.earth hat derzeit kein gültiges SSL-Zertifikat, deshalb http.
