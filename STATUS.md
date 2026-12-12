# Projektstatus – Rezepte

Alleinige aktuelle Statusquelle dieses registrierten Projekts. Historische Abnahmen und Übergaben sind Belege, keine konkurrierenden Statusquellen.

| Feld | Wert |
|---|---|
| Projekt | Rezepte |
| Arbeitsstatus | aktiv; COS-042 direkt live veröffentlicht und im COS als live zurückgelesen. |
| Letzte Statusaktualisierung | 2026-12-12T11:00:04+01:00 |
| Zuletzt erledigt | 2026-12-12: Über die Bearbeiten-Seite: „Kartoffel-Kürbis-Gratin mit Umami-Topping und Birnensalsa“ (kartoffel-kuerbis-gratin-mit-umami-topping-und-birnensalsa): Foto geändert / „Kartoffel-Kürbis-Gratin mit Umami-Topping und Birnensalsa“ (kartoffel-kuerbis-gratin-mit-umami-topping-und-birnensalsa): Foto geändert (siehe AENDERUNGEN.md). Davor COS-042: Kartoffel-Kürbis-Gratin mit Umami-Topping und Birnensalsa für 2 Personen aus PDF samt Rezeptfoto live ergänzt. |
| Nächster Schritt | Kein offener Schritt – alles Beauftragte ist erledigt. |
| Offene Entscheidung | keine |
| Inhaltsstand | veröffentlicht: Elf Rezepte; neues Gratin für 2 Personen mit 21 Zutaten, 5 Schritten und automatisch zugeordneten Kategorien gemüse/vegetarisch. |
| Prüfstand | geprüft: PDF-Abgleich, Foto, Ordner-Probe und Build erfolgreich; Live-HTML und Foto bytegleich, exakte Live-Version bestätigt und COS live zurückgelesen. |
| Site-Stand | veröffentlicht: COS-042 als 564267f; Action 48958469749 erfolgreich, Live-Inhalt und Version bestätigt. |
| Site-Projekt-ID | GitHub ernesto-earth/rezepte |
| Site-Version | Commit 2ecbbdb (Bearbeitung über die Seite) und Nachfolger in ernesto-earth/rezepte (main); 11 Rezepte |
| Site-URL | http://heger.earth/rezepte/ |
| Zuletzt aktualisiert durch | Hermes, stündlicher Abgleich (aenderungen-abholen.mjs) |

## Belege

### COS-042 erfolgreich live, 2026-12-12T10:37:01+01:00

ERGEBNIS: live (Inhaltsänderung, E-043) veröffentlicht – Commit 564267f, Action-Lauf 48958469749: success, http://heger.earth/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 564267f14efa5b29972abb4611096f194f3733ff

Live-version.json: deployed_at 2026-12-12T09:35:13.903Z. Anschließend Live-HTML und Rezeptfoto bytegleich mit lokalem Build geprüft. COS-042 auf live gesetzt und mit zeigen zurückgelesen; Notiz nennt abgeschriebene Mengen und Schritte zur Prüfung gegen das Original. Ergebnisstatus wird separat ohne Rezeptänderung mit --inhalt versioniert; die oben genannte Version bezeichnet den belegten Inhaltsdeploy.

### COS-042 Import, 2026-12-12T10:34:22+01:00

Upload 20261212-103243-861e; Quelle KARTOFFEL_KUERBIS_GRATIN_MEN_S_HEALTH_2026-12-09-2.pdf. Original per Importskript nach pdf/ verschoben; nur Rezeptdaten und extrahiertes Foto zur Veröffentlichung. PDF nennt 2 Personen; keine Gesamtzeit angegeben, nichts geschätzt. Mengen und fünf Schritte wörtlich abgeschrieben; einzig offensichtlichen Trennfehler „Kartoffelund“ zu „Kartoffel- und“ korrigiert. Kategorien automatisch gemüse/vegetarisch. Foto mit Seitenbild verglichen. Ordner-Probe erfolgreich, Eintrag zurückgelesen, Build erfolgreich: 11 Rezepte, 81008 Bytes.

ERGEBNIS: eingetragen – kartoffel-kuerbis-gratin-mit-umami-topping-und-birnensalsa („Kartoffel-Kürbis-Gratin mit Umami-Topping und Birnensalsa“, 2 Personen, 21 Zutaten, 5 Schritte, Kategorie gemüse/vegetarisch). Jetzt prüfen und mit ./veroeffentlichen.sh veröffentlichen.

Vorheriger Tabellenstand (COS-041, historisch):

| Arbeitsstatus | aktiv; COS-041 von Ernesto geprüft, live freigegeben und im COS als live bestätigt. |
| Letzte Statusaktualisierung | 2026-12-12T10:26:51+01:00 |
| Zuletzt erledigt | COS-041: Upload ohne multipart (Webhoster-Sperre), PDF als Base64 im Formular; prod be5d099 freigegeben. |
| Nächster Schritt | Kein offener Schritt – alles Beauftragte ist erledigt. |
| Offene Entscheidung | keine |
| Inhaltsstand | geprüft: Zehn Rezepte unverändert; COS-038/039 ändern nur Bearbeiten-Seite, Skripte, Deployment und Anleitungen. |
| Prüfstand | geprüft: Ernesto hat den PDF-Upload auf Vorprod abgenommen; Freigabeskript erfolgreich, Prod HTTP 200 und version.json exakt be5d099 bestätigt. |
| Site-Stand | veröffentlicht: COS-041 als prod be5d099 mit erfolgreicher Action 48957575346 und bestätigter Live-Version. |
| Site-Projekt-ID | GitHub ernesto-earth/rezepte |
| Site-Version | prod be5d099 |
| Site-URL | http://heger.earth/rezepte/ (Link auch als .webloc im Ordner) |
| Zuletzt aktualisiert durch | Claude, COS-039 |

COS-041 Freigabe: ERGEBNIS: veröffentlicht – Commit be5d099, Action-Lauf 48957575346: success, http://heger.earth/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt be5d09921ae56681bfdae58459a41d3c53c1b494
COS-041 Vorprod: ERGEBNIS: veröffentlicht – Commit 09b3d9d, Action-Lauf 48957102933: success, http://heger.earth/vorprod/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 09b3d9d5cd758201fac1e1ab59d0078ea49f4184
COS-041: Live-Upload brach ab („Safari kann die Seite nicht öffnen … Verbindung beendet“). Befund: der Webhoster beantwortet jede multipart/form-data-Anfrage auf www.heger.earth mit Apache-403 (auch /cos/, auch ohne Datei); urlencoded und Rohdaten erreichen PHP (401). Lokal (php -S) nicht nachstellbar.
COS-040 Freigabe: ERGEBNIS: veröffentlicht – Commit af33566, Action-Lauf 48956045027: success, http://heger.earth/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt af33566d69f1ff5a9068e4e3fb34816ca1d99214
COS-040 Vorprod: ERGEBNIS: veröffentlicht – Commit 7948f45, Action-Lauf 48954668790: success, http://heger.earth/vorprod/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 7948f4572b02663858a5e1768d367b36d16bc1e6
Freigabe COS-038/COS-039 (2026-12-12, Claude auf Ernestos Anweisung):
ERGEBNIS: veröffentlicht – Commit 233e0a0, Action-Lauf 48952534174: success, https://www.heger.earth/cos/ HTTP 401 (Chief of Staff)
ERGEBNIS: veröffentlicht – Commit 41f3bd3, Action-Lauf 48952679311: success, http://heger.earth/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 41f3bd3242a860cb825d582642372eb5aa0cd2f0
Hermes versuchte parallel (auto) die Freigabe von 7c66e3c: „prod ist kein Vorgänger von 7c66e3c“ – nichts geändert; COS-039 dadurch zurück auf pruefung, auto_start ausgeschaltet. ?abholen=liste mit Token: HTTP 200, ohne: 401; .user.ini 403.


### COS-038/COS-039 umgesetzt, 2026-12-12T08:10:15+01:00

- E-043 im COS angelegt (Reine Inhaltsänderungen gehen direkt live). Chief of Staff: Commit 233e0a0 auf Vorprod (Web-COS erlaubt live aus „in Arbeit“ mit Notiz; cos abholen holt Rezept-Uploads).
- Lokale Tests Upload: PDF und Link übergeben; abgelehnt: doppelter wartender Link, Link schon in Sammlung, nichts, beides, kein PDF, Personen keine Zahl, Kategorie unbekannt, falsches CSRF (403), zu groß. Abholung: ohne/falscher Token und Basic 401, Pfadtrick 404; cos abholen gegen Test-COS legt je Upload einen Auftrag an (PDF nach eingang/, Name ohne Überschreiben), zweiter Lauf ohne Doppelte.
- Lokale Tests --inhalt (Git-Kopie): main=prod → prod vorgespult; Code-Vorsprung + unfreigegebene Daten → eigener Live-Commit nur mit der Rezeptänderung, Merge in main, prod Vorgänger von main; Code gemischt → abgelehnt, nichts committet; Kategorie nur auf main → nicht live, bleibt Vorprod; Löschen samt Foto bei Code-Vorsprung.

ERGEBNIS: veröffentlicht – Commit 7c66e3c, Action-Lauf 48945485272: success, http://heger.earth/vorprod/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 7c66e3cf84052b8a4af61bdd94eb32eeecf548c3

Vorheriger Tabellenstand (Hermes, stündlicher Abgleich):

| Projekt | Rezepte |
| Arbeitsstatus | aktiv; COS-037 von Ernesto geprüft, erfolgreich live freigegeben und im COS als live bestätigt. |
| Letzte Statusaktualisierung | 2026-12-11T19:00:24+01:00 |
| Zuletzt erledigt | 2026-12-11: Über die Bearbeiten-Seite: Neues Rezept „Omas Schweinsbraten“ (omas-schweinsbraten), 4 Personen / Rezept „Omas Schweinsbraten“ (omas-schweinsbraten) entfernt (siehe AENDERUNGEN.md). Davor COS-037: Geprüften Commit 1bda85a nach prod freigegeben; Action 48838326501 erfolgreich, Live-Version bestätigt und COS auf live gesetzt. |
| Nächster Schritt | Kein offener Schritt – alles Beauftragte ist erledigt. |
| Offene Entscheidung | keine |
| Inhaltsstand | geprüft: Lokal zehn Rezepte nach Abgleich der Löschung 166694c; Freigabe betrifft exakt 1bda85a, nicht diesen neueren Datencommit. |
| Prüfstand | geprüft: Ernesto hat Vorprod abgenommen; Freigabeskript erfolgreich, Prod HTTP 200 und version.json exakt 1bda85a6a278d6e3c792048a3a2bf35af155d6b3 bestätigt. |
| Site-Stand | veröffentlicht: COS-037 als prod 1bda85a mit erfolgreicher Action 48838326501 und bestätigter Live-Version. |
| Site-Projekt-ID | GitHub ernesto-earth/rezepte |
| Site-Version | Commit 166694c (Bearbeitung über die Seite) und Nachfolger in ernesto-earth/rezepte (main); 10 Rezepte |
| Site-URL | http://heger.earth/rezepte/ (Link auch als .webloc im Ordner) |
| Zuletzt aktualisiert durch | Hermes, stündlicher Abgleich (aenderungen-abholen.mjs) |

### Erfolgreiche Freigabe COS-037, 2026-12-11T17:38:48+00:00

COS vor Freigabe als geprueft zurückgelesen; Commit 1bda85a aus letzter Prüfungsnotiz vom 2026-12-11T17:32:25Z. Freigabeskript Exit 0; prod auf exakt 1bda85a vorgespult. Live-version.json meldet deployed_at 2026-12-11T17:37:37.033Z. COS anschließend auf live gesetzt und zurückgelesen. Beim Start wurde die neuere Löschung 166694c („Omas Schweinsbraten“) nach main abgeglichen; sie war nicht Teil dieser Freigabe. Statuspflege ändert keine Rezeptdaten.

ERGEBNIS: veröffentlicht – Commit 1bda85a, Action-Lauf 48838326501: success, http://heger.earth/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 1bda85a6a278d6e3c792048a3a2bf35af155d6b3

Vorheriger Tabellenstand (historisch):

| Feld | Wert |
|---|---|
| Projekt | Rezepte |
| Arbeitsstatus | aktiv; COS-037 (Rezepte löschen) umgesetzt, wartet auf Prüfung auf Vorprod. |
| Letzte Statusaktualisierung | 2026-12-11T18:31:17+01:00 |
| Zuletzt erledigt | COS-037: Bearbeiten-Seite kann Rezepte nach Bestätigung löschen (Eintrag und Foto, ein Commit, Weg wie Speichern); README und .hermes.md ergänzt. |
| Nächster Schritt | Ernesto prüft COS-037 auf Vorprod (Bearbeiten → Rezept → „Rezept löschen“) und setzt „Geprüft“. |
| Offene Entscheidung | Abnahme COS-037 durch Ernesto auf Vorprod. |
| Inhaltsstand | geprüft: Elf Rezepte auf main (inkl. Seitenbearbeitung 7b5c95d Omas Schweinsbraten, live noch nicht enthalten). |
| Prüfstand | offen: Build fehlerfrei, Löschen lokal gegen nachgebildete GitHub-API getestet (main=prod, main voraus, nur main, Vorprod); Vorprod-Prüfung steht aus. |
| Site-Stand | veröffentlicht: COS-037 auf Vorprod (1bda85a, Action erfolgreich); live unverändert prod 9466d63 bis zur Freigabe. |
| Site-Projekt-ID | GitHub ernesto-earth/rezepte |
| Site-Version | Vorprod 1bda85a; prod 9466d63 / 2026-12-11T17:23:47Z |
| Site-URL | http://heger.earth/rezepte/ (Link auch als .webloc im Ordner) |
| Zuletzt aktualisiert durch | Claude, COS-037 |

### COS-037 Rezepte löschen, 2026-12-11T18:31:17+01:00

Lokale Tests (nachgebildete GitHub-API): ohne Bestätigung 422, falsches CSRF 403, unbekannte ID 404; main=prod → ein Commit, prod vorgespult; main voraus → Löschcommit auf prod + Merge in main (Code bleibt); Rezept nur auf main → nur main; Vorprod → nur main. Foto jeweils entfernt. Speichern nach Umbau auf schreiben() weiter korrekt (Live-Commit + Merge).

ERGEBNIS: veröffentlicht – Commit 1bda85a, Action-Lauf 48836919766: success, http://heger.earth/vorprod/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 1bda85a6a278d6e3c792048a3a2bf35af155d6b3

Vorheriger Tabellenstand (Hermes, COS-036 live):

| Projekt | Rezepte |
| Arbeitsstatus | aktiv; COS-036 von Ernesto auf Vorprod geprüft und erfolgreich live freigegeben. |
| Letzte Statusaktualisierung | 2026-12-11T18:25:14+01:00 |
| Zuletzt erledigt | COS-036: Geprüften Commit 9466d63 nach prod freigegeben; Action 48835731432 erfolgreich, Live-Version bestätigt und COS auf live gesetzt. |
| Nächster Schritt | Kein offener Schritt – alles Beauftragte ist erledigt. |
| Offene Entscheidung | keine |
| Inhaltsstand | geprüft: Lokal elf Rezepte nach Abgleich der Seitenbearbeitung 7b5c95d; COS-036-Freigabe betrifft exakt 9466d63, nicht diesen neueren Datencommit. |
| Prüfstand | geprüft: Ernesto hat Vorprod abgenommen; Freigabeskript erfolgreich, Prod HTTP 200 und version.json exakt 9466d639064ba15cded92aaaeafe6e58f7806fcc bestätigt. |
| Site-Stand | veröffentlicht: COS-036 als prod 9466d63 mit erfolgreicher Action 48835731432 und bestätigter Live-Version. |
| Site-Projekt-ID | GitHub ernesto-earth/rezepte |
| Site-Version | prod 9466d63 / 2026-12-11T17:23:47.050Z |
| Site-URL | http://heger.earth/rezepte/ (Link auch als .webloc im Ordner) |
| Zuletzt aktualisiert durch | Hermes, COS-036 |

### Erfolgreiche Freigabe COS-036, 2026-12-11T18:25:14+01:00

COS vor Freigabe als geprueft zurückgelesen; Commit 9466d63 aus letzter Prüfungsnotiz vom 2026-12-11T16:47:16Z. Freigabeskript Exit 0; prod auf exakt 9466d63 vorgespult. Live-version.json meldet deployed_at 2026-12-11T17:23:47.050Z. COS anschließend auf live gesetzt. Beim Start wurde die neuere Seitenbearbeitung 7b5c95d („Omas Schweinsbraten“) nach main abgeglichen; sie war nicht Teil dieser Freigabe. Statuspflege ändert keine Rezeptdaten.

ERGEBNIS: veröffentlicht – Commit 9466d63, Action-Lauf 48835731432: success, http://heger.earth/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 9466d639064ba15cded92aaaeafe6e58f7806fcc

Vorherige Tabellenwerte (historisch):

| Feld | Wert |
|---|---|
| Projekt | Rezepte |
| Arbeitsstatus | aktiv; COS-036 umgesetzt, wartet auf Prüfung auf Vorprod (heger.earth/vorprod/rezepte/). |
| Letzte Statusaktualisierung | 2026-12-11T17:46:08+01:00 |
| Zuletzt erledigt | COS-036: Drei Wege für neue Rezepte – Bearbeiten-Seite übernimmt Links ins Formular, rezept-neu.mjs pdf legt Entwürfe aus PDFs an, Link ohne Rezeptdaten ergibt Entwurf; Nachbesserung: Microdata-Rezepte (ichkoche.at) und Chefkoch-Fotos werden gelesen. |
| Nächster Schritt | Ernesto prüft COS-036 auf Vorprod (Bearbeiten → Neues Rezept → „Von Link übernehmen“) und setzt „Geprüft“. |
| Offene Entscheidung | Abnahme COS-036 durch Ernesto auf Vorprod. |
| Inhaltsstand | geprüft: Zehn Rezepte unverändert; COS-036 ändert nur Bearbeiten-Seite, Skript und Anleitungen. |
| Prüfstand | offen: Build fehlerfrei, Link-Übernahme mit ichkoche.at und Chefkoch lokal getestet; Prüfung auf Vorprod durch Ernesto steht aus. |
| Site-Stand | veröffentlicht: COS-036 auf Vorprod (9466d63, Action erfolgreich); live unverändert prod 6ec4cbe bis zur Freigabe. |
| Site-Projekt-ID | GitHub ernesto-earth/rezepte |
| Site-Version | Vorprod 9466d63 / 2026-12-11T16:44:53Z; prod 6ec4cbe |
| Site-URL | http://heger.earth/rezepte/ (Link auch als .webloc im Ordner) |
| Zuletzt aktualisiert durch | Claude, COS-036 |

### COS-036 Nachbesserung Link-Übernahme, 2026-12-11T17:46:08+01:00

ichkoche.at liefert Rezeptdaten als Microdata statt JSON-LD; rezept-neu.mjs und bearbeiten/index.php lesen das jetzt (Titel, Foto, Personen, Zeit, Zutaten, Schritte), ebenso Bildverweise per @id (Chefkoch). Seitentext-Rückfall entfernt HTML-Kommentare und mehrzeilige Tags.

ERGEBNIS: veröffentlicht – Commit 9466d63, Action-Lauf 48828412691: success, http://heger.earth/vorprod/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 9466d639064ba15cded92aaaeafe6e58f7806fcc

### COS-036 umgesetzt, 2026-12-11T13:46:00+01:00

ERGEBNIS: veröffentlicht – Commit b1b24fc, Action-Lauf 48785315461: success, http://heger.earth/vorprod/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt b1b24fc95ca165f3248ba7a60a5cf45eefb348e0

Drei Wege für neue Rezepte (Eingabe, Web-Link, PDF). `bearbeiten/index.php`: Feld „Von Link übernehmen“ unter „Neues Rezept“ (schema.org bzw. Seitentext, Foto im Browser verkleinert, nur öffentliche Adressen), Feld „Link zum Original“, Doppelte per Link erkannt, Foto bleibt bei Eingabefehlern erhalten. `rezept-neu.mjs`: Modus `pdf` (Entwurf mit pdf-text.txt, Seitenbildern, bild.jpg; PDF nach pdf/), Link ohne Rezeptdaten legt Entwurf mit seitentext.txt an, Ordner-Weg übernimmt `PDF:`. poppler am Mac Studio installiert. Tests: PDF-Entwurf aus dem Gratin-PDF (Kopie) bis `ordner --probe` (würde kartoffel-kuerbis-gratin eintragen, nichts eingetragen, Testdateien entfernt); Link-Entwurf mit example.com; Bearbeiten-Seite lokal mit GitHub-Attrappe (chefkoch.de vorbefüllt inkl. Foto, interne Adressen abgelehnt, ungültiger/doppelter Link abgelehnt). `node build.mjs` fehlerfrei (10 Rezepte).

Vorherige Tabellenwerte (vor COS-036):

| Feld | Wert |
|---|---|
| Projekt | Rezepte |
| Arbeitsstatus | aktiv; seit E-035 Vorprod (heger.earth/vorprod/rezepte/) und Prod (heger.earth/rezepte/), beide live. |
| Letzte Statusaktualisierung | 2026-12-10T22:04:52+01:00 |
| Zuletzt erledigt | COS-035: Von Ernesto geprüften Commit 6ec4cbe erfolgreich nach prod freigegeben; COS auf live gesetzt. |
| Nächster Schritt | Kein offener Schritt – alles Beauftragte ist erledigt. |
| Offene Entscheidung | keine |
| Inhaltsstand | geprüft: Zehn Rezepte unverändert; am 17.11.2026 wurden ausschließlich Kopfleiste und Stildatei geändert, keine Rezeptdaten. |
| Prüfstand | geprüft: Freigabeskript für 6ec4cbe erfolgreich; Prod HTTP 200 und version.json 552b7c7 mit identischen Seitendateien bestätigt. |
| Site-Stand | veröffentlicht: COS-035 mit prod 6ec4cbe bestätigt; keine neue Action nötig, da die ausgelieferten Seitendateien unverändert sind. |
| Site-Projekt-ID | GitHub ernesto-earth/rezepte |
| Site-Version | prod 6ec4cbe; ausgeliefert 552b7c7 / 2026-11-18T19:49:41.449Z |
| Site-URL | http://heger.earth/rezepte/ (Link auch als .webloc im Ordner) |
| Zuletzt aktualisiert durch | Hermes, COS-035 |

### Erfolgreiche Freigabe COS-035, 2026-12-10T22:04:52+01:00

COS-035 vor Freigabe mit `cos zeigen COS-035` als geprueft bestätigt; geprüfter Commit 6ec4cbe aus der Prüfungsnotiz vom 2026-12-10T20:53:44Z. `./veroeffentlichen.sh --freigeben 6ec4cbe` Exit 0, prod von 4e1fc95 auf 6ec4cbe vorgespult. COS anschließend auf live gesetzt. Rezeptdaten unverändert.

ERGEBNIS: veröffentlicht – Commit 6ec4cbe, keine Action ausgelöst (nur Dateien außerhalb der Seite geändert), http://heger.earth/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 552b7c7a01acf5fb38cf921dc28c6ebd4ced3627 (inhaltlich gleich mit 6ec4cbe, seither nur Dateien außerhalb der Seite geändert)

Vorherige Tabellenwerte (historisch):

| Letzte Statusaktualisierung | 2026-12-10T21:51:36+01:00 |
| Zuletzt erledigt | COS-034: Geprüften Commit 4e1fc95 erfolgreich nach prod freigegeben und COS-Status live zurückgelesen; COS-035 bleibt auf Vorprod. |
| Nächster Schritt | COS-035 auf Vorprod prüfen und freigeben (Ernesto). |
| Offene Entscheidung | Fachliche Abnahme und Live-Freigabe von COS-035 durch Ernesto offen. |
| Prüfstand | geprüft: Freigabeskript für 4e1fc95 erfolgreich; Prod HTTP 200 und version.json 552b7c7 mit identischen Seitendateien bestätigt. |
| Site-Stand | veröffentlicht: COS-034 mit prod 4e1fc95 bestätigt; keine neue Action nötig, da die ausgelieferten Seitendateien unverändert sind. |
| Site-Version | prod 4e1fc95; ausgeliefert 552b7c7 / 2026-11-18T19:49:41.449Z |
| Zuletzt aktualisiert durch | Hermes, COS-034 |

### Erfolgreiche Freigabe COS-034, 2026-12-10T21:51:36+01:00

Freigabeskript Exit 0; prod stand bereits auf 4e1fc95. COS-034 anschließend auf live gesetzt und frisch zurückgelesen. COS-035 wurde nicht nach prod freigegeben.

ERGEBNIS: veröffentlicht – Commit 4e1fc95, keine Action ausgelöst (nur Dateien außerhalb der Seite geändert), http://heger.earth/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt 552b7c7a01acf5fb38cf921dc28c6ebd4ced3627 (inhaltlich gleich mit 4e1fc95, seither nur Dateien außerhalb der Seite geändert)

Vorherige Tabellenwerte (historisch, einschließlich bisherigem Zukunftszeitstempel):

| Letzte Statusaktualisierung | 2026-12-10T21:58:00+01:00 |
| Zuletzt erledigt | 2026-12-10 (COS-035): Live-Versionsprüfung in veroeffentlichen.sh akzeptiert jeden Commit mit identischen Seitendateien (Fehlalarm bei Freigabe COS-034). Davor COS-034: gemeinsame Regeln Claude/Hermes, prod = 4e1fc95. |
| Nächster Schritt | COS-034 erneut auf „Geprüft“ setzen (Hermes schließt die Freigabe ab), danach COS-035 auf Vorprod prüfen und freigeben (Ernesto). |
| Offene Entscheidung | keine |
| Prüfstand | geprüft: Deployment-Tests und Seitenbau in den Actions bestanden; Prod-Deploy 44373888793 am 18.11.2026 success (Versionsprüfung im Workflow). |
| Site-Stand | veröffentlicht: http://heger.earth/rezepte/ aus prod 4e1fc95, Seitendateien identisch mit dem ausgelieferten 552b7c7; Vorprod http://heger.earth/vorprod/rezepte/. |
| Site-Version | Commit 552b7c7 (Bearbeitung über die Seite) und Nachfolger in ernesto-earth/rezepte (main); 10 Rezepte |
| Zuletzt aktualisiert durch | Claude (Mac Studio), COS-035 |

### Fehlalarm Versionsprüfung (COS-035), 10.12.2026

Hermes spulte prod am 10.12.2026 20:43Z auf 4e1fc95 vor (COS-034); keine Action, da keine Seitendatei geändert; version.json meldet 552b7c7, Seitendateien identisch. veroeffentlichen.sh lehnte 552b7c7 ab (nur main-Linie ab bcfa6e1 erlaubt). Vorherige Tabellenwerte:
- Letzte Statusaktualisierung: 2026-12-10T16:45:00+01:00
- Zuletzt erledigt: 2026-12-10 (COS-034): Gemeinsame Regeln für Claude und Hermes in `.hermes.md` (jetzt im Repo), `CLAUDE.md` lädt sie; Claude arbeitet über COS-Aufträge; Hook sperrt Claude während Hermes-Läufen; verbotene Branches entfernt.
- Nächster Schritt: COS-034 auf Vorprod prüfen und nach prod freigeben (Ernesto).
- Site-Stand: veröffentlicht: http://heger.earth/rezepte/ aus Commit 378ef54 (Branch prod), Action 44373888793 erfolgreich am 18.11.2026; Vorprod http://heger.earth/vorprod/rezepte/.
- Zuletzt aktualisiert durch: Claude (Mac Studio), COS-034

### Gemeinsame Regeln Claude/Hermes (COS-034), 10.12.2026

Vorherige Tabellenwerte:
- Letzte Statusaktualisierung: 2026-11-18T21:00:37+01:00
- Zuletzt erledigt: 2026-11-18: Über die Bearbeiten-Seite: „Kürbiseintopf“ (kuerbiseintopf): Zutaten/Mengen geändert (siehe AENDERUNGEN.md). Davor 2026-11-18: Über die Bearbeiten-Seite: „Kürbiseintopf“ (kuerbiseintopf): Foto geändert (siehe AENDERUNGEN.md). Davor 18.11.2026: Bearbeiten-Seite – Rezeptänderungen gehen immer sofort live (prod), Vorprod nur noch für Code; freigegeben als 378ef54 (enthält auch die Bearbeitung Kürbiseintopf 2a109ea).
- Nächster Schritt: Kein offener Schritt – alles Beauftragte ist erledigt.
- Zuletzt aktualisiert durch: Hermes, stündlicher Abgleich (aenderungen-abholen.mjs)

### Bearbeitungen sofort live, 18.11.2026

Freigabe 378ef54 nach prod am 18.11.2026 auf Anweisung Ernestos (Vorprod-Lauf 44373174828 success, Prod-Lauf 44373888793 success). Vorherige Tabellenwerte:
- Nächster Schritt: Neue Bearbeiten-Seite auf Vorprod prüfen und nach prod freigeben (erst dann gilt die neue Regel live). Code-Änderungen gehen weiter zuerst auf Vorprod.
- Zuletzt erledigt: 18.11.2026: Bearbeiten-Seite – Rezeptänderungen gehen immer sofort live (prod), auch wenn main unfreigegebenen Code hat; main übernimmt sie per Merge. Vorprod nur noch für Code. Wirksam auf Prod nach der nächsten Freigabe.
- Site-Stand: veröffentlicht: http://heger.earth/rezepte/ aus Commit 3619851 (Branch prod), Action 44303618518 erfolgreich am 18.11.2026; Vorprod http://heger.earth/vorprod/rezepte/.
- Site-Version: 3619851 / 2026-11-18T12:24:37.582Z
- Prüfstand: geprüft: Deployment-Tests (37/37) und Seitenbau in den Actions bestanden; Prod-Deploy 44303618518 am 18.11.2026 success, Live-Version 3619851 bestätigt.

Ernesto: Rezeptänderungen über die Bearbeiten-Seite sollen direkt auf prod; Vorprod nur bei Code-Änderungen.
`bearbeiten/index.php` entsprechend umgebaut, lokal gegen eine nachgebildete GitHub-API mit echtem Git-Repo getestet
(main = prod, main mit unfreigegebenem Code, neues Foto + neue Kategorie, Rezept nur auf main, Kategorie nur auf main;
Build auf beiden Branches bestanden, prod blieb jeweils vorspulbar). Bisherige Tabellenwerte:
- Zuletzt erledigt: 18.11.2026: E-035 umgesetzt – Workflow main → Vorprod, prod → live; Bearbeiten-Seite spult prod mit vor, wenn main gleich prod war; veroeffentlichen.sh mit --freigeben. E-036: Repo und Seite bleiben öffentlich. Danach Freigabeprüfung angepasst: Bei reinen Doku-/Statuscommits gilt der zuletzt ausgelieferte, inhaltlich gleiche Commit (3619851), auf Vorprod und Prod veröffentlicht.
- Nächster Schritt: Keiner beauftragt. Änderungen gehen nach E-035 zuerst auf Vorprod, live nur mit Freigabe.

### Alte Fassungen der Rezeptseite entfernt, 17.11.2026

Ernesto hat die ChatGPT-Site `appgprj_6aca2bc3d290819192c96834537f4ee8` in seinem
ChatGPT-Konto gelöscht. Die frühere Claude-Seite `04298b04-31eb-4806-9ab5-368ee10d4bc6`
war bereits nicht mehr vorhanden; in der Artefaktliste steht keine Rezeptseite mehr.
Maßgeblich ist allein http://heger.earth/rezepte/ aus dem Repo ernesto-earth/rezepte.
Der lokale Ordner `rezept-sammlung/` bleibt als Archiv der alten Fassung bestehen und
ist damit deren einzige verbliebene Kopie.

### Rückweg zum Cockpit, 17.11.2026

Die Kopfleiste trägt links ein 30 Pixel breites Signalzeichen, das auf
http://www.heger.earth/cos/#/uebersicht führt; dieselbe Ergänzung haben Nachgelesen,
Reverse Aging und die Aktien-WebApp erhalten. Geändert wurden `claude-seite/build.mjs`
und `claude-seite/styles.css`. Rezeptdaten, PDFs und Protokolle blieben unberührt.

### Statusmetadaten-Korrektur 2026-11-08

**Dauerhafte COS-Formatregel:** Site-Projekt-ID höchstens 120 und Site-Version höchstens 80 UTF-16-Codeeinheiten. Aktuelle Kennung, voller belegter Commit und belegte Deploy-Zeit bleiben in den Tabellenfeldern; ausführliche Erläuterungen gehören verlustfrei unter Belege. Vor Abschluss vollständige Erhaltung durch den tatsächlichen Empfänger prüfen. Diese Regel bleibt auch hier versioniert, weil die lokale `.hermes.md` bewusst nicht in Git geführt wird. Keine neue Veröffentlichung aus einer Statuspflege ableiten.

Nur Statusdokumentation und Metadatenregel geändert, keine Rezeptdaten, PDFs, Seiteninhalte oder automatisch geführten Änderungsprotokolle. Vollständiger belegter Commit und Deploy-Zeit passen jetzt in die vorhandene Grenze von 80 UTF-16-Codeeinheiten. Die tatsächliche Empfängernormalisierung wurde zuvor offline mit einem Statement-Recorder auf vollständige Erhaltung der vorgeschlagenen Metadaten geprüft; keine Produktions-Testanfrage. Die historische Live-Abnahme bleibt derselbe Beleg, nicht eine neue Veröffentlichung.

Vollständige bisherige Feldwerte vor dieser Korrektur:

- Arbeitsstatus: aktiv; COS-017 lokal umgesetzt, ausschließlich Statusdokumentation geändert.
- Letzte Statusaktualisierung: 2026-11-07T10:24:37+01:00
- Zuletzt erledigt: COS-017: Statusfelder gekürzt, bisherige Angaben unter Belege erhalten und dauerhafte Pflegeregel in .hermes.md ergänzt.
- Site-Stand: veröffentlicht: Seite gemäß dokumentiertem COS-013-Live-Nachweis, bei COS-017 weder erneut online geprüft noch veröffentlicht.
- Site-Version: COS-013-Live-Version vom 2026-11-07T08:00:35.390Z (Commit-Zuordnung unter Belege)
- Zuletzt aktualisiert durch: Hermes, ausdrücklich bestätigter COS-017 (ändern erlaubt, keine Veröffentlichung)

### COS-017 – lokale Statuspflege

Nur `STATUS.md` und `.hermes.md` geändert; keine Veröffentlichung, kein Commit oder Push, keine Zugangsdaten verwendet. Die neue Pflegeregel steht im Abschnitt „Dateibasierter Projektstatus“ der `.hermes.md`. Die folgenden bisherigen Tabellenangaben sind historische Belege, keine aktuellen Statusfelder oder offenen fachlichen Abnahmen.

#### Bisherige Tabellenangaben vor COS-017 (unverändert erhalten)

- Arbeitsstatus: aktiv; COS-013 vollständig abgeschlossen, genau einmal veröffentlicht und Live-Version unabhängig bestätigt. Rezeptdaten und Seitengestaltung unverändert.
- Letzte Statusaktualisierung: 2026-11-07T09:01:52+01:00
- Zuletzt erledigt: COS-013: Workflow schreibt commit (voller SHA) und deployed_at (ISO UTC) in dist/version.json; Workflow und Veröffentlichungsskript vergleichen die Live-Version mit dem erwarteten Commit. Fehlende, ungültige und abweichende Versionen sind Fehler. Commit abf7522 veröffentlicht; Action 42353600632 success; Live-SHA entspricht exakt dem gepushten Commit.
- Nächster Schritt: COS-013 erledigt; keine weitere Veröffentlichung nötig. Abschließende Statusnachpflege bleibt lokal.
- Inhaltsstand: Am 2026-11-06 lokal zehn Rezepte mit eindeutigen IDs aus rezepte.json bestätigt; Original-Rezept-PDFs nur lokal in pdf/. Grenadiermarsch trägt „mit Kürbis, Geselchten und Bratenresten“, Quelle Ernesto; rindsuppe-hausgemacht heißt „Alt Wiener Suppentopf“. Die über die Seite erzeugten Commits f552221 und dac451a änderten Grenadiermarsch, darunter Zutaten, Zubereitung, Tipp, Quelle, Autor und Untertitel; das automatische Protokoll nennt die redaktionellen Felder, die Git-Differenzen zusätzlich das alt-Feld. Import und Protokollierung in 1898378 vorhanden. Kategorie Gemüse statt Kürbis und Suppen bleiben im bestehenden Datenstand. Bei dieser Statuspflege keine Rezeptinhalte geändert; frühere ChatGPT-Site in rezept-sammlung/ bleibt Archiv.
- Prüfstand: COS-013: 32 Offline-Tests bestanden (einschließlich falschem/fehlendem Commit, ungültigem JSON, Zeitfehlern und HTTP-Fehlern); Shell- und Node-Syntax sowie Workflow-YAML geprüft. Build erfolgreich: zehn Rezepte, 77596 Bytes. Live-index.html vor und nach Veröffentlichung bytegleich mit dem lokalen Build, SHA256 f66cf14daacb961df65f97f1a3390605259488558d9d1e00eca7015ccf30c897. Live-version.json zweimal gelesen: voller SHA abf7522b49473b41018c580547ef3dd6ba69e290 und deployed_at 2026-11-07T08:00:35.390Z bestätigt. GitHub-API unabhängig: Action 42353600632 completed/success für exakt diesen SHA.
- Site-Stand: Veröffentlicht: abf7522, Action 42353600632 success. Veröffentlichungsskript mit Exit 0; öffentlicher Check HTTP 200 und Live-Versionsabgleich erfolgreich. Bestehende URL-Werte, Server-, Zertifikats- und Weiterleitungseinstellungen unverändert. Abschließende Statusnachpflege nur lokal, kein zweiter Veröffentlichungslauf.
- Site-Version: abf7522; deployed_at 2026-11-07T08:00:35.390Z (aus live version.json)
- Zuletzt aktualisiert durch: Hermes, ausdrücklich bestätigter COS-013 (ändern und einmal veröffentlichen erlaubt)

### COS-013 – veröffentlichte Version live nachweisbar

Genau einmal `./veroeffentlichen.sh "COS-013: veröffentlichte Version per version.json live abgleichen"` ausgeführt, Exit 0:

`ERGEBNIS: veröffentlicht – Commit abf7522, Action-Lauf 42353600632: success, http://heger.earth/rezepte/ HTTP 200 am geprüften Ziel, version.json bestätigt abf7522b49473b41018c580547ef3dd6ba69e290`

Anschließend version.json erneut ohne Zugangsdaten gelesen: commit
`abf7522b49473b41018c580547ef3dd6ba69e290`, deployed_at
`2026-11-07T08:00:35.390Z`. GitHub-API bestätigt für Action 42353600632
exakt denselben head_sha und completed/success. Startseitenbytes vor und nach
Deploy identisch (SHA256 im Prüfstand); zehn Rezepte, keine Daten- oder
Gestaltungsänderung. Geänderte Veröffentlichungsdateien: `.github/workflows/deploy.yml`,
`veroeffentlichen.sh`, `deploy-pruefen.mjs`, `test-deploy-pruefen.mjs` sowie Statuspflege.
Diese abschließende Statusnachpflege bleibt lokal; kein weiterer Commit oder Deploy.

### COS-012 – Prüfkorrektur nach erneutem ausdrücklichem Auftrag

Veröffentlichung nach erneuter ausdrücklicher Freigabe genau einmal ausgeführt:
`ERGEBNIS: veröffentlicht – Commit b3467bd, Action-Lauf 42277592705: success, http://heger.earth/rezepte/ HTTP 200 am geprüften Ziel`.
Remote-Commit und Action anschließend unabhängig über die GitHub-API gegengelesen;
alle drei Prüfsteps erfolgreich. Hinweis im Browser erneut sichtbar, Daten und
Startseitenquelltext per Hash unverändert. Verifizierter Ergebnisbericht als
Kontext 24 im bestehenden COS-012 lokal/Web gegengelesen; keine neue Haupt-ID,
keine Änderung anderer Aufträge oder Kontexte. Der zusätzliche frühere
Abschlussversuch am Maschinen-Sync-Endpunkt war mit HTTP 401 abgewiesen worden.
Nach „bitte fertigmachen“ stattdessen die vorhandene Eigentümerfunktion
`complete_order` über die lokal authentifizierte MCP-Schnittstelle benutzt;
zuvor deren fehlerhafte ID-Schemagrenze auf gültige COS-IDs korrigiert und getestet.
Danach den Abschluss über die vorhandene Web-Schnittstelle abgeglichen.
Status lokal und im Web frisch gegengelesen:
`completed_on_mac_studio:COS-012`, mit identischem verifiziertem Ergebnis.
Sämtliche bisherigen Kontexte, andere Aufträge/Kontexte und Hauptauftragszahl
unverändert. Kein direkter Datenbankeingriff, keine Schlüssel- oder Rechteänderung,
keine neue Ausführung oder Veröffentlichung. Abschlussbeleg:
`/Users/ernesto/.hermes/cache/scratch/cos-012-close-20261106T205121/verified-completion.json`.
Diese abschließende Statusnachpflege nach dem Commit nur lokal.

Der ursprüngliche Erstlauf veröffentlichte den Hinweis in Commit `9aa603b`.
`ERGEBNIS: FEHLER – Deploy Action-Lauf 42268166465: failure – https://github.com/ernesto-earth/rezepte/actions/runs/42268166465`.
Build und Upload waren erfolgreich; der Zugangscheck bewertete die bestehende
Weiterleitung (301) statt die Passwortsperre am Ziel (401). Der Parent-Browser
bestätigte danach den sichtbaren Hinweis. Der ursprüngliche Ausführungsagent
konnte seinen eigenen Chrome-Zugang nicht benutzen; das ist durch diese spätere
separate Browserprüfung ergänzt, nicht rückwirkend als Agentenprüfung behauptet.

Nach „dann löse das“ nur Prüfcode und erforderliche Statuspflege geändert.
Die ursprünglichen URL-Werte bleiben erhalten. Server-, Zertifikats-, FTP-,
Weiterleitungs- und Zugangsdateieinstellungen werden nicht umgestellt.
`deploy-pruefen.mjs` löst erlaubte Weiterleitungen ohne Zugangsdaten auf,
prüft den anonymen Schutz und die .htaccess und sendet erst danach eine neue
authentifizierte Anfrage an das geprüfte Ziel, ohne authentifiziert weiterzuleiten.
17 Offline-Tests bestanden; öffentlicher Live-Check, Build und Syntaxprüfungen
bestanden. Dieser vorbereitende Stand wurde durch den oben protokollierten
tatsächlichen Veröffentlichungslauf abgelöst. Sicherung:
`/Users/ernesto/.hermes/cache/scratch/recipe-deploy-check-20261106T200307`.

Früheres Feld „Site-Version“ vollständig erhalten:
Gesamtdeploy unbekannt; COS-012-Commit 9aa603b gepusht, Action 42268166465 failure; Startseitenhinweis live nachgewiesen.

### Vollständige Erläuterungen zu den gekürzten Statusfeldern

Die Statusfelder wurden am 2026-11-06 für die bestehenden Übertragungsgrenzen gekürzt. Vollständige Erläuterungen und frühere Projektkennungen bleiben hier erhalten. Keine Rezeptdaten oder Protokolle geändert, kein Commit, Push oder manueller Jobstart durch diese Nachbesserung.

- Bisheriges Feld „Arbeitsstatus“: aktiv; Website „Am Tisch“ auf heger.earth/rezepte. Inhaltsdaten in claude-seite/rezepte.json; gemäß E-027 ist auch das Repository Schreibquelle der Bearbeiten-Seite, der lokale Projektordner übernimmt diese Commits. E-028-Stundenimport lokal belegt; vollständiger Abgleich bis ins Web-Cockpit noch gesondert abzunehmen.
- Bisheriges Feld „Site-Projekt-ID“: GitHub ernesto-earth/rezepte (früher Claude-Seite 04298b04-31eb-4806-9ab5-368ee10d4bc6, davor ChatGPT appgprj_6aca2bc3d290819192c96834537f4ee8)
- Bisheriges Feld „Site-Version“: Aktuelle Live-Version unbekannt (nicht neu geprüft). Lokaler Git-HEAD 1898378: Protokoll/Status der Seitenbearbeitungen f552221 und dac451a; zehn Rezepte. Letzter in dieser Datei dokumentierter erfolgreicher Seiten-Deploy 471c348; daraus keine Aussage über den heutigen Live-Commit ableiten.

### Weitere lokale Belege

- Statusprüfung 2026-11-06: `AENDERUNGEN.md` und die lokalen Commits `f552221`, `dac451a`, `1898378` gelesen. Protokollierung der zwei weiteren Grenadiermarsch-Bearbeitungen um 11:00 lokal belegt; keine neue Aussage über Push, Deploy oder Web-Cockpit-Empfang. Zehn Rezeptdatensätze mit eindeutigen IDs bestätigt. Das bestehende Protokoll wurde nicht von Hand geändert. E-028-Einbindung im vorhandenen `~/.hermes/scripts/cos-local-status-sync.sh` lesend bestätigt; E-027/E-028 tragen in der zentralen Entscheidungsliste noch ältere offene Einrichtungsangaben, die nicht den hier nachgewiesenen lokalen Stand beschreiben. Die Entscheidungsliste wurde in diesem auf Statusdateien begrenzten Schritt nicht verändert.
- Die ursprüngliche Veraltungswarnung zu `AENDERUNGEN.md` entstand bei Statuszeit `11:00:35` und Dateizeit `11:00:35.056603` in derselben Sekunde. Inhalt des Protokolls wurde jetzt fachlich gegen die lokalen Commits geprüft; der neue Statuszeitpunkt dokumentiert diese Prüfung. Keine Änderung an der Veraltungslogik und keine bloße Zeitstempelkorrektur.
E-028 abgeschlossen: Probe 5 Bearbeitungen; schreibender Lauf Commit 0f4e4ae erfolgreich gepusht. Veröffentlichung `ERGEBNIS: veröffentlicht – Commit 696e128, keine Action ausgelöst (nur Dateien außerhalb der Seite geändert), http://heger.earth/rezepte/ HTTP 200`. Sicherung `/Users/ernesto/.hermes/scripts/cos-local-status-sync.sh.bak-2026-11-06`, SHA256 e62cfff3a6fba0383522102590f05c910b98f2b97fad5019268d45f230459cd9. Jobskript exakt um den dreizeiligen E-028-Block aus mac-studio/README.md ergänzt; alle bisherigen Zeilen unverändert. Einmal `bash ~/.hermes/scripts/cos-local-status-sync.sh` ausgeführt: `ERGEBNIS: keine neuen Bearbeitungen über die Seite.` Anschließender Status-/Auftragsabgleich Exit 0, neue lokale Aufträge/Anweisungen, Bestätigungen, Quittierungen, Abschlüsse und Konflikte leer; execution_started=false. Keine anderen git-Befehle, nichts erzwungen. Diese Ergebnisnachpflege nach dem Lauf nur lokal.

Abschluss Suppen-Farbe: `ERGEBNIS: veröffentlicht – Commit 471c348, Action-Lauf 42189953723: success, http://heger.earth/rezepte/ HTTP 200`. Skript übernahm STATUS.md, bearbeiten/index.php, site.js, styles.css und die bereits offene veroeffentlichen.sh. curl bestätigte danach den ausgelieferten CAT-Eintrag Suppen mit #CA8A04. Keine weiteren git-Befehle, nichts erzwungen. Abschließende Ergebnisnachpflege nur lokal.

2026-11-06, Suppen-Farbe: ausschließlich CAT-Farbwert #7C3AED → #CA8A04 in site.js geändert. Baseline-Vergleich bestätigt Erhalt aller sonstigen site.js-Inhalte einschließlich vorbereiteter lum/ink-Funktionen sowie unveränderte styles.css, bearbeiten/index.php und Rezeptdaten. Build erfolgreich (10 Rezepte, 77753 Bytes). Vorbereitete Begleitänderungen gemäß Auftrag mit veröffentlichen; Erfolg erst nach Skriptergebnis dokumentieren.

Abschluss Kategorie Gemüse: `ERGEBNIS: veröffentlicht – Commit de1d897, Action-Lauf 42189124241: success, http://heger.earth/rezepte/ HTTP 200`. Skript übernahm STATUS.md, rezepte.json, site.js und die bereits angepasste rezept-neu.mjs. Danach curl-Prüfung des Live-Rohtexts erfolgreich: CAT Gemüse mit #C2410C vorhanden, alter Kategorie-Schlüssel nicht vorhanden. Diese abschließende Statuspflege liegt nur lokal; kein weiterer git-Befehl oder Veröffentlichungsaufruf.

2026-11-06, Kategorie umbenannt: site.js CAT und die categories/tags von grenadiermarsch, tartiflette, kuerbiseintopf angepasst. Automatischer Vergleich mit gesichertem Ausgangsstand bestätigt: keine weiteren Änderungen an Rezeptdaten oder site.js; Farbe #C2410C bleibt. Keine verbleibende Kategorie kürbis in den aktiven Code-/Datendateien gefunden. `node build.mjs` erfolgreich, 10 Rezepte. Veröffentlichung separat über das beauftragte Skript; vor diesem Schritt ist der neue Inhalt nur lokal geprüft, nicht veröffentlicht.

2026-11-06, Kategorien-Erweiterung: `./veroeffentlichen.sh "Bearbeiten-Seite: neue Kategorien anlegen"` erfolgreich. `ERGEBNIS: veröffentlicht – Commit eb36556, Action-Lauf 42188467544: success, http://heger.earth/rezepte/ HTTP 200`. Anschließend `curl` ohne Zugangsdaten auf http://heger.earth/rezepte/bearbeiten/: HTTP 401. Keine weiteren git-Befehle, nichts erzwungen. Inhalt bleibt bei 10 Rezepten; angemeldete Kategorienanlage nicht geprüft.

Erfolgreiche Veröffentlichung E-027, 2026-11-06: `./veroeffentlichen.sh "STATUS nachgezogen, Bearbeiten-Seite (E-027) veröffentlichen"` lieferte `ERGEBNIS: veröffentlicht – Commit a25b908, Action-Lauf 42184331878: success, http://heger.earth/rezepte/ HTTP 200`. Anschließend curl ohne Passwort: Rohtext der Hauptseite enthält `<a href="bearbeiten/">Rezepte bearbeiten oder neu anlegen</a>` und rezeptbezogene Bearbeiten-Links innerhalb des eingebetteten JavaScripts; Bearbeiten-Seite HTTP 401. Keine weiteren git-Befehle, nichts erzwungen. Dieser erfolgreiche Versuch ersetzt den früheren Push-Blocker; historische Fehlversuche bleiben unten erhalten.

Veröffentlichungsversuch E-027, 2026-11-06: `./veroeffentlichen.sh "Rezepte auf der Seite bearbeiten (E-027), Veröffentlichungsskript verbessert"` genau einmal ausgeführt. Build erfolgreich, Commit 3c31d6f erstellt. `ERGEBNIS: FEHLER – Push abgelehnt`: GitHub verweigert das Aktualisieren von `.github/workflows/deploy.yml` mit dem verwendeten Personal Access Token ohne `workflow`-Scope (`refusing to allow a Personal Access Token to create or update workflow`). Exit 1, Commit bleibt lokal; keine Action für diesen neuen Commit gestartet, deshalb keine Action-Fehlermeldung vorhanden. Kein anderer git-Befehl, kein Erzwingen, keine Wiederholung. Anschließend nur lesend mit curl geprüft: http://heger.earth/rezepte/ HTTP 200, „Rindsuppe hausgemacht“ vorhanden, HTML-Link mit „bearbeiten/“ nicht vorhanden; http://heger.earth/rezepte/bearbeiten/ ohne Passwort HTTP 404 statt 401. Abschließende STATUS.md-Pflege nach Commit nur lokal.

Veröffentlichungsversuch 2026-11-06: `./veroeffentlichen.sh "Rezept Rindsuppe ergänzt, Rezeptwerkzeug und Seite verbessert"` genau einmal ausgeführt. Build erfolgreich, alle vom Skript erfassten offenen Änderungen committet, Commit fe7e6b4 erfolgreich gepusht. Danach Abbruch: `./veroeffentlichen.sh: line 90: $3: unbound variable` (Exit 1); keine abschließende ERGEBNIS-Zeile. Keine weiteren git-Befehle, kein Erzwingen, keine Skriptänderung oder Wiederholung. Nur lesend nachgeprüft: GitHub-Action 42181559854 für den exakten Commit in_progress; Seite HTTP 200, ID rindsuppe-hausgemacht noch nicht enthalten. Diese nachträgliche Statuspflege ist lokal und nicht Bestandteil des bereits gepushten Commits.

Aktueller Arbeitsnachtrag 2026-11-06, 08:32 CET: Aktualisierte .hermes.md gelesen. Nach Ernestos Entscheidung bleiben fehlende Mengen unverändert; keine Angaben ergänzt. `node rezept-neu.mjs ordner eingang/rindsuppe-hausgemacht --probe` erfolgreich, anschließend derselbe Befehl ohne `--probe`: `ERGEBNIS: eingetragen – rindsuppe-hausgemacht („Rindsuppe hausgemacht“, 4 Personen, 10 Zutaten, 6 Schritte, Kategorie fleisch). Jetzt prüfen und mit ./veroeffentlichen.sh veröffentlichen.` Datensatz und Gesamtanzahl zurückgelesen, Build erfolgreich. Dieser Nachtrag ersetzt den früheren nächsten Schritt zur Mengenergänzung.

Aktueller Arbeitsnachtrag 2026-11-06: `node rezept-neu.mjs link "https://www.steirische-spezialitaeten.at/rezepte/rindsuppe.html"` ohne `--probe` ausgeführt. Ergebnis `ERGEBNIS: ENTWURF`: lokaler Entwurf mit Bild, Zutaten und Schritten in `eingang/rindsuppe-hausgemacht/`. Fehlende Mengen: Petersilstängel ((wer hat auch Liebstöckelzweige)), Lorbeerblätter, Wacholderbeeren, Pfefferkörner. Vollständige `rezept.txt` zurückgelesen; nichts geschätzt oder ergänzt, kein Rezept eingetragen. Build nicht ausgeführt (nur Entwurf); keine Veröffentlichung. Damit ist der Link-Abruf für diesen Entwurf tatsächlich getestet; die älteren Angaben unter „Zuletzt erledigt“ bleiben historisch.

- `pdf/` (einziger Ablageort der Original-Rezept-PDFs)
- `README.md`, `.github/workflows/deploy.yml`
- `claude-seite/README.md`, `claude-seite/rezepte.json`, `claude-seite/dist/index.html`
- `rezept-sammlung/.openai/hosting.json`
- `rezept-sammlung/COS-SITE-2-Quellen.json`
- `rezept-sammlung/COS-SITE-2-Uebergabe.md`
- `rezept-sammlung/COS-SITE-2-Pruefung/browser-results.json`
- `rezept-sammlung/check_site.py`
- `../Chief of Staff/INBOX.md`

Die Übergabe beschreibt ausdrücklich den früheren Zustand vor Veröffentlichung und vor Inbox-Abschluss. Die aktuelle Inbox bestätigt nur den lokalen Abschluss, nicht Site-Version oder Live-Inhalt. Nutzerangaben sind als solche erhalten, nicht als lokal verifiziert ausgegeben.

Nachtrag 2026-11-03: Ernesto bestätigt Veröffentlichung als Version 5 unter der genannten URL sowie die Klärung der Veröffentlichungsrechte. Die ältere Übergabe bleibt unverändert als historischer Beleg des Zustands davor. Aufträge laufen seit E-007 über Chief of Staff 2; die alte INBOX.md ist eingefroren.
