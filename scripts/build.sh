#!/usr/bin/env bash
# Builds a release: regenerates assets/css/theme.min.css from theme.css and
# packages the theme as dist/tasued-lis-<version>.zip, ready for
# Appearance → Themes → Add New → Upload Theme (or `wp theme install --force`).
set -euo pipefail
cd "$(dirname "$0")/.."
THEME=tasued-lis

python3 - "$THEME/assets/css/theme.css" "$THEME/assets/css/theme.min.css" <<'PY'
import re, sys
css = open(sys.argv[1], encoding='utf-8').read()
css = re.sub(r'/\*.*?\*/', '', css, flags=re.S)       # comments
css = re.sub(r'\s+', ' ', css)                          # whitespace runs
css = re.sub(r'\s*([{}:;,>])\s*', r'\1', css)           # space around punctuation
css = css.replace(';}', '}').strip()
open(sys.argv[2], 'w', encoding='utf-8').write(css)
PY

VERSION=$(sed -n "s/^Version: *//p" "$THEME/style.css")
PHPVER=$(sed -n "s/.*define( 'TL_VERSION', '\([^']*\)'.*/\1/p" "$THEME/functions.php")
if [ "$VERSION" != "$PHPVER" ]; then
  echo "Version mismatch: style.css $VERSION, functions.php TL_VERSION $PHPVER" >&2
  exit 1
fi

mkdir -p dist
rm -f "dist/$THEME-$VERSION.zip"
zip -qr "dist/$THEME-$VERSION.zip" "$THEME" -x '*.DS_Store'
echo "Built dist/$THEME-$VERSION.zip"
