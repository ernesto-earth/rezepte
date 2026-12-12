#!/usr/bin/env node
// inhalt-live.mjs – Teil von veroeffentlichen.sh --inhalt (E-043, COS-038): reine Inhaltsänderung direkt live.
//
//   node inhalt-live.mjs pruefen <dateien…>     prüft, ob nur Inhaltsdateien geändert sind (Exit 0) oder nennt die übrigen
//   node inhalt-live.mjs anwenden <commit> <prod> wendet die Rezeptänderung von <commit> (gegenüber <commit>^) auf den
//                                                Stand <prod> an und legt dafür einen Commit an; gibt dessen SHA aus
//
// Inhalt sind nur claude-seite/rezepte.json und Fotos in claude-seite/img/ (STATUS.md darf mit in den Commit).
// Angewandt wird wie bei der Bearbeiten-Seite auf Rezeptebene: neue Rezepte anhängen, geänderte ersetzen, gelöschte
// entfernen; Fotos übernehmen bzw. löschen. Nicht freigegebener Code oder andere Daten von main kommen so nie nach prod.
// Exit 3: auf prod nicht anwendbar (z. B. Kategorie live noch nicht vorhanden) – dann bleibt die Änderung auf Vorprod.
import { execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

export const INHALT = /^(claude-seite\/rezepte\.json|claude-seite\/img\/[^/]+|STATUS\.md)$/;
const DATA = 'claude-seite/rezepte.json';

const git = (args, opt = {}) => execFileSync('git', args, { encoding: 'utf8', maxBuffer: 64 * 1024 * 1024, ...opt }).trim();
const json = rev => { try { return JSON.parse(git(['show', `${rev}:${DATA}`])); } catch { return []; } };
const kategorien = rev => {
  const b = git(['show', `${rev}:claude-seite/site.js`]).match(/const CAT = \{([\s\S]*?)\};/);
  return new Set(b ? [...b[1].matchAll(/'([^']+)':\s*\[/g)].map(m => m[1]) : []);
};
const ende = (code, msg) => { console.error(msg); process.exit(code); };

const [modus, ...args] = process.argv.slice(2);
if (modus === 'pruefen') {
  const fremd = args.filter(f => f && !INHALT.test(f));
  if (fremd.length) ende(1, fremd.join(', '));
  process.exit(0);
}
if (modus !== 'anwenden' || args.length !== 2) ende(2, 'Aufruf: node inhalt-live.mjs pruefen <dateien…> | anwenden <commit> <prod>');

const [commit, prod] = args;
const vorher = json(`${commit}^`), nachher = json(commit), live = json(prod);
const alt = new Map(vorher.map(r => [r.id, r]));
const neu = new Map(nachher.map(r => [r.id, r]));
const ergebnis = live.slice();
const index = id => ergebnis.findIndex(r => r.id === id);
const kat = kategorien(prod);
let n = 0;
for (const r of nachher) {
  if (alt.has(r.id) && JSON.stringify(alt.get(r.id)) === JSON.stringify(r)) continue;
  const fehlt = (r.categories || []).filter(k => !kat.has(k));
  if (fehlt.length) ende(3, `Kategorie ${fehlt.join(', ')} von „${r.title}“ ist live noch nicht vorhanden`);
  const i = index(r.id);
  if (i >= 0) ergebnis[i] = r; else ergebnis.push(r);
  n++;
}
for (const r of vorher) if (!neu.has(r.id) && index(r.id) >= 0) { ergebnis.splice(index(r.id), 1); n++; }

// Fotos: hinzugekommene/geänderte aus <commit>, gelöschte nur, wenn live kein Rezept sie mehr nutzt.
const bilder = git(['diff', '--name-status', '--no-renames', `${commit}^`, commit, '--', 'claude-seite/img/'])
  .split('\n').filter(Boolean).map(z => z.split('\t'));
const genutzt = new Set(ergebnis.map(r => 'claude-seite/' + r.image));
if (!n && !bilder.length) ende(4, 'keine Rezeptänderung in diesem Commit');

const tmp = mkdtempSync(join(tmpdir(), 'inhalt-live-'));
const env = { ...process.env, GIT_INDEX_FILE: join(tmp, 'index') };
try {
  git(['read-tree', prod], { env });
  const blob = git(['hash-object', '-w', '--stdin'], { input: JSON.stringify(ergebnis, null, 1) + '\n' });
  git(['update-index', '--add', '--cacheinfo', `100644,${blob},${DATA}`], { env });
  for (const [art, pfad] of bilder) {
    if (art === 'D') { if (!genutzt.has(pfad)) git(['update-index', '--force-remove', pfad], { env }); continue; }
    const sha = git(['rev-parse', `${commit}:${pfad}`]);
    git(['update-index', '--add', '--cacheinfo', `100644,${sha},${pfad}`], { env });
  }
  const tree = git(['write-tree'], { env });
  for (const r of ergebnis) git(['cat-file', '-e', `${tree}:claude-seite/${r.image}`]); // jedes Foto vorhanden
  const msg = git(['log', '-1', '--format=%B', commit]);
  console.log(git(['commit-tree', tree, '-p', prod, '-m', msg]));
} catch (e) {
  ende(1, `Live-Commit nicht erstellt: ${String(e.stderr || e.message).split('\n')[0]}`);
} finally { rmSync(tmp, { recursive: true, force: true }); }
