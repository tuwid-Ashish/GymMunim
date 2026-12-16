#!/bin/sh
# Saves database, settings, uploads and call requests. Keeps the last 14 copies.
set -e
cd "$(dirname "$0")/.."
mkdir -p "$HOME/backups/gymmunim"
docker compose exec -T web tar czf - -C /app storage > "$HOME/backups/gymmunim/storage-$(date +%F).tar.gz"
ls -1t "$HOME"/backups/gymmunim/storage-*.tar.gz | tail -n +15 | xargs -r rm --
