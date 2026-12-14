<?php
declare(strict_types=1);

use Bitrix\Main\{Application, Loader, ModuleManager};
use Bxmax\Booking\Model\{SlotTable, EntryTable};
use Bxmax\Booking\Service\{Booking, Studio};

class bxmax_booking extends CModule
{
    public $MODULE_ID = 'bxmax.booking';
    public $MODULE_NAME = 'Онлайн-запись в студию';
    public $MODULE_DESCRIPTION = 'Расписание мастеров и заявки клиентов';
    public $MODULE_GROUP_RIGHTS = 'Y';
    public $PARTNER_NAME = 'BXMax';
    public $PARTNER_URI = 'https://bxmax.ru';

    public function __construct()
    {
        require __DIR__ . '/version.php';
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
    }

    public function GetModuleRightList(): array
    {
        return [
            'reference_id' => ['D', 'R', 'W'],
            'reference' => ['Нет доступа', 'Просмотр', 'Управление записью'],
        ];
    }

    public function DoInstall(): void
    {
        Loader::requireModule('iblock');
        ModuleManager::registerModule($this->MODULE_ID);
        Loader::requireModule($this->MODULE_ID);
        $db = Application::getConnection();
        foreach ([SlotTable::class => ['MASTER_ID', 'STARTS_AT'], EntryTable::class => ['SLOT_ID']] as $table => $columns) {
            $name = $table::getTableName();
            if (!$db->isTableExists($name)) {
                $table::getEntity()->createDbTable();
            }
            $db->createIndex($name, 'ux_' . $name, $columns, null, 'UNIQUE');
        }
        $root = Application::getDocumentRoot();
        CopyDirFiles(__DIR__ . '/admin', $root . '/bitrix/admin', true, true);
        CopyDirFiles(__DIR__ . '/components', $root . '/local/components', true, true);
        if (!CEventType::GetList(['TYPE_ID' => Booking::EVENT])->Fetch()) {
            CEventType::Add([
                'EVENT_NAME' => Booking::EVENT, 'LID' => 'ru', 'NAME' => 'Новая запись в студию',
                'DESCRIPTION' => '#CLIENT#, #PHONE#, #SERVICE#, #MASTER#, #START#, #BOOKING_ID#',
            ]);
        }
        if (!CEventMessage::GetList('id', 'asc', ['TYPE_ID' => Booking::EVENT])->Fetch()) {
            $message = new CEventMessage();
            if (!$message->Add([
                'EVENT_NAME' => Booking::EVENT, 'LID' => ['s1'], 'ACTIVE' => 'Y',
                'EMAIL_FROM' => '#DEFAULT_EMAIL_FROM#', 'EMAIL_TO' => '#DEFAULT_EMAIL_FROM#',
                'SUBJECT' => 'Новая запись №#BOOKING_ID# на #START#', 'BODY_TYPE' => 'text',
                'MESSAGE' => "#CLIENT#, #PHONE#\n#START#\n#SERVICE#\nМастер — #MASTER#",
            ])) {
                throw new RuntimeException($message->LAST_ERROR);
            }
        }
        $agent = Studio::replenish();
        if (!CAgent::GetList([], ['MODULE_ID' => $this->MODULE_ID, 'NAME' => $agent])->Fetch()) {
            CAgent::AddAgent($agent, $this->MODULE_ID, 'N', 3600);
        }
    }

    public function DoUninstall(): void
    {
        Loader::requireModule($this->MODULE_ID);
        CAgent::RemoveModuleAgents($this->MODULE_ID);
        $rows = CEventMessage::GetList('id', 'asc', ['TYPE_ID' => Booking::EVENT]);
        while ($row = $rows->Fetch()) {
            if ($row['EVENT_NAME'] === Booking::EVENT) {
                CEventMessage::Delete($row['ID']);
            }
        }
        CEventType::Delete(Booking::EVENT);
        DeleteDirFiles(__DIR__ . '/admin', Application::getDocumentRoot() . '/bitrix/admin');
        DeleteDirFilesEx('/local/components/bxmax/booking');
        $db = Application::getConnection();
        foreach ([EntryTable::class, SlotTable::class] as $table) {
            if ($db->isTableExists($table::getTableName())) {
                $db->dropTable($table::getTableName());
            }
        }
        \Bitrix\Main\Config\Option::delete($this->MODULE_ID);
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }
}
