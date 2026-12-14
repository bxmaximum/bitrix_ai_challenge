<?php
declare(strict_types=1);

use Bitrix\Main\{Application, Loader};
use Bitrix\Main\Config\Option;
use Bxmax\Booking\Service\Studio;

if (PHP_SAPI !== 'cli' || empty($argv[1])) {
    exit(1);
}
$_SERVER['DOCUMENT_ROOT'] = getcwd();
$_SERVER['HTTP_HOST'] = $argv[1];
define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_CHECK', true);
define('NOT_CHECK_PERMISSIONS', true);
require 'bitrix/modules/main/include/prolog_before.php';
Loader::requireModule('bxmax.booking');
Option::set('main', 'server_name', $argv[1]);
Option::set('main', 'check_agents', 'N');
Option::set('main', 'agents_use_crontab', 'N');
Option::set('main', 'email_from', 'studio@lak.example');
$site = new CSite();
$fields = ['SERVER_NAME' => $argv[1], 'EMAIL' => 'studio@lak.example'];
if (!$site->Update('s1', $fields)) {
    throw new RuntimeException('Site update failed');
}
$base = 'local/modules/bxmax.booking/install/';
CopyDirFiles($base . 'admin', 'bitrix/admin', true, true);
CopyDirFiles($base . 'components', 'local/components', true, true);
Studio::replenish();
BXClearCache(true);
Application::getInstance()->getManagedCache()->cleanAll();
echo 'Studio ready, PHP ', PHP_VERSION, PHP_EOL;
