<?php

date_default_timezone_set('Europe/Saratov');

// OMUT_COMPOSER_AUTOLOAD — portable Composer vendor (site root)
$omutAutoloadCandidates = array(
    dirname(__DIR__, 3) . '/vendor/autoload.php', // layout B: www/local/php_interface
    dirname(__DIR__, 2) . '/vendor/autoload.php', // legacy flat
);
foreach ($omutAutoloadCandidates as $omutAutoload) {
    if (is_file($omutAutoload)) {
        require_once $omutAutoload;
        break;
    }
}

if (!function_exists('custom_mail')) {
    /**
     * Dev/stage mail interceptor: mail events are stored in a log outside the docroot
     * instead of being delivered to arbitrary addresses. Returns true so that the
     * b_event queue is processed without 500 errors.
     */
    function custom_mail($to, $subject, $message, $additionalHeaders = '', $additionalParameters = '', $context = null)
    {
        $logFile = getenv('BXMAX_MAIL_LOG');
        if (!$logFile) {
            if (is_dir('/opt/.bx_temp') && is_writable('/opt/.bx_temp')) {
                $logFile = '/opt/.bx_temp/mail.log';
            } elseif (is_dir('/home/bitrix') && is_writable('/home/bitrix')) {
                $logFile = '/home/bitrix/mail.log';
            } else {
                $logFile = rtrim(sys_get_temp_dir(), '/') . '/bxmax_mail.log';
            }
        }

        $entry = '[' . date('c') . ']' . "\n"
            . 'To: ' . (string)$to . "\n"
            . 'Subject: ' . (string)$subject . "\n"
            . (string)$message . "\n"
            . str_repeat('-', 60) . "\n";
        @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);

        return true;
    }
}
