#!/usr/bin/env bash
# Turns a new, throwaway WordPress into the sample site for the screenshots.
# Usage: docs/wporg/sample/setup.sh <wordpress folder> <plugin zip, or nhrrob-social-login for the WordPress.org release>
set -euo pipefail
here="$(cd "$(dirname "$0")" && pwd)"
cd "$1"

wp plugin install "$2" --activate
wp rewrite structure '/%postname%/'
wp eval-file "$here/data.php"
