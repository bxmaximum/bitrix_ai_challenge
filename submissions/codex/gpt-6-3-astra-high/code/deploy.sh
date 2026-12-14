#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
case "${1:-}" in
  bitrixenv) number=1; key=bxenv_key; root=/home/bitrix/www ;;
  docker) number=2; key=docker_key; root=/opt/www ;;
  *) echo "Usage: ./deploy.sh bitrixenv|docker" >&2; exit 2 ;;
esac
ip=$(awk -F'`' -v n="$number" '/^-[ ]+\*\*IP:/ && ++i==n {print $2}' DEV_SERVERS.md)
host=$(awk -F'`' -v n="$number" '/^-[ ]+\*\*Домен HTTPS/ && ++i==n {print $4}' DEV_SERVERS.md)
[[ $ip =~ ^[0-9.]+$ && $host =~ ^[a-z0-9.-]+\.sslip\.io$ && $host == *."${ip//./-}".sslip.io ]]
ssh_cmd=(ssh -i ".dev-ssh/$key" -o BatchMode=yes -o IdentitiesOnly=yes -o StrictHostKeyChecking=accept-new "root@$ip")
export COPYFILE_DISABLE=1
"${ssh_cmd[@]}" "test -s $root/bitrix/.settings.php && test -d $root/bitrix/modules/sprint.migration"
# Ship only the project's source directories. Keep uploads, kernel and server configuration.
tar --no-xattrs --exclude='.DS_Store' --exclude='.git' --exclude='.env*' -czf - -C www index.php robots.txt local/modules/bxmax.booking local/templates/lak local/php_interface/migrations |
  "${ssh_cmd[@]}" "set -e; cd $root; tar -xzf - --no-same-owner; chown bitrix:bitrix local local/{modules,templates,php_interface}; chown -R bitrix:bitrix index.php robots.txt local/{modules/bxmax.booking,templates/lak,php_interface/migrations}; chmod -R u=rwX,go=rX index.php robots.txt local/{modules/bxmax.booking,templates/lak,php_interface/migrations}"
tar --no-xattrs -czf - -C ops cron.php refresh.php |
  "${ssh_cmd[@]}" "set -e; cd $root; tar -xzf - -C bitrix/php_interface; chown bitrix:bitrix bitrix/php_interface/{cron,refresh}.php; chmod 640 bitrix/php_interface/{cron,refresh}.php"
"${ssh_cmd[@]}" "bash -se -- '$1' '$root' '$host'" <<'REMOTE'
set -euo pipefail
target=$1
root=$2
host=$3
if [[ $target == docker ]]; then
  cd /opt/env-docker
  run_php() { docker compose exec -T -u bitrix -w /opt/www php php "$@" </dev/null; }
else
  cd "$root"
  run_php() { runuser -u bitrix -- php "$@" </dev/null; }
fi
run_php bitrix/modules/sprint.migration/tools/migrate.php up
run_php bitrix/php_interface/refresh.php "$host"
run_php -r '$_SERVER["DOCUMENT_ROOT"]=getcwd(); define("NO_AGENT_CHECK",true); require "bitrix/modules/main/include/prolog_before.php";
if (!\Bitrix\Main\Loader::includeModule("bxmax.booking") || !\Bitrix\Main\Data\Cache::createCacheEngine() instanceof \Bitrix\Main\Data\CacheEngineRedis) exit(1);
echo "Redis OK, slots: ", \Bxmax\Booking\Model\SlotTable::getCount(), PHP_EOL;' 
if [[ $target == docker ]]; then
  docker compose restart php
  docker compose up -d cron
else
  systemctl reload httpd
fi
REMOTE
