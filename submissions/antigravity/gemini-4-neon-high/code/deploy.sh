#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
TARGET="${1:-}"

if [[ "${TARGET}" != "bitrixenv" && "${TARGET}" != "docker" ]]; then
  echo "Usage: $0 <bitrixenv|docker>" >&2
  echo "Optional env vars: SSH_USER, BXENV_HOST, BXENV_SSH_KEY, BXENV_DOMAIN, DOCKER_HOST, DOCKER_SSH_KEY, DOCKER_DOMAIN, AUTH_USER, AUTH_PASS" >&2
  exit 1
fi

SSH_USER="${SSH_USER:-root}"

if [[ "${TARGET}" == "bitrixenv" ]]; then
  SSH_HOST="${BXENV_HOST:-62.113.96.124}"
  SSH_KEY="${BXENV_SSH_KEY:-${SCRIPT_DIR}/.dev-ssh/bxenv_key}"
  DOMAIN="${BXENV_DOMAIN:-antigravity-gemini-4-neon-high-bxenv.62-113-96-124.sslip.io}"
  REMOTE_DOCROOT="/home/bitrix/www"
else
  SSH_HOST="${DOCKER_HOST:-5.35.84.237}"
  SSH_KEY="${DOCKER_SSH_KEY:-${SCRIPT_DIR}/.dev-ssh/docker_key}"
  DOMAIN="${DOCKER_DOMAIN:-antigravity-gemini-4-neon-high-docker.5-35-84-237.sslip.io}"
  REMOTE_DOCROOT="/var/lib/docker/volumes/dev_www_data/_data"
fi

if [[ ! -f "${SSH_KEY}" ]]; then
  echo "ERROR: SSH key not found at ${SSH_KEY}" >&2
  exit 1
fi

SSH_OPTS=(-i "${SSH_KEY}" -o IdentitiesOnly=yes -o StrictHostKeyChecking=accept-new)
RSYNC_SSH="ssh -i ${SSH_KEY} -o IdentitiesOnly=yes -o StrictHostKeyChecking=accept-new"

echo "==> [${TARGET}] Syncing local/, index.php, robots.txt, urlrewrite.php to ${SSH_USER}@${SSH_HOST}:${REMOTE_DOCROOT}"
rsync -az --delete \
  --exclude='.git/' \
  --exclude='.DS_Store' \
  --exclude='*.sql' \
  --exclude='*.log' \
  -e "${RSYNC_SSH}" \
  "${SCRIPT_DIR}/www/local/" "${SSH_USER}@${SSH_HOST}:${REMOTE_DOCROOT}/local/"

rsync -az \
  -e "${RSYNC_SSH}" \
  "${SCRIPT_DIR}/www/index.php" \
  "${SCRIPT_DIR}/www/robots.txt" \
  "${SCRIPT_DIR}/www/urlrewrite.php" \
  "${SSH_USER}@${SSH_HOST}:${REMOTE_DOCROOT}/"

if [[ "${TARGET}" == "bitrixenv" ]]; then
  echo "==> [bitrixenv] Setting permissions, running sprint.migration, flushing Redis"
  ssh "${SSH_OPTS[@]}" "${SSH_USER}@${SSH_HOST}" bash -s <<'EOF'
set -euo pipefail
DOCROOT="/home/bitrix/www"
chown -R bitrix:bitrix "${DOCROOT}/local" "${DOCROOT}/index.php" "${DOCROOT}/robots.txt" "${DOCROOT}/urlrewrite.php"
find "${DOCROOT}/local" -type d -exec chmod 755 {} +
find "${DOCROOT}/local" -type f -exec chmod 644 {} +
chmod 644 "${DOCROOT}/index.php" "${DOCROOT}/robots.txt" "${DOCROOT}/urlrewrite.php"

su -s /bin/bash bitrix -c '/usr/bin/php /home/bitrix/www/bitrix/modules/sprint.migration/tools/migrate.php up'
rm -rf "${DOCROOT}/bitrix/cache/"* "${DOCROOT}/bitrix/managed_cache/"* "${DOCROOT}/bitrix/stack_cache/"*
redis-cli flushdb >/dev/null
EOF
else
  echo "==> [docker] Setting permissions, running sprint.migration in php container, flushing Redis"
  ssh "${SSH_OPTS[@]}" "${SSH_USER}@${SSH_HOST}" bash -s <<'EOF'
set -euo pipefail
VOL_DIR="/var/lib/docker/volumes/dev_www_data/_data"
chown -R 979:979 "${VOL_DIR}/local" "${VOL_DIR}/index.php" "${VOL_DIR}/robots.txt" "${VOL_DIR}/urlrewrite.php"
find "${VOL_DIR}/local" -type d -exec chmod 755 {} +
find "${VOL_DIR}/local" -type f -exec chmod 644 {} +
chmod 644 "${VOL_DIR}/index.php" "${VOL_DIR}/robots.txt" "${VOL_DIR}/urlrewrite.php"

cd /opt/bitrix-docker
docker compose exec -T --user=bitrix php php /opt/www/bitrix/modules/sprint.migration/tools/migrate.php up
rm -rf "${VOL_DIR}/bitrix/cache/"* "${VOL_DIR}/bitrix/managed_cache/"* "${VOL_DIR}/bitrix/stack_cache/"*
docker compose exec -T redis redis-cli flushdb >/dev/null
EOF
fi

echo "==> [${TARGET}] Verifying HTTPS endpoint https://${DOMAIN}/"
HTTP_NOAUTH="$(curl -s -o /dev/null -w '%{http_code}' "https://${DOMAIN}/")"
echo "   HTTPS without Basic Auth: ${HTTP_NOAUTH} (expected 401)"
if [[ "${HTTP_NOAUTH}" != "401" ]]; then
  echo "ERROR: Expected 401 without Basic Auth, got ${HTTP_NOAUTH}" >&2
  exit 1
fi

if [[ -n "${AUTH_USER:-}" && -n "${AUTH_PASS:-}" ]]; then
  HTTP_AUTH="$(curl -s -u "${AUTH_USER}:${AUTH_PASS}" -o /dev/null -w '%{http_code}' "https://${DOMAIN}/")"
  echo "   HTTPS with Basic Auth: ${HTTP_AUTH} (expected 200)"
  if [[ "${HTTP_AUTH}" != "200" ]]; then
    echo "ERROR: Expected 200 with Basic Auth, got ${HTTP_AUTH}" >&2
    exit 1
  fi
fi

echo "==> [${TARGET}] Deploy completed successfully."
