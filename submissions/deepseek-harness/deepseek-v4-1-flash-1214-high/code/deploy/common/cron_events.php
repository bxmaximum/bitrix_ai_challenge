<?php

$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 2);
$DOCUMENT_ROOT = $_SERVER['DOCUMENT_ROOT'];

define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('CHK_EVENT', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

@set_time_limit(0);
@ignore_user_abort(true);

CAgent::CheckAgents();

if (!defined('BX_CRONTAB_SUPPORT'))
{
    define('BX_CRONTAB_SUPPORT', true);
}
if (!defined('BX_CRONTAB'))
{
    define('BX_CRONTAB', true);
}

CEvent::CheckEvents();
CMain::FinalActions();
