<?php
declare(strict_types=1);
/*
 * Am Tisch – Rezepte auf der Seite bearbeiten oder neu anlegen (E-027).
 * heger.earth/rezepte/bearbeiten/  ·  Zugang: Benutzer „ernesto“ + Passwort (Basic Auth, geprüft in PHP).
 *
 * Gespeichert wird direkt im GitHub-Repo ernesto-earth/rezepte (claude-seite/rezepte.json und img/),
 * in EINEM Commit; der Commit startet die GitHub Action, die die Seite baut und hochlädt (~1–2 Min.).
 * Der Projektordner am Mac holt die Änderung beim nächsten veroeffentlichen.sh / rezept-neu.mjs (git pull).
 *
 * Konfiguration außerhalb des Webordners: <FTP-Wurzel>/rezepte-data/config.php (schreibt das Deployment):
 *   ['password_hash' => …, 'github_token' => …, 'repo' => 'ernesto-earth/rezepte', 'branch' => 'main', 'promote_branch' => 'prod']
 * E-035: Vorprod (<Web>/vorprod/rezepte/bearbeiten/) liest <FTP-Wurzel>/rezepte-data-vorprod/ und hat promote_branch ''.
 * Ernesto 2026-11-18: Auf Prod geht jede Bearbeitung sofort live. Ist main gleich prod, wird prod vorgespult; liegt auf main
 * noch nicht freigegebener Code, kommt die Datenänderung als eigener Commit auf prod und main übernimmt ihn per Merge.
 * Für lokale Tests: REZEPTE_DATA_DIR und GITHUB_API.
 * COS-036: „Neues Rezept“ kann aus einem Link vorbefüllt werden (?neu=1&link=…): schema.org-Rezeptdaten bzw. Seitentext
 * wie rezept-neu.mjs; das Foto wird im Browser auf 800 px verkleinert. Gespeichert wird erst nach Prüfung im Formular.
 * COS-037: Rezepte lassen sich löschen (POST loeschen=1 + bestaetigt=1); Eintrag und Foto in einem Commit, Weg wie Speichern.
 */

ini_set('display_errors', '0');
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob: http: https:; style-src 'unsafe-inline'; script-src 'unsafe-inline'; form-action 'self'");

const DATA_PATH = 'claude-seite/rezepte.json';
const SITE_JS = 'claude-seite/site.js';
const IMG_DIR = 'claude-seite/img/';
const MAX_IMAGE = 1500000; // Bytes nach dem Verkleinern im Browser
const MAX_LINK_HTML = 4000000;   // Bytes einer Rezeptseite
const MAX_LINK_IMAGE = 8000000;  // Bytes des Rezeptbilds vor dem Verkleinern

function data_dir(): string {
  $env = getenv('REZEPTE_DATA_DIR');
  if (is_string($env) && $env !== '') return rtrim($env, '/');
  // E-035: Vorprod liegt unter <Web>/vorprod/rezepte/bearbeiten/ und hat eigene Zugangsdaten.
  if (basename(dirname(__DIR__, 2)) === 'vorprod') return dirname(__DIR__, 4) . '/rezepte-data-vorprod';
  return dirname(__DIR__, 3) . '/rezepte-data';
}
function config(): array {
  static $c = null;
  if ($c !== null) return $c;
  $f = data_dir() . '/config.php';
  $c = is_file($f) ? (require $f) : [];
  return is_array($c) ? $c : [];
}
function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// ---------------------------------------------------------------- Zugang
function auth_header(): string {
  foreach (['HTTP_AUTHORIZATION', 'REDIRECT_HTTP_AUTHORIZATION'] as $k) if (!empty($_SERVER[$k])) return (string)$_SERVER[$k];
  if (isset($_SERVER['PHP_AUTH_USER'])) return 'Basic ' . base64_encode($_SERVER['PHP_AUTH_USER'] . ':' . ($_SERVER['PHP_AUTH_PW'] ?? ''));
  return '';
}
function require_login(): void {
  $hash = config()['password_hash'] ?? '';
  $ok = false;
  $hdr = auth_header();
  if ($hash && stripos($hdr, 'Basic ') === 0) {
    $d = base64_decode(substr($hdr, 6), true);
    if (is_string($d) && strpos($d, ':') !== false) {
      [$u, $p] = explode(':', $d, 2);
      $ok = $u === 'ernesto' && password_verify($p, $hash);
    }
  }
  if ($ok) return;
  if (!$hash) { http_response_code(503); echo 'Bearbeiten ist noch nicht eingerichtet.'; exit; }
  usleep(400000);
  header('WWW-Authenticate: Basic realm="Am Tisch – Rezepte bearbeiten", charset="UTF-8"');
  http_response_code(401);
  echo 'Anmeldung erforderlich.';
  exit;
}
function csrf_token(): string { return hash_hmac('sha256', 'rezepte-bearbeiten', (string)(config()['password_hash'] ?? '')); }
function check_post(): void {
  $host = $_SERVER['HTTP_HOST'] ?? '';
  foreach (['HTTP_ORIGIN', 'HTTP_REFERER'] as $k) {
    if (!empty($_SERVER[$k]) && parse_url((string)$_SERVER[$k], PHP_URL_HOST) !== parse_url('http://' . $host, PHP_URL_HOST)) fail(403, 'Anfrage von fremder Seite abgelehnt.');
  }
  if (!hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''))) fail(403, 'Formular abgelaufen – bitte Seite neu laden.');
}

// ---------------------------------------------------------------- GitHub
function gh(string $method, string $path, ?array $body = null, bool $raw = false) {
  $c = config();
  $api = getenv('GITHUB_API') ?: 'https://api.github.com';
  $url = $api . '/repos/' . ($c['repo'] ?? 'ernesto-earth/rezepte') . $path;
  $headers = [
    'Authorization: Bearer ' . ($c['github_token'] ?? ''),
    'Accept: ' . ($raw ? 'application/vnd.github.raw' : 'application/vnd.github+json'),
    'User-Agent: AmTisch-Rezepte-Editor', 'X-GitHub-Api-Version: 2022-11-28', 'Content-Type: application/json',
  ];
  $payload = $body === null ? null : json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => $headers, CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT => 30, CURLOPT_POSTFIELDS => $payload]);
    $res = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE); curl_close($ch);
  } else {
    $ctx = stream_context_create(['http' => ['method' => $method, 'header' => implode("\r\n", $headers), 'content' => $payload ?? '', 'ignore_errors' => true, 'timeout' => 30]]);
    $res = @file_get_contents($url, false, $ctx);
    $code = 0; foreach ($http_response_header ?? [] as $l) if (preg_match('#^HTTP/\S+ (\d+)#', $l, $m)) $code = (int)$m[1];
  }
  if ($res === false || $code < 200 || $code >= 300) {
    $msg = is_string($res) ? (json_decode($res, true)['message'] ?? '') : '';
    throw new RuntimeException("GitHub antwortet mit HTTP $code" . ($msg ? " ($msg)" : '') . " bei $method $path");
  }
  return $raw ? $res : json_decode($res, true);
}
function branch(): string { return config()['branch'] ?? 'main'; }
// Ernesto 2026-11-18: Auf Prod geht eine Bearbeitung (reine Rezeptdaten) immer sofort live, auch wenn main noch nicht
// freigegebenen Code enthält. Vorprod ist nur für Änderungen am Code der Seite.
function promote_branch(): string { return (string)(config()['promote_branch'] ?? ''); }
function load_recipes(?string $ref = null): array {
  $d = json_decode((string)gh('GET', '/contents/' . DATA_PATH . '?ref=' . rawurlencode($ref ?? branch()), null, true), true);
  if (!is_array($d)) throw new RuntimeException('rezepte.json ist nicht lesbar.');
  return $d;
}
function categories(?string $ref = null): array {
  $js = (string)gh('GET', '/contents/' . SITE_JS . '?ref=' . rawurlencode($ref ?? branch()), null, true);
  if (!preg_match('/const CAT = \{([\s\S]*?)\};/', $js, $m)) return [];
  preg_match_all("/'([^']+)':\s*\['([^']+)'/", $m[1], $mm, PREG_SET_ORDER);
  $out = []; foreach ($mm as $x) $out[$x[1]] = $x[2];
  return $out;
}
// Wendet eine Bearbeitung auf den Stand $sha an; liefert die geänderten Dateien als Git-Tree-Einträge.
// $quelle: Stand, aus dem ein unverändertes Foto mitgenommen wird, wenn es in $sha noch fehlt.
// null: auf diesem Stand nicht anwendbar (eine gewählte Kategorie gibt es dort nicht).
function aenderung(string $sha, array $r, ?string $blob, ?array $kat, string $quelle): ?array {
  $all = load_recipes($sha);
  $cats = categories($sha);
  foreach ($r['categories'] as $k) if (!isset($cats[$k]) && $k !== ($kat[0] ?? null)) return null;
  $idx = null;
  foreach ($all as $k => $x) if (($x['id'] ?? '') === $r['id']) $idx = $k;
  $alt_bild = $idx === null ? null : ($all[$idx]['image'] ?? null);
  $tree = [];
  if ($blob) {
    $tree[] = ['path' => 'claude-seite/' . $r['image'], 'mode' => '100644', 'type' => 'blob', 'sha' => $blob];
    $genutzt = array_filter($all, fn($x) => ($x['image'] ?? '') === $alt_bild && ($x['id'] ?? '') !== $r['id']);
    if ($alt_bild && $alt_bild !== $r['image'] && !$genutzt) $tree[] = ['path' => 'claude-seite/' . $alt_bild, 'mode' => '100644', 'type' => 'blob', 'sha' => null];
  } elseif ($alt_bild !== $r['image'] && $sha !== $quelle) {
    $f = gh('GET', '/contents/claude-seite/' . $r['image'] . '?ref=' . rawurlencode($quelle));
    $tree[] = ['path' => 'claude-seite/' . $r['image'], 'mode' => '100644', 'type' => 'blob', 'sha' => $f['sha']];
  }
  if ($idx === null) $all[] = $r; else $all[$idx] = $r;
  $tree[] = ['path' => DATA_PATH, 'mode' => '100644', 'type' => 'blob', 'content' => json_like_repo($all)];
  if ($kat && !isset($cats[$kat[0]])) {
    $js = (string)gh('GET', '/contents/' . SITE_JS . '?ref=' . rawurlencode($sha), null, true);
    $tree[] = ['path' => SITE_JS, 'mode' => '100644', 'type' => 'blob', 'content' => add_category($js, $kat[0], $kat[1], $kat[2])];
  }
  return $tree;
}
function neuer_commit(string $sha, array $tree, string $msg, array $parents): string {
  $base = gh('GET', '/git/commits/' . $sha)['tree']['sha'];
  $t = gh('POST', '/git/trees', ['base_tree' => $base, 'tree' => $tree])['sha'];
  return gh('POST', '/git/commits', ['message' => $msg, 'tree' => $t, 'parents' => $parents])['sha'];
}
// COS-037: Löscht ein Rezept auf dem Stand $sha (Eintrag und Foto, wenn kein anderes Rezept es nutzt).
// null: das Rezept gibt es auf diesem Stand nicht (z. B. live noch nicht veröffentlicht).
function loeschung(string $sha, string $id): ?array {
  $all = load_recipes($sha);
  $idx = null;
  foreach ($all as $k => $x) if (($x['id'] ?? '') === $id) $idx = $k;
  if ($idx === null) return null;
  $bild = $all[$idx]['image'] ?? '';
  array_splice($all, $idx, 1);
  $tree = [['path' => DATA_PATH, 'mode' => '100644', 'type' => 'blob', 'content' => json_like_repo($all)]];
  if ($bild !== '' && !array_filter($all, fn($x) => ($x['image'] ?? '') === $bild))
    $tree[] = ['path' => 'claude-seite/' . $bild, 'mode' => '100644', 'type' => 'blob', 'sha' => null];
  return $tree;
}
// Schreibt eine Datenänderung ($baum: Stand → Tree-Einträge oder null) nach main und, auf Prod, sofort live
// (Ernesto 2026-11-18): Ist main = prod, wird prod vorgespult; liegt auf main noch nicht freigegebener Code,
// kommt die Änderung als eigener Commit auf prod und main übernimmt ihn per Merge.
// Liefert [Commit, live, nicht_live: Tree auf prod war null].
function schreiben(string $head, ?string $prod, callable $baum, string $msg, string $merge_msg): array {
  if ($prod === $head || $prod === null) {
    $commit = neuer_commit($head, $baum($head), $msg, [$head]);
    gh('PATCH', '/git/refs/heads/' . branch(), ['sha' => $commit, 'force' => false]);
    $live = false;
    if ($prod !== null) {
      try { gh('PATCH', '/git/refs/heads/' . promote_branch(), ['sha' => $commit, 'force' => false]); $live = true; }
      catch (Throwable $e) { $live = false; }
    }
    return [$commit, $live, false];
  }
  $prod_tree = $baum($prod);
  $main_tree = $baum($head);
  if ($prod_tree === null) {
    $commit = neuer_commit($head, $main_tree, $msg, [$head]);
    gh('PATCH', '/git/refs/heads/' . branch(), ['sha' => $commit, 'force' => false]);
    return [$commit, false, true];
  }
  $live_commit = neuer_commit($prod, $prod_tree, $msg, [$prod]);
  $commit = neuer_commit($head, $main_tree, $merge_msg, [$head, $live_commit]);
  gh('PATCH', '/git/refs/heads/' . branch(), ['sha' => $commit, 'force' => false]);
  try { gh('PATCH', '/git/refs/heads/' . promote_branch(), ['sha' => $live_commit, 'force' => false]); return [$live_commit, true, false]; }
  catch (Throwable $e) { return [$commit, false, false]; }
}
function json_like_repo(array $data): string { // wie JSON.stringify(…, null, 1) im Projekt
  $j = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  return preg_replace_callback('/^((?: {4})+)/m', fn($m) => str_repeat(' ', intdiv(strlen($m[1]), 4)), $j) . "\n";
}

// ---------------------------------------------------------------- Formular ↔ Rezept
function ingredients_to_text(array $ing): string {
  return implode("\n", array_map(fn($i) => isset($i['h']) ? $i['h'] . ':' : (string)($i['t'] ?? ''), $ing));
}
function text_to_ingredients(string $t): array {
  $out = [];
  foreach (preg_split('/\R/u', $t) as $z) {
    $z = trim(preg_replace('/^[-•*–]\s*/u', '', trim($z)));
    if ($z === '') continue;
    if (preg_match('/:$/u', $z) && !preg_match('/\d/u', $z)) $out[] = ['h' => mb_strtoupper(rtrim($z, ':'))];
    else $out[] = ['t' => $z];
  }
  return $out;
}
function text_to_steps(string $t): array {
  $out = [];
  foreach (preg_split('/\R/u', $t) as $z) { $z = trim(preg_replace('/^\d+[.)]\s*/u', '', trim($z))); if ($z !== '') $out[] = $z; }
  return $out;
}
function slug(string $s): string {
  $s = mb_strtolower($s); $s = strtr($s, ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'ß' => 'ss']);
  $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
  return substr(trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-'), 0, 60);
}
const PALETTE = ['#0F766E', '#B45309', '#BE185D', '#1E40AF', '#4D7C0F', '#7C3AED', '#A16207', '#0E7490', '#9D174D', '#374151'];
function free_color(array $cats): string { return PALETTE[count($cats) % count(PALETTE)]; }
function luminance(string $hex): float {
  $c = array_map(fn($x) => hexdec($x) / 255, str_split(substr($hex, 1), 2));
  $c = array_map(fn($v) => $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4, $c);
  return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}
function add_category(string $js, string $key, string $label, string $color): string {
  $neu = preg_replace('/(const CAT = \{[\s\S]*?)(\n\s*\};)/', '$1' . "\n    '" . $key . "': ['" . $label . "', '" . $color . "'],$2", $js, 1, $n);
  if ($n !== 1) throw new RuntimeException('Kategorienliste in site.js nicht gefunden.');
  return $neu;
}
function short_time(string $t): string { return trim(str_replace(['Stunden', 'Stunde', 'Minuten'], ['Std.', 'Std.', 'Min.'], $t)); }

// ---------------------------------------------------------------- Link übernehmen (COS-036)
// Holt eine öffentliche Seite. Nur http/https, nur öffentliche Adressen (keine internen Netze), Weiterleitungen einzeln geprüft.
function hole_url(string $url, int $max, string $accept): array {
  for ($hop = 0; $hop < 5; $hop++) {
    $p = parse_url($url);
    $scheme = strtolower((string)($p['scheme'] ?? ''));
    $host = (string)($p['host'] ?? '');
    if (!in_array($scheme, ['http', 'https'], true) || $host === '' || isset($p['user'])) throw new RuntimeException('kein gültiger Link');
    $port = (int)($p['port'] ?? ($scheme === 'https' ? 443 : 80));
    if (!in_array($port, [80, 443], true)) throw new RuntimeException('nur Links auf Port 80/443');
    $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (gethostbynamel($host) ?: []);
    if (!$ips) throw new RuntimeException("Adresse $host nicht gefunden");
    foreach ($ips as $ip) if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) throw new RuntimeException('interne Adressen sind nicht erlaubt');
    $headers = ['User-Agent: Mozilla/5.0 (Macintosh) AmTisch-Rezepte/1.0', 'Accept-Language: de-AT,de;q=0.9', 'Accept: ' . $accept];
    $body = ''; $code = 0; $loc = ''; $type = '';
    if (function_exists('curl_init')) {
      $ch = curl_init($url);
      curl_setopt_array($ch, [CURLOPT_HTTPHEADER => $headers, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 20, CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_RESOLVE => ["$host:$port:{$ips[0]}"], CURLOPT_ENCODING => '',
        CURLOPT_HEADERFUNCTION => function ($c, $l) use (&$loc, &$type) {
          if (preg_match('/^location:\s*(.+)$/i', trim($l), $m)) $loc = $m[1];
          if (preg_match('/^content-type:\s*(.+)$/i', trim($l), $m)) $type = strtolower($m[1]);
          return strlen($l); },
        CURLOPT_WRITEFUNCTION => function ($c, $d) use (&$body, $max) { $body .= $d; return strlen($body) > $max ? 0 : strlen($d); }]);
      curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE); curl_close($ch);
    } else {
      $ctx = stream_context_create(['http' => ['header' => implode("\r\n", $headers), 'follow_location' => 0, 'ignore_errors' => true, 'timeout' => 20]]);
      $body = (string)@file_get_contents($url, false, $ctx, 0, $max + 1);
      foreach ($http_response_header ?? [] as $l) {
        if (preg_match('#^HTTP/\S+ (\d+)#', $l, $m)) $code = (int)$m[1];
        if (preg_match('/^location:\s*(.+)$/i', $l, $m)) $loc = trim($m[1]);
        if (preg_match('/^content-type:\s*(.+)$/i', $l, $m)) $type = strtolower(trim($m[1]));
      }
    }
    if ($code >= 300 && $code < 400 && $loc !== '') { $url = absolute_url($loc, $url); continue; }
    if (strlen($body) > $max) throw new RuntimeException('Seite bzw. Bild ist zu groß');
    if ($code < 200 || $code >= 300) throw new RuntimeException($code ? "die Seite antwortet mit HTTP $code" : 'die Seite ist nicht erreichbar');
    return ['body' => $body, 'url' => $url, 'type' => $type];
  }
  throw new RuntimeException('zu viele Weiterleitungen');
}
function absolute_url(string $rel, string $base): string {
  if (preg_match('#^https?://#i', $rel)) return $rel;
  $b = parse_url($base);
  $root = $b['scheme'] . '://' . $b['host'] . (isset($b['port']) ? ':' . $b['port'] : '');
  if (str_starts_with($rel, '//')) return $b['scheme'] . ':' . $rel;
  if (str_starts_with($rel, '/')) return $root . $rel;
  return $root . preg_replace('#/[^/]*$#', '/', $b['path'] ?? '/') . $rel;
}
function decode_text($s): string {
  $s = (string)$s;
  $s = preg_replace('/<(br|p|li|div|h\d)\b[^>]*>/i', ' ', $s);
  $s = strip_tags($s);
  $s = html_entity_decode(html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
  $s = str_replace("\u{00AD}", '', $s);
  $s = preg_replace(['/\(\(+/u', '/\)\)+/u', '/([a-zäöüß])([.!?])([A-ZÄÖÜ])/u', '/\s+/u', '/\s+([.,;:!?])/u'], ['(', ')', '$1$2 $3', ' ', '$1'], $s);
  return trim($s);
}
function dauer_iso(?string $iso): ?string { // PT1H20M → „1 Stunde 20 Minuten“
  if (!$iso || !preg_match('/^P(?:(\d+)D)?T?(?:(\d+)H)?(?:(\d+)M)?/i', $iso, $m)) return null;
  $ges = (((int)($m[1] ?? 0)) * 24 + (int)($m[2] ?? 0)) * 60 + (int)($m[3] ?? 0);
  if (!$ges) return null;
  $h = intdiv($ges, 60); $min = $ges % 60;
  return trim(($h ? $h . ' ' . ($h === 1 ? 'Stunde' : 'Stunden') : '') . ($min ? ' ' . $min . ' Minuten' : ''));
}
function personen_text($t): string { // "4", "4 servings", "für 4 Personen", "12 Stück"
  $s = is_array($t) ? implode(' ', array_map('strval', array_filter($t, 'is_scalar'))) : (string)$t;
  if (!preg_match('/(\d+(?:\s*[–-]\s*\d+)?)/u', $s, $m)) return '';
  $z = preg_replace('/\s*[–-]\s*/u', '–', $m[1]);
  if (preg_match('/stück|stk/iu', $s)) return "$z Stück";
  if (preg_match('/portion/iu', $s)) return "$z Portionen";
  return $z . ($z === '1' ? ' Person' : ' Personen');
}
function liste($x): array { return is_array($x) && array_is_list($x) ? $x : ($x === null || $x === '' ? [] : [$x]); }
function meta_tag(string $html, string $name): string {
  $n = preg_quote($name, '/');
  if (preg_match("/<meta[^>]+(?:property|name)=[\"']{$n}[\"'][^>]*content=[\"']([^\"']*)[\"']/i", $html, $m)
    || preg_match("/<meta[^>]+content=[\"']([^\"']*)[\"'][^>]*(?:property|name)=[\"']{$n}[\"']/i", $html, $m)) return decode_text($m[1]);
  return '';
}
// Rezeptdaten als Microdata (itemscope itemtype=".../Recipe", z. B. ichkoche.at), wie rezept-neu.mjs.
function md_attr(string $a, string $n): ?string {
  return preg_match('/\b' . $n . '\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i', $a, $m) ? (($m[1] ?? '') !== '' ? $m[1] : ($m[2] ?? '')) : null;
}
function aus_microdata(string $html): ?array {
  if (!preg_match('/<[a-z][^>]*\bitemtype=["\'][^"\']*schema\.org\/Recipe["\'][^>]*>/i', $html, $m0, PREG_OFFSET_CAPTURE)) return null;
  $leer = ['meta', 'img', 'link', 'br', 'hr', 'input', 'source', 'area', 'base', 'col', 'wbr'];
  $teil = preg_replace(['/<!--[\s\S]*?-->/', '/<(script|style)\b[\s\S]*?<\/\1>/i'], '', substr($html, $m0[0][1]));
  $props = []; $stapel = [];
  $setzen = function (string $p, ?string $v) use (&$props) { $v = decode_text($v); if ($v !== '') $props[$p][] = $v; };
  preg_match_all('/<(\/?)([a-z][a-z0-9-]*)\b([^>]*)>/i', $teil, $mm, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
  foreach ($mm as $m) {
    $zu = $m[1][0] !== ''; $tag = strtolower($m[2][0]); $a = $m[3][0]; $pos = $m[0][1];
    if ($zu) {
      $i = -1; foreach ($stapel as $k => $e) if ($e['tag'] === $tag) $i = $k;
      if ($i < 0) continue;
      foreach (array_splice($stapel, $i) as $e) if ($e['prop'] && $e['tiefe'] === 1) $setzen($e['prop'], substr($teil, $e['ab'], $pos - $e['ab']));
      if (!$stapel) break;
      continue;
    }
    $tiefe = count(array_filter($stapel, fn($e) => $e['scope']));
    $prop = md_attr($a, 'itemprop'); $scope = (bool)preg_match('/\bitemscope\b/i', $a);
    $inhalt = md_attr($a, 'content'); $dt = $tag === 'time' ? md_attr($a, 'datetime') : null;
    if ($prop && $stapel && $tiefe === 1) {
      foreach (preg_split('/\s+/', trim($prop)) as $p) {
        if ($tag === 'meta') $setzen($p, $inhalt);
        elseif ($tag === 'img' || $tag === 'source') $setzen($p, md_attr($a, 'src') ?: md_attr($a, 'data-src'));
        elseif ($tag === 'link' || $tag === 'a') { if (md_attr($a, 'href') && preg_match('/^(image|url)$/', $p)) $setzen($p, md_attr($a, 'href')); }
        elseif ($dt) $setzen($p, $dt);
        elseif ($inhalt !== null) $setzen($p, $inhalt);
      }
    }
    if (in_array($tag, $leer, true) || str_ends_with(rtrim($a), '/')) continue;
    $schon = $prop && $tiefe === 1 && ($tag === 'meta' || $inhalt !== null || $dt);
    $stapel[] = ['tag' => $tag, 'scope' => $scope || !$stapel, 'prop' => $stapel && !$schon && $prop ? preg_split('/\s+/', trim($prop))[0] : null, 'tiefe' => $tiefe, 'ab' => $pos + strlen($m[0][0])];
  }
  $zut = $props['recipeIngredient'] ?? $props['ingredients'] ?? [];
  if (!$zut) return null;
  $eins = fn($p) => $props[$p][0] ?? '';
  return ['name' => $eins('name'), 'description' => $eins('description'), 'image' => $eins('image'), 'recipeYield' => $eins('recipeYield'),
    'totalTime' => $eins('totalTime'), 'cookTime' => $eins('cookTime'), 'recipeIngredient' => $zut, 'recipeInstructions' => $props['recipeInstructions'] ?? []];
}
// Rückfall ohne Rezeptdaten: Abschnitt „Zutaten“ bis „Zubereitung“ und die Schritte danach (wie rezept-neu.mjs).
function aus_seitentext(string $html): ?array {
  $t = preg_replace(['/<!--[\s\S]*?-->/', '/<(script|style|noscript|svg|nav|footer|form)\b[\s\S]*?<\/\1>/i'], ' ', $html);
  $t = preg_replace(['/<li\b[^>]*>/i', '/<h[1-6]\b[^>]*>/i', '/<\/?(p|div|br|tr|dt|dd|ul|ol|section|article|h[1-6]|li|table|header|aside)\b[^>]*>/i', '/<[^>]+>/'], ["\n• ", "\n# ", "\n", ' '], $t);
  $z = [];
  foreach (explode("\n", $t) as $l) {
    $kopf = str_starts_with(ltrim($l), '#'); $li = str_starts_with(ltrim($l), '•');
    $x = decode_text(preg_replace('/^\s*[#•]\s*/u', '', $l));
    if ($x !== '') $z[] = ['t' => $x, 'kopf' => $kopf, 'li' => $li];
  }
  $iz = $ib = -1;
  foreach ($z as $i => $x) if ($iz < 0 && preg_match('/^zutaten\b/iu', $x['t']) && mb_strlen($x['t']) < 60) $iz = $i;
  if ($iz < 0) return null;
  foreach ($z as $i => $x) if ($ib < 0 && $i > $iz && preg_match("/^(zubereitung|anleitung|so geht'?s|so wird'?s gemacht|arbeitsschritte)\b/iu", $x['t']) && mb_strlen($x['t']) < 60) $ib = $i;
  if ($ib < 0) return null;
  $block = array_values(array_filter(array_slice($z, $iz + 1, $ib - $iz - 1), fn($x) => mb_strlen($x['t']) < 140));
  $mitLi = (bool)array_filter($block, fn($x) => $x['li']);
  $zutaten = array_map(fn($x) => $x['t'], $mitLi ? array_filter($block, fn($x) => $x['li'] || preg_match('/:$/u', $x['t'])) : $block);
  $schritte = [];
  foreach (array_slice($z, $ib + 1) as $x) {
    if (($x['kopf'] && $schritte) || preg_match('/^(tipp|tipps|guten appetit|das könnte|weitere rezepte|ähnliche rezepte|teilen|kommentar|bewertung|newsletter|produkte)/iu', $x['t']) || count($schritte) >= 30) break;
    if ($x['kopf'] || mb_strlen($x['t']) < 15) continue;
    $schritte[] = preg_replace('/^\d+[.)]\s*/u', '', $x['t']);
  }
  if (!$zutaten || !$schritte) return null;
  $alles = implode("\n", array_map(fn($x) => $x['t'], $z));
  $ertrag = preg_match('/\d.*?(portion|person|stück)\w*/iu', $z[$iz]['t'], $m) || preg_match('/\d+(?:\s*[–-]\s*\d+)?\s*(portionen|personen|stück)/iu', $alles, $m) ? $m[0] : '';
  $zeit = null;
  if (preg_match('/(zubereitungszeit|gesamtzeit|kochzeit|dauer)\D{0,25}(\d+(?:[,.]\d+|½)?)\s*(std|stunden?|h\b|min)/iu', $alles, $m))
    $zeit = preg_match('/^min/i', $m[3]) ? "{$m[2]} Minuten" : $m[2] . ($m[2] === '1' ? ' Stunde' : ' Stunden');
  return ['_seitentext' => true, '_zeit' => $zeit, 'recipeYield' => $ertrag, 'recipeIngredient' => array_values($zutaten), 'recipeInstructions' => $schritte];
}
// Liefert [Rezept für das Formular, Bild als data-URL oder '', Hinweis, Hinweis ist Fehler]
function aus_link(string $link): array {
  $seite = hole_url($link, MAX_LINK_HTML, 'text/html,application/xhtml+xml');
  $html = $seite['body']; $url = $seite['url'];
  $knoten = [];
  if (preg_match_all('/<script[^>]*type=["\']application\/ld\+json["\'][^>]*>([\s\S]*?)<\/script>/i', $html, $mm)) {
    foreach ($mm[1] as $j) {
      $walk = function ($x) use (&$walk, &$knoten) {
        if (!is_array($x)) return;
        if (array_is_list($x)) { foreach ($x as $y) $walk($y); return; }
        $knoten[] = $x; if (isset($x['@graph'])) $walk($x['@graph']);
      };
      $walk(json_decode(trim($j), true));
    }
  }
  $r = null;
  foreach ($knoten as $k) if (in_array('Recipe', liste($k['@type'] ?? null), true)) { $r = $k; break; }
  $r = $r ?? aus_microdata($html) ?? aus_seitentext($html);
  $host = preg_replace('/^www\./', '', (string)parse_url($url, PHP_URL_HOST));
  $seitentitel = meta_tag($html, 'og:title') ?: (preg_match('/<title[^>]*>([\s\S]*?)<\/title>/i', $html, $m) ? decode_text($m[1]) : '');
  $titel = decode_text(($r['name'] ?? '') ?: preg_split('/\s[|–-]\s/u', $seitentitel)[0]);
  $desc = decode_text(($r['description'] ?? '') ?: meta_tag($html, 'og:description'));
  $schritte = [];
  $schritt = function ($s) use (&$schritt, &$schritte) {
    if (is_string($s)) $schritte[] = decode_text($s);
    elseif (is_array($s) && isset($s['itemListElement'])) foreach (liste($s['itemListElement']) as $x) $schritt($x);
    elseif (is_array($s) && isset($s['text'])) $schritte[] = decode_text($s['text']);
  };
  foreach (liste($r['recipeInstructions'] ?? null) as $s) $schritt($s);
  // Beschreibung, die nur der Anfang der Zubereitung ist (ichkoche.at u. a.), taugt nicht als Untertitel.
  $d0 = mb_strtolower(rtrim($desc, '.…'));
  if ($d0 !== '' && str_starts_with(mb_strtolower($schritte[0] ?? ''), $d0)) $desc = '';
  $autor = implode(', ', array_filter(array_map(fn($a) => decode_text(is_array($a) ? ($a['name'] ?? '') : $a), liste($r['author'] ?? null))));
  $verlag = '';
  foreach (liste($r['publisher'] ?? null) as $p) if (is_array($p) && !empty($p['name'])) { $verlag = decode_text($p['name']); break; }
  $zeit = dauer_iso($r['totalTime'] ?? null) ?? dauer_iso($r['cookTime'] ?? null) ?? ($r['_zeit'] ?? null);
  $rezept = [
    'title' => $titel, 'subtitle' => mb_strlen($desc) <= 90 ? $desc : '',
    'portions' => personen_text($r['recipeYield'] ?? ''), 'time' => $zeit ?? '',
    'author' => $autor, 'source' => $verlag ?: (meta_tag($html, 'og:site_name') ?: $host), 'url' => $url,
    'ingredients' => array_values(array_filter(array_map(fn($t) => ['t' => decode_text($t)], liste($r['recipeIngredient'] ?? $r['ingredients'] ?? null)), fn($i) => $i['t'] !== '')),
    'steps' => array_values(array_filter($schritte)), 'tip' => '', 'categories' => [],
  ];
  $bild_url = '';
  foreach (liste($r['image'] ?? null) as $b) {
    if (is_array($b) && isset($b['@id']) && !isset($b['url']) && !isset($b['contentUrl']))
      foreach ($knoten as $k) if (($k['@id'] ?? null) === $b['@id']) { $b = $k; break; }
    $bild_url = is_array($b) ? (string)($b['url'] ?? $b['contentUrl'] ?? '') : (string)$b; if ($bild_url) break;
  }
  $bild_url = $bild_url ?: meta_tag($html, 'og:image');
  $bild = '';
  if ($bild_url) {
    try {
      $b = hole_url(absolute_url($bild_url, $url), MAX_LINK_IMAGE, 'image/avif,image/webp,image/*');
      $mime = class_exists('finfo') ? (new finfo(FILEINFO_MIME_TYPE))->buffer($b['body']) : trim(explode(';', $b['type'])[0]);
      if (str_starts_with((string)$mime, 'image/') && $mime !== 'image/svg+xml') $bild = 'data:' . $mime . ';base64,' . base64_encode($b['body']);
    } catch (Throwable $e) { /* ohne Bild weiter */ }
  }
  $fehlt = [];
  if (!$rezept['portions']) $fehlt[] = 'Personen';
  if (!$rezept['ingredients']) $fehlt[] = 'Zutaten';
  if (!$rezept['steps']) $fehlt[] = 'Schritte';
  if (!$bild) $fehlt[] = 'Foto';
  if (!$r) $hinweis = 'Auf der Seite stehen keine Rezeptdaten. Übernommen wurden nur Titel' . ($bild ? ' und Foto' : '') . ' – Zutaten und Schritte bitte selbst eintragen oder im Cockpit einen Auftrag anlegen („Neues Rezept aus Link …“); der legt einen Entwurf zum Abschreiben an.';
  else $hinweis = 'Aus ' . $host . ' übernommen' . (!empty($r['_seitentext']) ? ' (aus dem Seitentext gelesen, nicht aus Rezeptdaten – bitte besonders genau prüfen)' : '')
    . '. Bitte alles prüfen' . ($fehlt ? ', ergänzen (' . implode(', ', $fehlt) . ' fehlt in der Quelle – nur eintragen, was das Original nennt)' : '') . ' und eine Kategorie wählen.';
  return [$rezept, $bild, $hinweis, !$r];
}

function fail(int $code, string $msg): void { http_response_code($code); page('Fehler', '<p class="err">' . h($msg) . '</p><p><a href="./">Zurück</a></p>'); exit; }

function page(string $title, string $body): void {
  echo '<!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
    . '<meta name="robots" content="noindex"><title>' . h($title) . ' – Am Tisch</title><style>' . CSS . '</style></head><body>'
    . '<header class="top"><a class="brand" href="../">AM TISCH <span>REZEPTE</span></a><span>Bearbeiten</span></header><main>'
    . $body . '</main></body></html>';
}
const CSS = <<<'CSS'
:root{--ground:#F6F4F0;--card:#fff;--ink:#1E1A17;--muted:#5E554D;--line:#EEE9E2;--edge:#DDD6CD;--accent:#C2410C;--nav:#F08A5D}
*{box-sizing:border-box}body{margin:0;background:var(--ground);color:var(--ink);font:16px/1.5 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif}
.top{background:var(--ink);color:#ddd;display:flex;justify-content:space-between;align-items:center;padding:14px 20px}
.brand{font:700 22px "Barlow Condensed","Arial Narrow",sans-serif;letter-spacing:.04em;color:#fff;text-decoration:none}.brand span{color:var(--nav)}
main{max-width:860px;margin:0 auto;padding:20px}h1{font:700 34px/1.05 "Barlow Condensed","Arial Narrow",sans-serif;margin:8px 0 16px}
a{color:var(--ink)}a:hover{color:var(--accent)}
.list{list-style:none;padding:0;margin:0;display:grid;gap:8px}.list a{display:flex;gap:12px;align-items:center;background:var(--card);border:1px solid var(--line);border-radius:12px;padding:8px;text-decoration:none}
.list img{width:64px;height:48px;object-fit:cover;border-radius:8px}.list small{color:var(--muted);display:block}
form{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:18px;display:grid;gap:14px}
label{display:grid;gap:4px;font-weight:600;font-size:14px}label small{font-weight:400;color:var(--muted)}
input[type=text],textarea{font:inherit;padding:10px 12px;border:1px solid var(--edge);border-radius:10px;width:100%;background:#fff}
textarea{min-height:180px;resize:vertical}.row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.cats{display:flex;flex-wrap:wrap;gap:10px;font-weight:400}.cats label{display:flex;gap:6px;align-items:center;font-weight:400}
.newcat{display:grid;grid-template-columns:1fr 90px;gap:14px;margin-top:10px}.newcat input[type=color]{height:44px;width:100%;padding:2px;border:1px solid var(--edge);border-radius:10px}
.photo{display:flex;gap:14px;align-items:center;flex-wrap:wrap}.photo img{width:180px;height:130px;object-fit:cover;border-radius:10px;border:1px solid var(--line)}
.btn{background:var(--accent);color:#fff;border:0;border-radius:999px;padding:12px 22px;font:600 16px inherit;cursor:pointer;justify-self:start}
.btn.sec{background:transparent;color:var(--ink);border:1px solid var(--edge)}.ok{background:#ECFDF3;border:1px solid #A7E3BD;padding:14px;border-radius:12px}
.err{background:#FEF2F2;border:1px solid #F5B5B5;padding:14px;border-radius:12px}.muted{color:var(--muted)}
.info{background:#FFF7ED;border:1px solid #F6C9A6;padding:14px;border-radius:12px}
.loeschen{margin-top:28px}.loeschen summary{cursor:pointer;color:#B42318;font-weight:600}.loeschen form{margin-top:10px;border-color:#F5B5B5}.btn.del{background:#B42318}
form.link{display:flex;gap:10px;align-items:end;flex-wrap:wrap;margin-bottom:14px}form.link label{flex:1;min-width:240px}
@media(max-width:640px){.row{grid-template-columns:1fr}h1{font-size:28px}}
CSS;

function loesch_form(array $r): string { // COS-037
  return '<details class="loeschen"><summary>Rezept löschen</summary>'
    . '<form method="post" action="./?id=' . h($r['id']) . '" onsubmit="return confirm(\'„' . h(addslashes($r['title'])) . '“ wirklich löschen?\')">'
    . '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '"><input type="hidden" name="loeschen" value="1">'
    . '<p style="margin:0">Entfernt „' . h($r['title']) . '“ samt Foto von der Rezeptseite.</p>'
    . '<label style="display:flex;gap:8px;align-items:center;font-weight:400"><input type="checkbox" name="bestaetigt" value="1" required> Ja, dieses Rezept löschen</label>'
    . '<button class="btn del" type="submit">Endgültig löschen</button></form></details>';
}
function link_form(string $link = ''): string {
  return '<form class="link" method="get" action="./"><input type="hidden" name="neu" value="1">'
    . '<label>Von Link übernehmen <small>Adresse einer Rezeptseite – füllt das Formular vor, gespeichert wird erst nach dem Prüfen</small>'
    . '<input type="text" name="link" inputmode="url" placeholder="https://…" value="' . h($link) . '"></label>'
    . '<button class="btn sec" type="submit">Übernehmen</button></form>';
}
function form(array $r, array $cats, bool $neu, string $vorbild = '', string $vorspann = ''): string {
  $c = '';
  foreach ($cats as $k => $label) $c .= '<label><input type="checkbox" name="cat[]" value="' . h($k) . '"' . (in_array($k, $r['categories'] ?? [], true) ? ' checked' : '') . '> ' . h($label) . '</label>';
  $img = !empty($r['image']) ? '<img id="preview" src="../' . h($r['image']) . '" alt="">' : '<img id="preview" alt="" hidden>';
  return '<h1>' . ($neu ? 'Neues Rezept' : h($r['title'])) . '</h1>' . $vorspann
    . '<form method="post" action="./' . ($neu ? '?neu=1' : '?id=' . h($r['id'])) . '" id="f">'
    . '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '"><input type="hidden" name="foto" id="foto">'
    . '<div class="photo">' . $img . '<label>Foto ' . ($neu ? '' : 'austauschen ') . '<small>JPG, PNG oder HEIC; wird auf 800 px verkleinert</small><input type="file" id="datei" accept="image/*"></label></div>'
    . '<label>Titel<input type="text" name="title" required value="' . h($r['title'] ?? '') . '"></label>'
    . '<label>Untertitel<input type="text" name="subtitle" value="' . h($r['subtitle'] ?? '') . '"></label>'
    . '<div class="row"><label>Personen <small>z. B. „4 Personen“ oder „12 Stück“</small><input type="text" name="portions" required value="' . h($r['portions'] ?? '') . '"></label>'
    . '<label>Zeit<input type="text" name="time" value="' . h(($r['time'] ?? '') === 'Gesamtzeit nicht angegeben' ? '' : ($r['time'] ?? '')) . '"></label></div>'
    . '<div><b style="font-size:14px">Kategorie</b><div class="cats">' . $c . '</div>'
    . '<div class="newcat"><label>Neue Kategorie <small>optional, z. B. „Suppen“ – wird angelegt und diesem Rezept zugeordnet</small><input type="text" name="newcat" maxlength="30" value="' . h($_POST['newcat'] ?? '') . '"></label>'
    . '<label>Farbe <small>auch hell möglich</small><input type="color" name="newcolor" value="' . h($_POST['newcolor'] ?? free_color($cats)) . '"></label></div></div>'
    . '<label>Zutaten <small>eine pro Zeile, Menge zuerst · Zwischenüberschrift mit Doppelpunkt, z. B. „Für die Sauce:“</small><textarea name="ingredients" required>' . h(ingredients_to_text($r['ingredients'] ?? [])) . '</textarea></label>'
    . '<label>Zubereitung <small>ein Schritt pro Zeile</small><textarea name="steps" required>' . h(implode("\n", $r['steps'] ?? [])) . '</textarea></label>'
    . '<label>Tipp<input type="text" name="tip" value="' . h($r['tip'] ?? '') . '"></label>'
    . '<div class="row"><label>Quelle<input type="text" name="source" value="' . h($r['source'] ?? 'Eigenes Rezept') . '"></label>'
    . '<label>Autor<input type="text" name="author" value="' . h($r['author'] ?? '') . '"></label></div>'
    . '<label>Link zum Original <small>optional</small><input type="text" name="url" inputmode="url" value="' . h($r['url'] ?? '') . '"></label>'
    . '<div style="display:flex;gap:10px;flex-wrap:wrap"><button class="btn" type="submit">Speichern und veröffentlichen</button><a class="btn sec" href="./">Abbrechen</a></div>'
    . '<p class="muted" style="margin:0">Nach dem Speichern ist die Änderung in etwa 1–2 Minuten auf der Rezeptseite.</p></form>'
    . ($vorbild !== '' ? '<script type="application/json" id="vorbild">' . json_encode($vorbild, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>' : '')
    . <<<'JS'
<script>
const datei=document.getElementById('datei'),foto=document.getElementById('foto'),prev=document.getElementById('preview'),f=document.getElementById('f');
const klein=(bmp)=>{const w=bmp.naturalWidth||bmp.width,hh=bmp.naturalHeight||bmp.height,s=Math.min(1,800/Math.max(w,hh));
  const c=document.createElement('canvas');c.width=Math.round(w*s);c.height=Math.round(hh*s);
  c.getContext('2d').drawImage(bmp,0,0,c.width,c.height);const url=c.toDataURL('image/jpeg',0.82);
  foto.value=url;prev.src=url;prev.hidden=false;};
datei.addEventListener('change',async()=>{const file=datei.files[0];if(!file)return;
  try{klein(await createImageBitmap(file));}
  catch(e){alert('Dieses Bild kann der Browser nicht lesen. Bitte als JPG oder PNG versuchen.');datei.value='';}});
const vb=document.getElementById('vorbild');
if(vb){const im=new Image();im.onload=()=>{try{klein(im);}catch(e){}};im.src=JSON.parse(vb.textContent);}
f.addEventListener('submit',()=>{f.querySelector('button[type=submit]').disabled=true;f.querySelector('button[type=submit]').textContent='Wird gespeichert …';});
</script>
JS;
}

// ---------------------------------------------------------------- Ablauf
require_login();
try {
  $id = isset($_GET['id']) ? (string)$_GET['id'] : '';
  $neu = isset($_GET['neu']);

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_post();
    $head = gh('GET', '/git/ref/heads/' . branch())['object']['sha'];
    $prod = promote_branch() !== '' ? gh('GET', '/git/ref/heads/' . promote_branch())['object']['sha'] : null;
    $all = load_recipes($head);
    $cats = categories($head);
    $idx = null;
    if (!$neu) { foreach ($all as $k => $x) if (($x['id'] ?? '') === $id) $idx = $k; if ($idx === null) fail(404, 'Rezept nicht gefunden.'); }
    $r = $neu ? ['id' => '', 'pdf' => '', 'added' => date('Y-m-d')] : $all[$idx];

    if (!$neu && isset($_POST['loeschen'])) { // COS-037
      if (($_POST['bestaetigt'] ?? '') !== '1') {
        http_response_code(422);
        page('Nicht gelöscht', '<p class="err">Nicht gelöscht: bitte „Ja, dieses Rezept löschen“ anhaken.</p><p><a href="./?id=' . h($id) . '">Zurück zum Rezept</a></p>'); exit;
      }
      [$commit, $live, $nicht_live] = schreiben($head, $prod, fn($sha) => loeschung($sha, $id),
        'Rezept gelöscht: ' . $r['title'] . ' (über heger.earth/rezepte/bearbeiten)', 'Live-Löschung in main übernommen: ' . $r['title']);
      $wo = $prod === null ? 'verschwindet in etwa 1–2 Minuten von der Vorprod-Rezeptseite'
        : ($live ? 'verschwindet in etwa 1–2 Minuten von der Rezeptseite'
          : ($nicht_live ? 'ist gelöscht; live war es noch nicht veröffentlicht' : 'ist auf Vorprod gelöscht; live verschwindet es mit der nächsten Freigabe'));
      page('Gelöscht', '<p class="ok"><b>Gelöscht.</b> „' . h($r['title']) . '“ ' . $wo . ' (Commit ' . h(substr($commit, 0, 7)) . ').</p>'
        . '<p class="muted">Versehentlich gelöscht? Claude oder Hermes können es aus der Git-Historie wiederherstellen.</p>'
        . '<p><a href="./">Zurück zur Liste</a></p>');
      exit;
    }

    $r['title'] = trim((string)($_POST['title'] ?? ''));
    $r['subtitle'] = trim((string)($_POST['subtitle'] ?? ''));
    $r['portions'] = trim((string)($_POST['portions'] ?? ''));
    if (preg_match('/^\d+(\s*[–-]\s*\d+)?$/u', $r['portions'])) $r['portions'] .= ' Personen';
    $time = trim((string)($_POST['time'] ?? ''));
    $r['time'] = $time !== '' ? $time : 'Gesamtzeit nicht angegeben';
    $r['timeShort'] = $time !== '' ? short_time($time) : '';
    $r['ingredients'] = text_to_ingredients((string)($_POST['ingredients'] ?? ''));
    $r['steps'] = text_to_steps((string)($_POST['steps'] ?? ''));
    $r['tip'] = trim((string)($_POST['tip'] ?? ''));
    $r['source'] = trim((string)($_POST['source'] ?? '')) ?: 'Eigenes Rezept';
    $r['author'] = trim((string)($_POST['author'] ?? ''));
    $link = trim((string)($_POST['url'] ?? ''));
    if ($link === '') unset($r['url']); else $r['url'] = $link;
    $sel = array_values(array_filter((array)($_POST['cat'] ?? []), fn($k) => isset($cats[$k])));
    $newcat = trim(preg_replace('/\s+/u', ' ', (string)($_POST['newcat'] ?? '')));
    $newcolor = strtoupper((string)($_POST['newcolor'] ?? ''));
    $newkey = null;
    $katfehler = [];
    if ($newcat !== '') {
      $newkey = str_replace(' ', '-', mb_strtolower($newcat));
      if (!preg_match('/^\p{L}[\p{L} -]{1,29}$/u', $newcat)) $katfehler[] = 'Name der neuen Kategorie: nur Buchstaben, Leerzeichen und Bindestrich, 2–30 Zeichen';
      elseif (isset($cats[$newkey]) || in_array(mb_strtolower($newcat), array_map('mb_strtolower', $cats), true)) $katfehler[] = "Kategorie „{$newcat}“ gibt es schon – bitte oben anhaken";
      if (!preg_match('/^#[0-9A-F]{6}$/', $newcolor)) $katfehler[] = 'Farbe ungültig';
      if (!$katfehler) $sel[] = $newkey;
    }

    $fehler = $katfehler;
    if ($r['title'] === '') $fehler[] = 'Titel fehlt';
    if (!preg_match('/\d/u', $r['portions'])) $fehler[] = 'Anzahl der Personen fehlt (z. B. „4 Personen“)';
    if (!array_filter($r['ingredients'], fn($i) => isset($i['t']))) $fehler[] = 'keine Zutaten';
    if (!$r['steps']) $fehler[] = 'keine Schritte';
    if (!$sel) $fehler[] = 'bitte mindestens eine Kategorie wählen';
    if ($link !== '' && !preg_match('#^https?://[^\s<>"]+$#i', $link)) $fehler[] = 'Link zum Original ungültig (muss mit http:// oder https:// beginnen)';
    if ($neu) foreach ($all as $x) if (mb_strtolower($x['title']) === mb_strtolower($r['title'])) $fehler[] = 'ein Rezept mit diesem Titel gibt es schon';
    if ($neu && $link !== '') foreach ($all as $x) if (($x['url'] ?? '') === $link) $fehler[] = 'dieses Rezept (gleicher Link) gibt es schon: ' . $x['title'];

    $foto = (string)($_POST['foto'] ?? '');
    $bild = null;
    if ($foto !== '') {
      if (!preg_match('#^data:image/jpeg;base64,([A-Za-z0-9+/=]+)$#', $foto, $m)) $fehler[] = 'Foto ungültig';
      else { $bild = base64_decode($m[1], true); if (!$bild || substr($bild, 0, 3) !== "\xFF\xD8\xFF" || strlen($bild) > MAX_IMAGE) { $fehler[] = 'Foto ungültig oder zu groß'; $bild = null; } }
    }
    if ($neu && !$bild) $fehler[] = 'Foto fehlt';
    if ($fehler) {
      $r['categories'] = $sel;
      http_response_code(422);
      // ein schon gewähltes Foto bleibt erhalten
      page('Bitte ergänzen', '<p class="err">Nicht gespeichert: ' . h(implode(' · ', $fehler)) . '</p>' . form($r, $cats, $neu, $bild ? 'data:image/jpeg;base64,' . base64_encode($bild) : '')); exit;
    }

    if ($neu) {
      $base_id = slug($r['title']) ?: 'rezept'; $nid = $base_id; $n = 2;
      while (array_filter($all, fn($x) => $x['id'] === $nid)) $nid = $base_id . '-' . $n++;
      $r['id'] = $nid;
    }
    if ($newkey) $cats[$newkey] = $newcat;
    $r['categories'] = $sel;
    // Stichwörter: Kategorien plus eigene (z. B. „Schnell“) behalten
    $eigene = array_values(array_filter($r['tags'] ?? [], fn($t) => !in_array($t, $cats, true)));
    $r['tags'] = array_values(array_unique(array_merge(array_map(fn($k) => $cats[$k], $sel), $eigene)));
    $r['alt'] = $r['title'] . ($r['subtitle'] ? ' ' . $r['subtitle'] : '');
    $blob = null;
    if ($bild) {
      $r['image'] = 'img/' . $r['id'] . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(2)) . '.jpg';
      $blob = gh('POST', '/git/blobs', ['content' => base64_encode($bild), 'encoding' => 'base64'])['sha'];
    }
    $kat = $newkey ? [$newkey, $newcat, $newcolor] : null;
    $msg = ($neu ? 'Neues Rezept' : 'Rezept bearbeitet') . ': ' . $r['title'] . ($newkey ? ", neue Kategorie {$newcat}" : '') . ' (über heger.earth/rezepte/bearbeiten)';
    [$commit, $live, $nicht_live] = schreiben($head, $prod, fn($sha) => aenderung($sha, $r, $blob, $kat, $head), $msg,
      'Live-Bearbeitung in main übernommen: ' . $r['title']);
    $grund = $nicht_live ? 'weil eine gewählte Kategorie live noch nicht freigegeben ist' : 'weil dort noch nicht freigegebene Änderungen liegen';
    $wo = $prod === null
      ? 'ist in etwa 1–2 Minuten auf der Vorprod-Rezeptseite aktualisiert'
      : ($live ? 'ist in etwa 1–2 Minuten auf der Rezeptseite aktualisiert'
               : 'ist gespeichert und zunächst nur auf Vorprod sichtbar, ' . $grund . '; live geht es mit der nächsten Freigabe');
    page('Gespeichert', '<p class="ok"><b>Gespeichert.</b> „' . h($r['title']) . '“ ' . $wo . ' (Commit ' . h(substr($commit, 0, 7)) . ').</p>'
      . '<p><a href="../#rezept/' . h($r['id']) . '">Zum Rezept</a> · <a href="./">Weitere Rezepte bearbeiten</a></p>');
    exit;
  }

  $all = load_recipes();
  $cats = categories();
  if ($neu) {
    $leer = ['categories' => [], 'ingredients' => [], 'steps' => []];
    $link = trim((string)($_GET['link'] ?? ''));
    if ($link === '') { page('Neues Rezept', form($leer, $cats, true, '', link_form())); exit; }
    if (!preg_match('#^https?://#i', $link)) $link = 'https://' . $link;
    foreach ($all as $x) if (($x['url'] ?? '') === $link)
      { page('Neues Rezept', '<h1>Neues Rezept</h1><p class="info">Dieses Rezept ist schon in der Sammlung: <a href="./?id=' . h($x['id']) . '">' . h($x['title']) . '</a></p>' . link_form($link)); exit; }
    try { [$vor, $bild, $hinweis, $nichts] = aus_link($link); }
    catch (Throwable $e) { page('Neues Rezept', form($leer, $cats, true, '', '<p class="err">Link konnte nicht gelesen werden: ' . h($e->getMessage()) . '.</p>' . link_form($link))); exit; }
    page('Neues Rezept', form($vor, $cats, true, $bild, '<p class="' . ($nichts ? 'err' : 'info') . '">' . h($hinweis) . '</p>' . link_form($link))); exit;
  }
  if ($id !== '') {
    foreach ($all as $r) if (($r['id'] ?? '') === $id) { page($r['title'], '<p><a href="../#rezept/' . h($id) . '">← Zum Rezept</a></p>' . form($r, $cats, false) . loesch_form($r)); exit; }
    fail(404, 'Rezept nicht gefunden.');
  }
  usort($all, fn($a, $b) => strcoll($a['title'], $b['title']));
  $li = '';
  foreach ($all as $r) $li .= '<li><a href="./?id=' . h($r['id']) . '"><img src="../' . h($r['image']) . '" alt=""><span><b>' . h($r['title']) . '</b><small>' . h($r['portions']) . ' · ' . h($r['source']) . '</small></span></a></li>';
  page('Rezepte bearbeiten', '<h1>Rezepte bearbeiten</h1><p><a class="btn" href="./?neu=1" style="text-decoration:none;display:inline-block">+ Neues Rezept</a></p><ul class="list">' . $li . '</ul>');
} catch (Throwable $e) {
  fail(502, 'Speichern bzw. Laden ist fehlgeschlagen: ' . $e->getMessage() . '. Bitte später noch einmal versuchen.');
}
