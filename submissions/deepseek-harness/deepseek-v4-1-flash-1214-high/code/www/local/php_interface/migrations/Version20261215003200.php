<?php

namespace Sprint\Migration;

class Version20261215003200 extends Version
{
    protected $author = 'bxmax';
    protected $description = 'Привязать шаблон laktochka к сайту s1';
    protected $moduleVersion = '6.0.6';

    public function up()
    {
        $helper = $this->getHelperManager();
        $result = $helper->Site()->setSiteTemplates('s1', [
            [
                'TEMPLATE' => 'laktochka',
                'CONDITION' => '',
            ],
        ]);
        if (!$result)
        {
            $this->outError('Не удалось привязать шаблон laktochka');

            return false;
        }

        return true;
    }

    public function down()
    {
        $helper = $this->getHelperManager();
        $helper->Site()->setSiteTemplates('s1', [
            [
                'TEMPLATE' => '.default',
                'CONDITION' => '',
            ],
        ]);

        return true;
    }
}
