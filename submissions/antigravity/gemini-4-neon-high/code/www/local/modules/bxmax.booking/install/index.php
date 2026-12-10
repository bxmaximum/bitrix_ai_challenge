<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\SiteTable;

Loc::loadMessages(__FILE__);

class bxmax_booking extends CModule
{
    public $MODULE_ID = 'bxmax.booking';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;
    public $MODULE_GROUP_RIGHTS = 'Y';

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'] ?? '1.0.0';
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'] ?? '2026-12-08 12:00:00';
        $this->MODULE_NAME = Loc::getMessage('BXMAX_BOOKING_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('BXMAX_BOOKING_MODULE_DESCRIPTION');
        $this->PARTNER_NAME = 'Лак&Точка / BXMax';
        $this->PARTNER_URI = 'https://bxmax.ru';
    }

    public function GetModuleRightList(): array
    {
        return [
            'reference_id' => ['D', 'R', 'W'],
            'reference' => [
                '[D] ' . Loc::getMessage('BXMAX_BOOKING_RIGHT_D'),
                '[R] ' . Loc::getMessage('BXMAX_BOOKING_RIGHT_R'),
                '[W] ' . Loc::getMessage('BXMAX_BOOKING_RIGHT_W'),
            ],
        ];
    }

    public function DoInstall(): void
    {
        global $APPLICATION, $USER;

        if (!$USER->IsAdmin())
        {
            return;
        }

        if ($this->InstallDB())
        {
            $this->InstallFiles();
            $this->InstallMailEvents();
        }
    }

    public function DoUninstall(): void
    {
        global $USER;

        if (!$USER->IsAdmin())
        {
            return;
        }

        $this->UnInstallMailEvents();
        $this->UnInstallFiles();
        $this->UnInstallDB(true);
    }

    public function InstallDB(): bool
    {
        global $APPLICATION;

        try
        {
            $result = $this->installMigrations();
            if (!$result->isSuccess())
            {
                $APPLICATION->ThrowException(implode('<br>', $result->getErrorMessages()));

                return false;
            }
        }
        catch (\Throwable $exception)
        {
            $APPLICATION->ThrowException($exception->getMessage());

            return false;
        }

        ModuleManager::registerModule($this->MODULE_ID);

        return true;
    }

    public function UnInstallDB(bool $dropTables = true): bool
    {
        global $APPLICATION;

        try
        {
            $result = $this->uninstallMigrations($dropTables);
            if (!$result->isSuccess())
            {
                $APPLICATION->ThrowException(implode('<br>', $result->getErrorMessages()));

                return false;
            }
        }
        catch (\Throwable $exception)
        {
            $APPLICATION->ThrowException($exception->getMessage());

            return false;
        }

        Option::delete($this->MODULE_ID);
        ModuleManager::unRegisterModule($this->MODULE_ID);

        return true;
    }

    public function InstallFiles(): bool
    {
        $docRoot = $_SERVER['DOCUMENT_ROOT'];
        CopyDirFiles(__DIR__ . '/admin', $docRoot . '/bitrix/admin', true, true);
        if (is_dir(__DIR__ . '/components'))
        {
            CopyDirFiles(__DIR__ . '/components', $docRoot . '/local/components', true, true);
        }

        return true;
    }

    public function UnInstallFiles(): bool
    {
        $docRoot = $_SERVER['DOCUMENT_ROOT'];
        DeleteDirFiles(__DIR__ . '/admin', $docRoot . '/bitrix/admin');
        if (is_dir($docRoot . '/local/components/bxmax/booking.form'))
        {
            DeleteDirFilesEx('/local/components/bxmax/booking.form');
        }

        return true;
    }

    public function InstallMailEvents(): void
    {
        $eventName = 'BXMAX_BOOKING_NEW';

        $existingType = CEventType::GetByID($eventName, 'ru')->Fetch();
        if (!$existingType)
        {
            CEventType::Add([
                'LID' => 'ru',
                'EVENT_NAME' => $eventName,
                'NAME' => 'Новая онлайн-запись в студию «Лак&Точка»',
                'DESCRIPTION' => implode("\n", [
                    '#EMAIL_TO# — E-mail администратора',
                    '#BOOKING_ID# — Номер заявки',
                    '#MASTER_NAME# — Мастер',
                    '#SERVICE_NAME# — Услуга',
                    '#SERVICE_PRICE# — Стоимость',
                    '#SLOT_DATETIME# — Дата и время слота',
                    '#CLIENT_NAME# — Имя клиента',
                    '#CLIENT_PHONE# — Телефон клиента',
                    '#CONSENT_AT# — Время согласия на обработку ПДн',
                ]),
            ]);
        }

        $siteIds = [];
        $sites = SiteTable::query()->setSelect(['LID'])->where('ACTIVE', 'Y')->fetchAll();
        foreach ($sites as $site)
        {
            $siteIds[] = (string)$site['LID'];
        }
        if ($siteIds === [])
        {
            $siteIds = ['s1'];
        }

        $existingMsg = CEventMessage::GetList('id', 'asc', ['TYPE_ID' => $eventName])->Fetch();
        if (!$existingMsg)
        {
            $message = new CEventMessage();
            $message->Add([
                'EVENT_NAME' => $eventName,
                'LID' => $siteIds,
                'ACTIVE' => 'Y',
                'EMAIL_FROM' => '#DEFAULT_EMAIL_FROM#',
                'EMAIL_TO' => '#EMAIL_TO#',
                'SUBJECT' => '#SITE_NAME#: новая запись ##BOOKING_ID# — #SERVICE_NAME#',
                'BODY_TYPE' => 'html',
                'MESSAGE' => '<p>Поступила новая онлайн-запись в студию «Лак&amp;Точка».</p>'
                    . '<ul>'
                    . '<li><strong>Номер заявки:</strong> ##HTML_BOOKING_ID#</li>'
                    . '<li><strong>Услуга:</strong> #HTML_SERVICE_NAME# (#HTML_SERVICE_PRICE#)</li>'
                    . '<li><strong>Мастер:</strong> #HTML_MASTER_NAME#</li>'
                    . '<li><strong>Дата и время:</strong> #HTML_SLOT_DATETIME#</li>'
                    . '<li><strong>Клиент:</strong> #HTML_CLIENT_NAME#</li>'
                    . '<li><strong>Телефон:</strong> #HTML_CLIENT_PHONE#</li>'
                    . '<li><strong>Согласие на обработку ПДн:</strong> #HTML_CONSENT_AT#</li>'
                    . '</ul>',
            ]);
        }
    }

    public function UnInstallMailEvents(): void
    {
        $eventName = 'BXMAX_BOOKING_NEW';

        $rs = CEventMessage::GetList('id', 'asc', ['TYPE_ID' => $eventName]);
        while ($row = $rs->Fetch())
        {
            CEventMessage::Delete((int)$row['ID']);
        }

        CEventType::Delete($eventName);
    }
}
