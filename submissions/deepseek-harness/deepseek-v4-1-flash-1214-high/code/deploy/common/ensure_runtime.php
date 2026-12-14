<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Loader;
use Bitrix\Main\SiteTable;

$_SERVER['DOCUMENT_ROOT'] = getenv('BXMAX_DOCROOT') ?: getcwd();
$domain = (string)(getenv('BXMAX_DOMAIN') ?: '');

define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

Option::set('main', 'agents_use_crontab', 'N');
Option::set('main', 'check_agents', 'N');
Option::delete('socialservices', ['name' => 'bitrix24net_domain']);
Option::set('main', 'email_from', 'noreply@laktochka.ru');

if ($domain !== '')
{
    Option::set('main', 'server_name', $domain);
    SiteTable::update('s1', [
        'SERVER_NAME' => $domain,
        'SITE_NAME' => 'Лак&Точка',
        'EMAIL' => 'admin@laktochka.ru',
    ]);
}

if (Loader::includeModule('bxmax.booking'))
{
    try
    {
        ServiceLocator::getInstance()
            ->get(\Bxmax\Booking\Internals\Service\ScheduleService::class)
            ->ensureUpcoming();
    }
    catch (\Throwable $exception)
    {
        error_log('[bxmax.booking] schedule ensure failed: ' . $exception->getMessage());
    }
}
