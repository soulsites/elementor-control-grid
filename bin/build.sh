#!/usr/bin/env bash
#
# Builds the Free and Pro release zips from this single codebase.
#
#   Free zip  -> for wp.org (excludes includes/premium-only/*)
#   Pro zip   -> for Freemius checkout (includes everything, is_premium=true)
#
# Usage: bin/build.sh
#
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SLUG="elementor-control-grid"
DIST_DIR="$ROOT_DIR/dist"
STAGE_DIR="$DIST_DIR/stage"

rm -rf "$DIST_DIR"
mkdir -p "$STAGE_DIR"

copy_source() {
  local dest="$1"
  mkdir -p "$dest"
  (
    cd "$ROOT_DIR"
    find . \
      \( -name .git -o -name .github -o -name bin -o -name dist -o -name node_modules \) -prune -o \
      -type f -print
  ) | while IFS= read -r rel; do
    mkdir -p "$dest/$(dirname "$rel")"
    cp "$ROOT_DIR/$rel" "$dest/$rel"
  done
}

# ---- Free package -----------------------------------------------------
FREE_DIR="$STAGE_DIR/$SLUG-free/$SLUG"
copy_source "$FREE_DIR"
rm -rf "$FREE_DIR/includes/premium-only"

(
  cd "$STAGE_DIR/$SLUG-free"
  zip -rq "$DIST_DIR/$SLUG.zip" "$SLUG"
)
echo "Built dist/$SLUG.zip (Free, for wp.org)"

# ---- Pro package --------------------------------------------------------
PRO_DIR="$STAGE_DIR/$SLUG-pro/$SLUG"
copy_source "$PRO_DIR"

# Flip the Freemius is_premium flag for the Pro package.
sed -i.bak "s/'is_premium'\s*=>\s*false,/'is_premium'          => true,/" \
  "$PRO_DIR/includes/freemius.php"
rm -f "$PRO_DIR/includes/freemius.php.bak"

(
  cd "$STAGE_DIR/$SLUG-pro"
  zip -rq "$DIST_DIR/$SLUG-pro.zip" "$SLUG"
)
echo "Built dist/$SLUG-pro.zip (Pro, for Freemius checkout)"

rm -rf "$STAGE_DIR"

echo
echo "Done. Upload dist/$SLUG.zip to wp.org (via SVN) and dist/$SLUG-pro.zip to your Freemius dashboard as the Premium version."
