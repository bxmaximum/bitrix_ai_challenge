<?php

namespace Sprint\Migration;

use Bitrix\Main\ModuleManager;

class Version20261215003000 extends Version
{
    protected $author = 'bxmax';
    protected $description = 'Установить модуль bxmax.booking';
    protected $moduleVersion = '6.0.6';

    public function up()
    {
        if (ModuleManager::isModuleInstalled('bxmax.booking'))
        {
            $this->outNotice('Модуль bxmax.booking уже установлен');

            return true;
        }

        require_once $_SERVER['DOCUMENT_ROOT'] . '/local/modules/bxmax.booking/install/index.php';
        $module = new \bxmax_booking();
        if (!$module->DoInstall())
        {
            $this->outError('Не удалось установить модуль bxmax.booking');

            return false;
        }

        $this->outNotice('Модуль bxmax.booking установлен');

        return true;
    }

    public function down()
    {
        if (!ModuleManager::isModuleInstalled('bxmax.booking'))
        {
            return true;
        }

        require_once $_SERVER['DOCUMENT_ROOT'] . '/local/modules/bxmax.booking/install/index.php';
        $module = new \bxmax_booking();
        if (!$module->DoUninstall())
        {
            $this->outError('Не удалось удалить модуль bxmax.booking');

            return false;
        }

        return true;
    }
}
