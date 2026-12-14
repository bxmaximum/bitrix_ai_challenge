#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

TARGET="${1:-}"
if [[ "$TARGET" != "bitrixenv" && "$TARGET" != "docker" ]]; then
    echo "Usage: ./deploy.sh bitrixenv|docker" >&2
    exit 2
fi

SSH_KNOWN_HOSTS="${SSH_KNOWN_HOSTS_FILE:-/dev/null}"
SSH_OPTIONS=(
    -o IdentitiesOnly=yes
    -o StrictHostKeyChecking=accept-new
    -o "UserKnownHostsFile=${SSH_KNOWN_HOSTS}"
)

if [[ "$TARGET" == "bitrixenv" ]]; then
    SSH_HOST="${BXENV_HOST:-62.113.96.124}"
    SSH_USER="${BXENV_USER:-root}"
    SSH_KEY="${BXENV_KEY:-.dev-ssh/bxenv_key}"
    DOCROOT="/home/bitrix/www"
    DOMAIN="${BXENV_DOMAIN:-deepseek-harness-deepseek-v4-1-bxenv.62-113-96-124.sslip.io}"
else
    SSH_HOST="${DOCKER_HOST:-5.35.84.237}"
    SSH_USER="${DOCKER_USER:-root}"
    SSH_KEY="${DOCKER_KEY:-.dev-ssh/docker_key}"
    DOCKER_DIR="${DOCKER_DIR:-/opt/bitrix-docker}"
    DOMAIN="${DOCKER_DOMAIN:-deepseek-harness-deepseek-v4-1-docker.5-35-84-237.sslip.io}"
fi

SSH_KEY_ABS="$ROOT/${SSH_KEY#./}"
if [[ ! -f "$SSH_KEY_ABS" ]]; then
    echo "SSH key not found: $SSH_KEY_ABS" >&2
    exit 1
fi

ssh_run() {
    ssh "${SSH_OPTIONS[@]}" -i "$SSH_KEY_ABS" "${SSH_USER}@${SSH_HOST}" "$@"
}

RSYNC_SSH="ssh -o IdentitiesOnly=yes -o StrictHostKeyChecking=accept-new -o UserKnownHostsFile=${SSH_KNOWN_HOSTS} -i ${SSH_KEY_ABS}"

put_file() {
    local source="$1"
    local destination="$2"
    local mode="${3:-644}"
    ssh_run "mkdir -p '$(dirname "$destination")' && cat > '${destination}' && chmod ${mode} '${destination}'" < "$source"
}

if [[ "$TARGET" == "docker" ]]; then
    DOCROOT="$(ssh_run "docker volume inspect -f '{{ .Mountpoint }}' bxmax_www_data")"
    if [[ -z "$DOCROOT" ]]; then
        echo "Cannot resolve bxmax_www_data volume mountpoint" >&2
        exit 1
    fi
fi

echo "==> Syncing code to ${SSH_HOST}:${DOCROOT}"
rsync -az --delete \
    --exclude 'bitrix/.settings.php' \
    --exclude 'bitrix/.settings_extra.php' \
    --exclude 'local/.settings.php' \
    --exclude 'local/.settings_extra.php' \
    --exclude 'bitrix/php_interface/dbconn.php' \
    --exclude 'local/php_interface/dbconn.php' \
    --exclude 'bitrix/cache/' \
    --exclude 'bitrix/managed_cache/' \
    --exclude 'bitrix/stack_cache/' \
    --exclude 'bitrix/tmp/' \
    --exclude '.well-known/' \
    --exclude 'upload/' \
    -e "$RSYNC_SSH" \
    "$ROOT/www/" "${SSH_USER}@${SSH_HOST}:${DOCROOT}/"

ssh_run "mkdir -p '${DOCROOT}/upload'"
rsync -az --exclude '.well-known/' \
    -e "$RSYNC_SSH" \
    "$ROOT/www/upload/" "${SSH_USER}@${SSH_HOST}:${DOCROOT}/upload/"

echo "==> Installing deploy-specific runtime files"
if [[ "$TARGET" == "bitrixenv" ]]; then
    put_file "$ROOT/deploy/bitrixenv/dbconn.php" "${DOCROOT}/local/php_interface/dbconn.php" 600
    put_file "$ROOT/deploy/bitrixenv/settings_extra.php" "${DOCROOT}/local/.settings_extra.php" 600
    put_file "$ROOT/deploy/common/cron_events.php" "${DOCROOT}/local/php_interface/cron_events.php" 644
    put_file "$ROOT/deploy/bitrixenv/cron.d" "/etc/cron.d/laktochka-bitrix" 644

    echo "==> Fixing file ownership and permissions"
    ssh_run "chown -R bitrix:bitrix '${DOCROOT}' && find '${DOCROOT}' -type d -exec chmod 755 {} + && find '${DOCROOT}' -type f -exec chmod 644 {} + && chmod 600 '${DOCROOT}/bitrix/.settings.php' '${DOCROOT}/local/.settings_extra.php' '${DOCROOT}/local/php_interface/dbconn.php'"

    echo "==> Running sprint.migration"
    ssh_run "su -s /bin/bash bitrix -c 'cd ${DOCROOT} && /usr/bin/php bitrix/modules/sprint.migration/tools/migrate.php up'"

    echo "==> Applying runtime settings and ensuring schedule"
    put_file "$ROOT/deploy/common/ensure_runtime.php" "/tmp/laktochka_ensure_runtime.php" 644
    ssh_run "su -s /bin/bash bitrix -c 'BXMAX_DOCROOT=${DOCROOT} BXMAX_DOMAIN=${DOMAIN} /usr/bin/php /tmp/laktochka_ensure_runtime.php'"
    ssh_run "rm -f /tmp/laktochka_ensure_runtime.php"

    echo "==> Clearing file cache and Redis"
    ssh_run "rm -rf '${DOCROOT}/bitrix/cache/'* '${DOCROOT}/bitrix/managed_cache/'* '${DOCROOT}/bitrix/stack_cache/'*; redis-cli FLUSHALL >/dev/null 2>&1 || true"
else
    put_file "$ROOT/deploy/docker/dbconn.php" "${DOCROOT}/local/php_interface/dbconn.php" 600
    put_file "$ROOT/deploy/docker/settings_extra.php" "${DOCROOT}/local/.settings_extra.php" 600
    put_file "$ROOT/deploy/common/cron_events.php" "${DOCROOT}/local/php_interface/cron_events.php" 644
    put_file "$ROOT/deploy/docker/cron_1min_laktochka" "${DOCKER_DIR}/cron/1min/laktochka_agents" 755

    echo "==> Fixing file ownership and permissions in container"
    BITRIX_UID_GID="$(ssh_run "cd '${DOCKER_DIR}' && docker compose exec -T --user=bitrix php sh -c 'echo \$(id -u):\$(id -g)'")"
    BXTEMP_DIR="$(ssh_run "docker volume inspect -f '{{ .Mountpoint }}' bxmax_bxtemp_data 2>/dev/null || true")"
    ssh_run "chown -R '${BITRIX_UID_GID}' '${DOCROOT}' ${BXTEMP_DIR:+\"${BXTEMP_DIR}\"} && find '${DOCROOT}' -type d -exec chmod 755 {} + && find '${DOCROOT}' -type f -exec chmod 644 {} + && chmod 600 '${DOCROOT}/bitrix/.settings.php' '${DOCROOT}/local/.settings_extra.php' '${DOCROOT}/local/php_interface/dbconn.php'"

    echo "==> Running sprint.migration in php container"
    ssh_run "cd '${DOCKER_DIR}' && docker compose exec -T --user=bitrix php sh -c 'cd /opt/www && php bitrix/modules/sprint.migration/tools/migrate.php up'"

    echo "==> Applying runtime settings and ensuring schedule"
    ssh_run "cd '${DOCKER_DIR}' && docker compose exec -T --user=bitrix -e BXMAX_DOCROOT=/opt/www -e BXMAX_DOMAIN=${DOMAIN} php sh -c 'cat > /tmp/laktochka_ensure_runtime.php && php /tmp/laktochka_ensure_runtime.php; rc=\$?; rm -f /tmp/laktochka_ensure_runtime.php; exit \$rc'" < "$ROOT/deploy/common/ensure_runtime.php"

    echo "==> Clearing file cache and Redis"
    ssh_run "cd '${DOCKER_DIR}' && docker compose exec -T --user=bitrix php sh -c 'rm -rf /opt/www/bitrix/cache/* /opt/www/bitrix/managed_cache/* /opt/www/bitrix/stack_cache/*' && docker compose exec -T redis redis-cli FLUSHALL >/dev/null 2>&1 || true"
fi

echo "==> Checking HTTPS endpoint"
if [[ -n "${BASIC_AUTH:-}" ]]; then
    EXPECTED=200
    AUTH_ARGS=(-u "$BASIC_AUTH")
else
    EXPECTED=401
    AUTH_ARGS=()
fi
HTTP_CODE="$(curl -s -o /dev/null -w '%{http_code}' --max-time 30 "${AUTH_ARGS[@]}" "https://${DOMAIN}/" || true)"
echo "    https://${DOMAIN}/ -> ${HTTP_CODE} (expected ${EXPECTED})"
if [[ "$HTTP_CODE" != "$EXPECTED" ]]; then
    echo "Deploy check failed" >&2
    exit 1
fi

echo "Deploy to ${TARGET} completed"
