#!/usr/bin/env bash
# Installs a throwaway MediaWiki, loads the DCW skin and requests some pages.
set -euo pipefail
repo=$(pwd)
work=$(mktemp -d)
branch=${MW_BRANCH:-REL1_46}

mkdir -p "$work/mw/vendor"
curl -fsSL "https://codeload.github.com/wikimedia/mediawiki/tar.gz/refs/heads/$branch" | tar -xz -C "$work/mw" --strip-components=1
curl -fsSL "https://codeload.github.com/wikimedia/mediawiki-vendor/tar.gz/refs/heads/$branch" | tar -xz -C "$work/mw/vendor" --strip-components=1
cp -r "$repo/skins/DCW" "$work/mw/skins/DCW"
cd "$work/mw"

php maintenance/run.php install --dbtype=sqlite --dbpath="$work/data" --pass=ThrowawayPass123456 \
	--server=http://127.0.0.1:8080 --scriptpath= "Smoke" Admin >/dev/null
cat >> LocalSettings.php <<PHP
wfLoadSkin( 'DCW' );
\$wgDefaultSkin = 'dcw';
\$wgDebugLogFile = '$work/debug.log';
PHP

php -S 127.0.0.1:8080 >"$work/server.log" 2>&1 &
server=$!
trap 'kill $server' EXIT
sleep 3

for page in "title=Main_Page" "title=Main_Page&action=history" "title=Special:UserLogin" "title=Special:Search&search=x"; do
	html=$(curl -fsS "http://127.0.0.1:8080/index.php?$page") || { echo "::error::$page did not load"; exit 1; }
	grep -q 'class="dcw-header"' <<<"$html" || { echo "::error::$page did not use the DCW skin"; exit 1; }
done
css=$(curl -fsS "http://127.0.0.1:8080/load.php?modules=skins.dcw&only=styles&skin=dcw")
grep -q 'dcw-footer' <<<"$css" || { echo "::error::The skin's styles did not compile"; exit 1; }
if grep -E '^\[(error|exception)\]' "$work/debug.log"; then
	echo "::error::MediaWiki logged errors"
	exit 1
fi
echo "Smoke test passed"
