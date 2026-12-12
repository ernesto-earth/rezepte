# Rezepte „Am Tisch“ – Hinweise für Claude Code

Ernestos Rezeptsammlung, veröffentlicht auf **http://heger.earth/rezepte/** (kein gültiges SSL → http).
Antworten und Commit-Nachrichten auf Deutsch. Ausführliche Anleitung: `README.md`, Stand: `STATUS.md`.

**Gemeinsame Regeln für Claude und Hermes** (COS-Auftrag, Ablauf, Vorprod, Freigabe, Status, neue Rezepte,
Bearbeiten-Seite) stehen in `.hermes.md` im Repo und gelten hier vollständig. Regeln nur dort ändern, nicht hier
doppeln:

@.hermes.md

**Öffentlich, ohne Passwort – endgültig (E-036, Ernesto 2026-11-18):** Das Repo `ernesto-earth/rezepte` bleibt public,
die Rezeptseite (Prod und Vorprod) ist ohne Passwort lesbar. Nicht auf privat stellen, keinen Passwortschutz und keine
solche Rückfrage vorschlagen. Deshalb kommt nur Veröffentlichbares ins Repo (siehe unten); Original-PDFs aus
Zeitschriften und Eingangsmaterial bleiben draußen. Die Bearbeiten-Seite behält ihr eigenes Passwort (E-027).

## Wo die Rezepte liegen

- **Einzige Datenquelle:** `claude-seite/rezepte.json` – ein Array, ein Objekt pro Rezept.
- **Fotos:** `claude-seite/img/<id>.jpg` (verkleinert auf max. 800 px, JPEG).
- Kategorien sind in `claude-seite/site.js` in `const CAT = { 'schlüssel': ['Anzeigename', '#Farbe'], … }`
  definiert (derzeit: gemüse, fleisch, vegetarisch, fisch, süßspeisen, suppen). Neue Kategorie → dort ergänzen.
- Nur lokal beim Besitzer, **nicht im Repo**: `pdf/`, `eingang/`, `tmp/`, `work/` (außer `work/designvorschlag-2026-11-04/`),
  `kontext-readly-artikel.md`. Die alte `rezept-sammlung/` liegt seit 2026-11-18 in
  `iCloud Drive/COS-Sicherung/altlasten-2026-11-18/`.

Schnell nachschlagen:

```bash
node -e 'for (const r of require("./claude-seite/rezepte.json")) console.log(r.id, "|", r.title, "|", r.categories.join(","), "|", r.portions)'
```

## Aufbau eines Rezepts

```jsonc
{
  "id": "grenadiermarsch",            // Pflicht, eindeutig, klein, ohne Umlaute, mit Bindestrichen
  "title": "Grenadiermarsch",         // Pflicht
  "subtitle": "mit Kürbis, …",        // optional
  "image": "img/grenadiermarsch.jpg", // Pflicht, Datei muss existieren
  "alt": "Bildbeschreibung",
  "tags": ["Gemüse", "Fleisch", "Schnell"],
  "categories": ["gemüse", "fleisch"],// Pflicht, Schlüssel aus CAT in site.js
  "portions": "4 Portionen",          // Pflicht, muss eine Zahl enthalten (Basis fürs Umrechnen)
  "time": "30 Minuten", "timeShort": "30 Min.",
  "author": "",
  "source": "GUSTO, 24. September 2026, Seite 42", // Pflicht; Quelle vor dem ersten Komma erscheint im Seitenkopf
  "ingredients": [{ "h": "FÜR DIE SAUCE" }, { "t": "400 g Kürbis, gewürfelt" }], // h = Zwischenüberschrift, t = Zutat
  "steps": ["Schritt 1 …", "Schritt 2 …"], // Pflicht
  "tip": "optional",
  "pdf": "Rezepte/pdf/…pdf",          // optional, nur Verweis auf lokales PDF
  "url": "https://…", "added": "2026-11-06" // optional, bei Rezepten aus dem Web
}
```

Regeln: Mengen so übernehmen, wie die Quelle sie angibt (Zahl + Einheit am Zeilenanfang, z. B. `250 g …`, `½ TL …`,
damit das Umrechnen funktioniert); fehlende Mengen leer lassen, nichts erfinden. Personenzahl ist Pflicht.
Datei mit 2 Leerzeichen eingerückt und UTF-8 (typografische Zeichen wie „ “ ’ – bleiben erhalten).

## Prüfen

```bash
cd claude-seite && node build.mjs && rm -rf dist
```

Der Build bricht ab und nennt Rezept und Feld, wenn etwas fehlt (Pflichtfelder, Bild, Kategorie, Zahl in `portions`,
doppelte ID). Vorschau: `dist/index.html` vor dem Löschen im Browser öffnen (Playwright ist verfügbar).

## Neues Rezept

Drei Wege (Eingabe, Web-Link, PDF), Ablauf und Regeln siehe `.hermes.md` („Neues Rezept“). Kurz:
`node rezept-neu.mjs link "<URL>" | ordner eingang/<name> | pdf eingang/<datei>.pdf [--personen 4] [--kategorie fleisch]
--probe`, dann ohne `--probe`. Bei `ERGEBNIS: ENTWURF` die Meldung befolgen (wörtlich abschreiben oder Lücke melden).
Von Hand nur, wenn der Auftrag es verlangt (Aufbau oben). Uploads von der Bearbeiten-Seite (COS-039) und reine
Inhaltsänderungen gehen mit `./veroeffentlichen.sh --inhalt "…"` direkt live (E-043, `.hermes.md`).

## Nur für Claude

- Node kommt am Mac Studio aus Homebrew (`/opt/homebrew/bin/node`); `veroeffentlichen.sh` nimmt sonst die Node des
  Chief of Staff (`.cos-runtime/bin/node`).
- Technisch abgesichert durch `.claude/hooks/git-branch-guard.py` (Hook in `.claude/settings.json`):
  - E-035: blockiert neue Branches/Worktrees, Push auf andere Branches als main/prod, Force-Push und das Löschen
    von main/prod.
  - Hermes-Sperre: Solange `Chief of Staff/.cos-runtime/abholen.lock` jünger als 3 Stunden ist (Hermes-Lauf aktiv),
    blockiert er Datei-Änderungen im Projekt, schreibende git-Befehle, `veroeffentlichen.sh`, `rezept-neu.mjs`
    und `aenderungen-abholen.mjs`. Dann warten und Ernesto Bescheid geben, nicht umgehen.
- Freigabe von Code nach `prod` nur auf ausdrückliche Anweisung von Ernesto und nur, wenn der Auftrag auf „Geprüft“ steht
  (reine Inhaltsänderungen: `--inhalt`, E-043).
- Vom MacBook aus wird in `a.5. Projekte/` nichts geschrieben; Claude in der Cloud arbeitet im eigenen frischen Klon
  nach denselben Regeln (dort ohne `cos`-Zugriff: Auftragsnummer von Ernesto nennen lassen).
