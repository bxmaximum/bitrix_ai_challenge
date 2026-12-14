<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bxmax\Booking\Internals\Service\ScheduleService;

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
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('BXMAX_BOOKING_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('BXMAX_BOOKING_MODULE_DESCRIPTION');
        $this->PARTNER_NAME = Loc::getMessage('BXMAX_BOOKING_PARTNER_NAME');
        $this->PARTNER_URI = Loc::getMessage('BXMAX_BOOKING_PARTNER_URI');
    }

    public function DoInstall(): bool
    {
        if (!$this->isAdmin())
        {
            return false;
        }

        if (!$this->InstallDB())
        {
            return false;
        }

        $this->InstallFiles();
        $this->InstallMail();
        $this->InstallSchedule();

        return true;
    }

    public function DoUninstall(): bool
    {
        if (!$this->isAdmin())
        {
            return false;
        }

        $this->UnInstallFiles();
        $this->UnInstallMail();

        return $this->UnInstallDB();
    }

    public function InstallDB(): bool
    {
        $result = $this->installMigrations();
        if (!$result->isSuccess())
        {
            $this->setError(implode('<br>', $result->getErrorMessages()));

            return false;
        }

        ModuleManager::registerModule($this->MODULE_ID);
        Option::set($this->MODULE_ID, 'GROUP_DEFAULT_RIGHT', 'D');

        return true;
    }

    public function UnInstallDB(): bool
    {
        $result = $this->uninstallMigrations(true);
        if (!$result->isSuccess())
        {
            $this->setError(implode('<br>', $result->getErrorMessages()));

            return false;
        }

        Option::delete($this->MODULE_ID);
        ModuleManager::unRegisterModule($this->MODULE_ID);

        return true;
    }

    public function InstallFiles(): void
    {
        CopyDirFiles(
            __DIR__ . '/admin',
            $_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin',
            true,
            true
        );
        CopyDirFiles(
            __DIR__ . '/components',
            $_SERVER['DOCUMENT_ROOT'] . '/local/components',
            true,
            true
        );
    }

    public function UnInstallFiles(): void
    {
        DeleteDirFiles(
            __DIR__ . '/admin',
            $_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin'
        );
        DeleteDirFilesEx('/local/components/bxmax/booking.form');
    }

    public function GetModuleRightList(): array
    {
        return [
            'reference_id' => ['D', 'R', 'W'],
            'reference' => [
                '[D] нет доступа',
                '[R] просмотр',
                '[W] полный доступ',
            ],
        ];
    }

    private function InstallMail(): void
    {
        $eventType = CEventType::GetList(['EVENT_NAME' => 'BXMAX_BOOKING_NEW'])->Fetch();
        if (!$eventType)
        {
            CEventType::Add([
                'LID' => 'ru',
                'EVENT_NAME' => 'BXMAX_BOOKING_NEW',
                'NAME' => 'Новая запись в студию «Лак&Точка»',
                'DESCRIPTION' => 'Уведомление администратора о новой заявке через онлайн-запись.',
            ]);
        }

        $message = CEventMessage::GetList(
            'id',
            'asc',
            ['EVENT_NAME' => 'BXMAX_BOOKING_NEW']
        )->Fetch();
        if (!$message)
        {
            $eventMessage = new CEventMessage();
            $eventMessage->Add([
                'ACTIVE' => 'Y',
                'EVENT_NAME' => 'BXMAX_BOOKING_NEW',
                'LID' => ['s1'],
                'EMAIL_FROM' => '#EMAIL_FROM#',
                'EMAIL_TO' => '#ADMIN_EMAIL#',
                'SUBJECT' => 'Новая запись: #SERVICE# — #SLOT_START#',
                'BODY_TYPE' => 'html',
                'MESSAGE' => <<<'HTML'
<p>Новая заявка на запись в студию «Лак&Точка».</p>
<ul>
    <li>Номер заявки: #BOOKING_ID#</li>
    <li>Услуга: #HTML_SERVICE#</li>
    <li>Мастер: #HTML_MASTER#</li>
    <li>Дата и время: #SLOT_START# — #SLOT_END#</li>
    <li>Имя: #HTML_NAME#</li>
    <li>Телефон: #HTML_PHONE#</li>
    <li>Согласие на обработку персональных данных: #CONSENT_AT#</li>
</ul>
HTML,
            ]);
        }
    }

    private function UnInstallMail(): void
    {
        $messages = CEventMessage::GetList(
            'id',
            'asc',
            ['EVENT_NAME' => 'BXMAX_BOOKING_NEW']
        );
        while ($message = $messages->Fetch())
        {
            CEventMessage::Delete((int)$message['ID']);
        }

        CEventType::Delete(['EVENT_NAME' => 'BXMAX_BOOKING_NEW']);
    }

    private function InstallSchedule(): void
    {
        if (!Loader::includeModule($this->MODULE_ID))
        {
            return;
        }

        try
        {
            ServiceLocator::getInstance()->get(ScheduleService::class)->ensureUpcoming();
        }
        catch (\Throwable $exception)
        {
            error_log('[bxmax.booking] schedule install skipped: ' . $exception->getMessage());
        }
    }

    private function isAdmin(): bool
    {
        return isset($GLOBALS['USER']) && $GLOBALS['USER'] instanceof CUser && $GLOBALS['USER']->IsAdmin();
    }

    private function setError(string $message): void
    {
        if (isset($GLOBALS['APPLICATION']))
        {
            $GLOBALS['APPLICATION']->ThrowException($message);
        }
    }
}
