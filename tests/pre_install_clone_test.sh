#!/bin/bash
# Vérifie clone_with_git (resources/pre_install.sh) en mode commit. Réseau requis.
# Lancer depuis la racine du dépôt : bash tests/pre_install_clone_test.sh
set -u

ROOT=$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)
source <(sed -n '/^clone_with_git()/,/^}/p' "$ROOT/resources/pre_install.sh")

GIT="git -c credential.helper= -c http.version=HTTP/1.1"
REPOSITORY_URL="https://github.com/ThibautTrarbach/daikintomqtt.git"
DEPENDENCY_TYPE="commit"
export GIT_TERMINAL_PROMPT=0
failures=0

check() {
	if [ "$2" = "0" ]; then echo "OK   $1"; else echo "FAIL $1"; failures=$((failures + 1)); fi
}

work=$(mktemp -d)
cd "$work"
DEPENDENCY_REF="deadbeef"
clone_with_git > /dev/null 2>&1
rc=$?
[ "$rc" -ne 0 ]; check "ref inexistante : clone_with_git échoue" $?
[ "$(pwd)" = "$work" ]; check "ref inexistante : le dossier courant ne change pas" $?
rm -rf "$work"

work=$(mktemp -d)
cd "$work"
DEPENDENCY_REF=$(git ls-remote "$REPOSITORY_URL" refs/heads/release-beta | cut -f1)
clone_with_git > /dev/null 2>&1
rc=$?
[ "$rc" -eq 0 ]; check "hash complet valide : clone_with_git réussit" $?
[ "$(git -C daikintomqtt rev-parse HEAD 2>/dev/null)" = "$DEPENDENCY_REF" ]; check "hash complet valide : HEAD = $DEPENDENCY_REF" $?
cd /
rm -rf "$work"

[ "$failures" -eq 0 ] && echo "Tous les tests passent" || echo "$failures échec(s)"
exit "$failures"
