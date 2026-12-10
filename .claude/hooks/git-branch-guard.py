#!/usr/bin/env python3
"""E-035: Claude-Code-Hook (PreToolUse). Erlaubt nur die Branches main und prod.

Blockiert: neue Branches/Worktrees, Push auf andere Branches als main/prod, Force-Push,
Löschen von main/prod. Gibt Exit 2 mit Begründung zurück; sonst Exit 0.

Hermes-Sperre (COS-034): Läuft am Mac Studio ein Hermes-Lauf (Sperrdatei des Chief of Staff
`.cos-runtime/abholen.lock`, jünger als 3 Stunden), blockiert der Hook zusätzlich Datei-Änderungen
im Projekt, schreibende git-Befehle und die Projektskripte, die schreiben oder veröffentlichen.
"""
import json
import os
import re
import time
from pathlib import Path
import shlex
import subprocess
import sys

ERLAUBT = {'main', 'prod'}
SPERRE_MAX_ALTER = 3 * 3600  # wie in Chief of Staff/mac-studio/cos.mjs (abholen)
GIT_SCHREIBT = {'add', 'am', 'apply', 'checkout', 'cherry-pick', 'clean', 'commit', 'merge', 'mv', 'pull',
                'push', 'rebase', 'reset', 'restore', 'revert', 'rm', 'stash', 'switch', 'tag'}
SKRIPTE = ('veroeffentlichen.sh', 'rezept-neu.mjs', 'aenderungen-abholen.mjs')
DATEI_WERKZEUGE = {'Edit', 'Write', 'NotebookEdit', 'MultiEdit'}


def projekt():
    return Path(os.environ.get('CLAUDE_PROJECT_DIR') or os.getcwd()).resolve()


def hermes_laeuft():
    sperre = projekt().parent / 'Chief of Staff' / '.cos-runtime' / 'abholen.lock'
    try:
        return time.time() - sperre.stat().st_mtime < SPERRE_MAX_ALTER
    except OSError:
        return False


def hermes_stop(was):
    print(f'Hermes-Sperre: Ein Hermes-Lauf ist aktiv (Chief of Staff/.cos-runtime/abholen.lock). {was} ist bis '
          'zu seinem Ende gesperrt – warten und Ernesto Bescheid geben, nicht umgehen (siehe .hermes.md, '
          '„Nicht gleichzeitig“).', file=sys.stderr)
    sys.exit(2)


def git_befehl(args):
    i = 0
    while i < len(args) and args[i].startswith('-'):
        i += 2 if args[i] in ('-C', '-c', '--git-dir', '--work-tree') else 1
    return args[i] if i < len(args) else ''


def stop(grund):
    print(f'E-035: {grund} Erlaubt sind nur die Branches main und prod '
          '(siehe CLAUDE.md, „Git, Vorprod und Prod“).', file=sys.stderr)
    sys.exit(2)


def ziel(ref):
    ref = ref.strip()
    for p in ('refs/heads/',):
        if ref.startswith(p):
            ref = ref[len(p):]
    return ref


def aktueller_branch():
    try:
        return subprocess.run(['git', 'rev-parse', '--abbrev-ref', 'HEAD'], capture_output=True,
                              text=True, timeout=10).stdout.strip()
    except (OSError, subprocess.SubprocessError):
        return ''


def pruefe(args):
    # args: Wörter nach „git“ (globale Optionen wie -C pfad oder -c k=v werden übersprungen)
    i = 0
    while i < len(args) and args[i].startswith('-'):
        i += 2 if args[i] in ('-C', '-c', '--git-dir', '--work-tree') else 1
    if i >= len(args):
        return
    cmd, rest = args[i], args[i + 1:]
    if cmd in ('checkout', 'switch'):
        if any(a in ('-b', '-B', '-c', '-C', '--create', '--force-create', '--orphan') for a in rest):
            stop('Neue Branches sind nicht erlaubt.')
    elif cmd == 'branch':
        flags = [a for a in rest if a.startswith('-')]
        namen = [a for a in rest if not a.startswith('-')]
        if any(f in ('-d', '-D', '--delete') for f in flags):
            if ERLAUBT & {ziel(n) for n in namen}:
                stop('main und prod dürfen nicht gelöscht werden.')
        elif any(f in ('-m', '-M', '-c', '-C', '--move', '--copy') for f in flags) or (namen and not any(
                f in ('-l', '--list', '-a', '-r', '--all', '--remotes', '--contains', '--merged',
                      '--no-merged', '--points-at', '--show-current', '-v', '-vv') for f in flags)):
            stop('Neue oder umbenannte Branches sind nicht erlaubt.')
    elif cmd == 'worktree' and rest[:1] == ['add']:
        stop('Zusätzliche Worktrees sind nicht erlaubt.')
    elif cmd == 'push':
        if any(a in ('-f', '--force', '--force-with-lease', '--force-if-includes', '--mirror', '--all')
               or a.startswith('--force-with-lease=') for a in rest):
            stop('Force-Push, --all und --mirror sind nicht erlaubt.')
        loeschen = any(a in ('-d', '--delete') for a in rest)
        werte_mit_arg = {'-o', '--push-option', '--repo', '--receive-pack', '--exec'}
        pos, j = [], 0
        while j < len(rest):
            a = rest[j]
            if a in werte_mit_arg:
                j += 2
                continue
            if not a.startswith('-'):
                pos.append(a)
            j += 1
        specs = pos[1:]  # pos[0] ist der Remote
        if not specs:
            if loeschen:
                return
            b = aktueller_branch()
            if b and b not in ERLAUBT:
                stop(f'Push vom Branch „{b}“ ist nicht erlaubt.')
            return
        for spec in specs:
            if spec.startswith('+'):
                stop('Erzwungenes Überschreiben (+refspec) ist nicht erlaubt.')
            if spec.startswith('refs/tags/') or spec == '--tags':
                continue
            if loeschen:
                if ziel(spec) in ERLAUBT:
                    stop('main und prod dürfen nicht gelöscht werden.')
                continue
            if spec.startswith(':'):  # „:branch“ löscht den Branch auf dem Remote
                if ziel(spec[1:]) in ERLAUBT:
                    stop('main und prod dürfen nicht gelöscht werden.')
                continue
            src, _, dst = spec.partition(':')
            dst = ziel(dst or src)
            if dst == 'HEAD':
                dst = aktueller_branch()
            if dst not in ERLAUBT:
                stop(f'Push auf „{dst}“ ist nicht erlaubt.')


def main():
    try:
        data = json.load(sys.stdin)
    except ValueError:
        return
    werkzeug = data.get('tool_name')
    eingabe = data.get('tool_input') or {}
    if werkzeug in DATEI_WERKZEUGE:
        pfad = eingabe.get('file_path') or eingabe.get('notebook_path') or ''
        if pfad and hermes_laeuft():
            try:
                Path(pfad).resolve().relative_to(projekt())
            except ValueError:
                return
            hermes_stop('Das Ändern von Projektdateien')
        return
    if werkzeug not in (None, 'Bash'):
        return
    command = eingabe.get('command') or ''
    sperre = hermes_laeuft()
    if sperre and any(s in command for s in SKRIPTE):
        hermes_stop('Dieses Projektskript')
    if 'git' not in command:
        return
    for teil in re.split(r'&&|\|\||;|\||\n', command):
        try:
            woerter = shlex.split(teil, comments=True)
        except ValueError:
            woerter = teil.split()
        woerter = [w for w in woerter if not re.match(r'^\d*[<>]', w)]  # Umleitungen wie 2>&1, >datei
        for k, w in enumerate(woerter):
            if w == 'git' or w.endswith('/git'):
                if sperre and git_befehl(woerter[k + 1:]) in GIT_SCHREIBT:
                    hermes_stop('Schreibendes git')
                pruefe(woerter[k + 1:])
                break


if __name__ == '__main__':
    main()
