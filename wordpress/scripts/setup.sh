#!/usr/bin/env bash
# Installs WordPress, activates the theme, imports live content. Idempotent-ish: re-run after `docker compose down -v`.
set -euo pipefail
cd "$(dirname "$0")/.."
wp() { docker compose run --rm -T wpcli wp "$@"; }

until docker compose exec -T wordpress test -f /var/www/html/wp-config.php 2>/dev/null; do sleep 2; done
if ! wp core is-installed 2>/dev/null; then
  wp core install --url=http://localhost:8888 --title="GuruGoes" --admin_user=admin --admin_password=admin --admin_email=admin@example.test --skip-email
fi
wp option update blogdescription "Stories of things I do outside."
wp rewrite structure '/%category%/%postname%/' --hard
wp theme activate guru-goes-block
wp post delete 1 2 --force 2>/dev/null || true
wp eval-file /scripts/import.php "${1:-https://cms.gurugoes.net}"
wp eval-file /scripts/navigation.php
wp rewrite flush --hard
echo "Done → http://localhost:8888  (admin / admin at /wp-admin)"
