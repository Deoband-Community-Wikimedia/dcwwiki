#!/usr/bin/env bash
# Syntax, JSON and hard-coded secret checks for the code we write ourselves.
set -uo pipefail
failed=0
fail() { echo "::error::$1"; failed=1; }

while IFS= read -r file; do
	php -l "$file" >/dev/null || fail "PHP syntax error in $file"
done < <(git ls-files LocalSettings.php 'skins/DCW/*.php' 'extensions/dcwEventRegister/*.php')

while IFS= read -r file; do
	python3 -m json.tool "$file" >/dev/null || fail "Invalid JSON in $file"
done < <(git ls-files composer.json 'skins/DCW/*.json' 'extensions/dcwEventRegister/*.json')

# Secrets belong in the server environment, never in Git.
if grep -nE "^\s*\\\$wg(DBpassword|SecretKey|UpgradeKey|ReCaptchaSecretKey)\s*=\s*[\"'][^\"'\$]+[\"']" LocalSettings.php | cut -d= -f1; then
	fail "A secret is written directly in LocalSettings.php"
fi
if grep -nE "['\"]password['\"]\s*=>\s*['\"][^'\"\$]+['\"]" LocalSettings.php | cut -d'>' -f1; then
	fail "A password is written directly in LocalSettings.php"
fi

exit $failed
