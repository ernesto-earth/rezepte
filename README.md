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

Drei Wege (COS-036, Upload seit COS-039); jedes Rezept braucht Titel, Anzahl der Personen, Zutaten, Schritte, Foto und Kategorie.
Mengen werden übernommen, wie die Quelle sie angibt (fehlende bleiben leer, nichts wird geschätzt).

| Weg | Auf der Seite heger.earth/rezepte/bearbeiten → „+ Neues Rezept“ | Per Auftrag im Cockpit |
|---|---|---|
| **Eingabe** | „Selbst eingeben“: Formular ausfüllen, speichern | Ordner `eingang/<name>/` mit Foto und `rezept.txt` |
| **Web-Link** | „Aus Link“: Link einfügen, „Übernehmen“ | „Neues Rezept: https://… – eintragen und veröffentlichen“ |
| **PDF** | „Aus PDF“: Datei wählen, „Übernehmen“ | PDF nach `eingang/` legen, „Neues Rezept aus eingang/<datei>.pdf“ |

Alle Wege gehen **direkt live**: neue Rezepte sind reine Inhaltsänderungen (E-043). „Übernehmen“ legt den
Upload außerhalb des Webordners ab; der Mac Studio holt ihn alle 5 Minuten ab (`cos abholen`), legt einen Auftrag mit
„Hermes startet“ an, Hermes trägt das Rezept ein und setzt den Auftrag auf „Live“. Unter „Zuletzt übergeben“ steht die
Auftragsnummer. Personen und Kategorie gibt man dabei nicht an: die Personenzahl kommt aus der Quelle, die Kategorie
ordnet das Skript zu; beides lässt sich danach auf der Seite ändern. Nennt die Quelle keine
Personenzahl, schreibt Hermes das in den Auftrag (dann selbst eingeben oder die Zahl nennen).

**Eingabe per Ordner:** `eingang/_vorlage` kopieren und umbenennen (z. B. `eingang/gulasch`), Foto hineinlegen,
`rezept.txt` ausfüllen – geht auch am iPhone in der Dateien-App (iCloud Drive › Dokumente › a.5. Projekte › Rezepte ›
eingang). Hermes/Claude führt `node rezept-neu.mjs ordner eingang/gulasch` aus; der Ordner wandert danach nach
`eingang/erledigt/`.

**Web-Link:** `node rezept-neu.mjs link "<URL>"` liest Titel, Bild, Zutaten, Schritte,
Personen und Zeit aus den Rezeptdaten der Seite (schema.org als JSON-LD oder Microdata), sonst aus den Abschnitten „Zutaten“/„Zubereitung“.
Fehlt die Personenzahl, im Auftrag dazuschreiben („für 4 Personen“). Findet das Skript gar kein Rezept, legt es einen
Entwurf `eingang/<name>/` mit `seitentext.txt` an; Hermes/Claude schreibt Zutaten und Schritte daraus wörtlich ab.

**PDF:** `node rezept-neu.mjs pdf eingang/<datei>.pdf` legt den Entwurf `eingang/<name>/` an – `rezept.txt` (Kopf
vorbefüllt, z. B. Personen), `pdf-text.txt` (Text des PDFs; gescannte PDFs per Texterkennung), `seite-N.png`
(Seitenbilder) und `bild.jpg` (größtes Foto im PDF) – und verschiebt das PDF nach `pdf/` (bleibt lokal). Hermes/Claude
überträgt Titel, Quelle, Zutaten und Schritte wörtlich in `rezept.txt` und trägt mit Weg „Ordner“ ein; das Rezept
verweist auf das PDF. Braucht `poppler` (`brew install poppler`).

Fehlt etwas Pflichtiges, trägt das Skript nichts ein und nennt, was fehlt (`ERGEBNIS: FEHLER` bzw. `ENTWURF`).
Vorschau ohne Änderung: `--probe`. Kategorie erzwingen: `--kategorie fleisch`.

Rezepte per Auftrag sind reine Inhaltsänderungen und gehen direkt live (E-043):

1. `STATUS.md` aktualisieren.
2. **Veröffentlichen:** im Projektordner `./veroeffentlichen.sh --inhalt "COS-…: Rezept <Titel> ergänzt"` ausführen
   (macht Hermes bzw. Claude selbst). Das Skript lehnt ab, wenn außer `claude-seite/rezepte.json`, `claude-seite/img/`
   und `STATUS.md` etwas geändert ist, baut, committet, pusht auf `main`, stellt den Inhalt auf `prod` und prüft die
   Live-Seite; die letzte Zeile `ERGEBNIS:` sagt, ob alles geklappt hat. Code (alles andere, auch neue Kategorien)
   geht weiter mit `./veroeffentlichen.sh "…"` über Vorprod und `--freigeben` (siehe `.hermes.md`).
3. Kontrolle auf github.com/ernesto-earth/rezepte unter **Actions**: grüner Haken = online, rotes X = Fehler
   (Log anklicken, siehe Fehlersuche).

Von Hand (ohne Skript) nur auf ausdrücklichen Auftrag: Eintrag in `claude-seite/rezepte.json` (gleiche Felder wie die
vorhandenen), Foto verkleinert nach `claude-seite/img/`, prüfen mit `cd claude-seite && node build.mjs`.

## Rezepte auf der Seite bearbeiten (E-027)

Auf **http://heger.earth/rezepte/bearbeiten/** (Benutzer `ernesto`, Passwort aus dem Secret `REZEPTE_EDIT_PASSWORD`)
lassen sich alle Rezepte bearbeiten – Foto austauschen, Titel, Personen, Zeit, Kategorie, Zutaten mit Mengen,
Arbeitsschritte, Tipp, Link zum Original – und neue Rezepte anlegen (selbst eingeben oder „Aus Link“ bzw.
„Aus PDF“ an Hermes übergeben, siehe oben). Jedes Rezept hat unten den Link „Bearbeiten“.
Neue Kategorien: im Formular unter „Neue Kategorie“ Name und Farbe angeben – sie wird in `claude-seite/site.js`
(Liste `CAT`) eingetragen, dem Rezept zugeordnet und erscheint danach überall (Filter, Formular, `rezept-neu.mjs`).
Das Foto wird im Browser auf 800 px verkleinert (geht auch am iPhone).
Löschen (COS-037): in der Bearbeiten-Ansicht ganz unten „Rezept löschen“ aufklappen, „Ja, dieses Rezept löschen“ anhaken
und bestätigen. Entfernt Eintrag und Foto in einem Commit („Rezept gelöscht: …“) und geht wie Speichern sofort live;
wiederherstellen lässt es sich aus der Git-Historie.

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
