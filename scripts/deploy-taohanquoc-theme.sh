#!/usr/bin/env bash
# Deploy Korean Jujube Story theme to taohanquoc (expro VPS).
# Requires: rsync, sshpass (optional if SSH key works)
# Env: EXPRO_SSH_PASSWORD or SSHPASS — SFTP/SSH password for admin@157.66.47.77
set -euo pipefail

HOST="${EXPRO_SSH_HOST:-157.66.47.77}"
USER="${EXPRO_SSH_USER:-admin}"
REMOTE="${EXPRO_THEME_PATH:-/home/admin/domains/exproweb.com/public_html/taohanquoc/wp-content/themes/korean-jujube-story}"
SRC="$(cd "$(dirname "$0")/../themes/korean-jujube-story" && pwd)"

SSH_PASS="${EXPRO_SSH_PASSWORD:-${SSHPASS:-}}"

RSYNC_SSH="ssh -o StrictHostKeyChecking=accept-new"
if [[ -n "$SSH_PASS" ]] && command -v sshpass >/dev/null; then
  RSYNC_SSH="sshpass -e ssh -o StrictHostKeyChecking=accept-new"
  export SSHPASS="$SSH_PASS"
fi

echo "Deploying theme from: $SRC"
echo "Target: ${USER}@${HOST}:${REMOTE}"

rsync -avz --delete \
  --exclude '.git' \
  --exclude 'node_modules' \
  -e "$RSYNC_SSH" \
  "$SRC/" "${USER}@${HOST}:${REMOTE}/"

echo "Done. Verify: curl -s https://taodohanquoc.vn/ | grep -o 'ver=1.10.[0-9]*' | head -3"