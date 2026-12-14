<?php

date_default_timezone_set('Europe/Saratov');

$DBDebug = false;
$DBDebugToFile = false;

define('BX_FILE_PERMISSIONS', 0644);
define('BX_DIR_PERMISSIONS', 0755);
@umask(~(BX_FILE_PERMISSIONS | BX_DIR_PERMISSIONS) & 0777);

define('BX_DISABLE_INDEX_PAGE', true);

if (!(defined('CHK_EVENT') && CHK_EVENT === true))
{
    define('BX_CRONTAB_SUPPORT', true);
}

define('BX_TEMPORARY_FILES_DIRECTORY', '/opt/.bx_temp');

mb_internal_encoding('UTF-8');
