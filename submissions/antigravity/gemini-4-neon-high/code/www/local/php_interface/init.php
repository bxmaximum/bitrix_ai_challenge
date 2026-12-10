<?php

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

// Dev-stand local mail capture outside docroot (activated only when marker path exists)
$bxDevMailLog = null;
if (is_file('/etc/bx_dev_mail_log')) {
    $bxDevMailLog = trim((string)file_get_contents('/etc/bx_dev_mail_log'));
} elseif (is_file('/opt/.bx_temp/.dev_mail_log')) {
    $bxDevMailLog = '/opt/.bx_temp/mail.log';
}

if ($bxDevMailLog !== null && $bxDevMailLog !== '' && !function_exists('custom_mail')) {
    define('BX_DEV_MAIL_LOG_PATH', $bxDevMailLog);
    function custom_mail($to, $subject, $message, $additional_headers = '', $additional_parameters = ''): bool
    {
        $entry = sprintf(
            "[%s] TO: %s | SUBJECT: %s\nHEADERS: %s\n%s\n%s\n",
            date('c'),
            (string)$to,
            (string)$subject,
            trim((string)$additional_headers),
            trim((string)$message),
            str_repeat('-', 60)
        );
        return file_put_contents(BX_DEV_MAIL_LOG_PATH, $entry, FILE_APPEND | LOCK_EX) !== false;
    }
}
