<?php

declare(strict_types=1);

namespace Sprint\Migration;

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;
use Bxmax\Booking\Internals\Service\ScheduleGeneratorService;

class Version20261208131600 extends Version
{
    protected $author = 'bxmax';
    protected $description = 'Студия «Лак&Точка»: инфоблоки services и masters, шаблон laktochka, модуль bxmax.booking и расписание на 14 дней';
    protected $moduleVersion = '5.0.0';

    public function up(): void
    {
        $helper = $this->getHelperManager();

        $siteId = 's1';

        // 1. Тип инфоблока
        $helper->Iblock()->saveIblockType([
            'ID' => 'studio',
            'SECTIONS' => 'N',
            'EDIT_FILE_BEFORE' => '',
            'EDIT_FILE_AFTER' => '',
            'IN_RSS' => 'N',
            'SORT' => 100,
            'LANG' => [
                'ru' => [
                    'NAME' => 'Студия «Лак&Точка»',
                    'SECTION_NAME' => 'Разделы',
                    'ELEMENT_NAME' => 'Элементы',
                ],
                'en' => [
                    'NAME' => 'Lak&Tochka Studio',
                    'SECTION_NAME' => 'Sections',
                    'ELEMENT_NAME' => 'Elements',
                ],
            ],
        ]);

        // 2. Инфоблок «Услуги» (services)
        $servicesIblockId = $helper->Iblock()->saveIblock([
            'IBLOCK_TYPE_ID' => 'studio',
            'LID' => [$siteId],
            'CODE' => 'services',
            'API_CODE' => 'Services',
            'NAME' => 'Услуги',
            'ACTIVE' => 'Y',
            'SORT' => 100,
            'LIST_PAGE_URL' => '',
            'DETAIL_PAGE_URL' => '',
            'SECTION_PAGE_URL' => '',
            'INDEX_ELEMENT' => 'N',
            'INDEX_SECTION' => 'N',
            'VERSION' => 2,
            'GROUP_ID' => ['2' => 'R'],
        ]);

        $helper->Iblock()->saveProperty($servicesIblockId, [
            'NAME' => 'Цена (₽)',
            'ACTIVE' => 'Y',
            'SORT' => 100,
            'CODE' => 'PRICE',
            'PROPERTY_TYPE' => 'N',
            'IS_REQUIRED' => 'Y',
        ]);
        $helper->Iblock()->saveProperty($servicesIblockId, [
            'NAME' => 'Длительность (мин)',
            'ACTIVE' => 'Y',
            'SORT' => 200,
            'CODE' => 'DURATION',
            'PROPERTY_TYPE' => 'N',
            'IS_REQUIRED' => 'Y',
        ]);
        $helper->Iblock()->saveProperty($servicesIblockId, [
            'NAME' => 'Категория',
            'ACTIVE' => 'Y',
            'SORT' => 300,
            'CODE' => 'CATEGORY',
            'PROPERTY_TYPE' => 'S',
        ]);
        $helper->Iblock()->saveProperty($servicesIblockId, [
            'NAME' => 'Метка',
            'ACTIVE' => 'Y',
            'SORT' => 400,
            'CODE' => 'BADGE',
            'PROPERTY_TYPE' => 'S',
        ]);

        $servicesData = [
            [
                'XML_ID' => 'srv-combi-gel',
                'CODE' => 'kombi-manikyur-gel-lak',
                'NAME' => 'Комбинированный маникюр + гель-лак',
                'SORT' => 100,
                'PREVIEW_TEXT' => 'Деликатная обработка кутикулы, выравнивание тонкой бескислотной базой 11-Free и глянцевый топ.',
                'PROPS' => ['PRICE' => 2900, 'DURATION' => 90, 'CATEGORY' => 'Маникюр', 'BADGE' => 'Хит'],
            ],
            [
                'XML_ID' => 'srv-gel-strengthen',
                'CODE' => 'tonkoe-ukreplenie-gelem',
                'NAME' => 'Тонкое укрепление гелем + покрытие',
                'SORT' => 200,
                'PREVIEW_TEXT' => 'Невесомая архитектура твёрдым гелем для ослабленных и длинных ногтей с безупречным бликом.',
                'PROPS' => ['PRICE' => 3500, 'DURATION' => 100, 'CATEGORY' => 'Покрытие', 'BADGE' => 'Выбор студии'],
            ],
            [
                'XML_ID' => 'srv-japanese-eco',
                'CODE' => 'yaponskiy-eko-manikyur',
                'NAME' => 'Японский эко-маникюр P.Shine',
                'SORT' => 300,
                'PREVIEW_TEXT' => 'Минеральная паста и пчелиный воск для природного жемчужного блеска и восстановления пластины.',
                'PROPS' => ['PRICE' => 2400, 'DURATION' => 60, 'CATEGORY' => 'Уход', 'BADGE' => 'Эко-уход'],
            ],
            [
                'XML_ID' => 'srv-clean-manicure',
                'CODE' => 'chistyy-manikyur-bez-pokrytiya',
                'NAME' => 'Чистый маникюр без покрытия',
                'SORT' => 400,
                'PREVIEW_TEXT' => 'Бережный срез, идеальная форма, полировка пластины и питание кутикулы маслом сладкого миндаля.',
                'PROPS' => ['PRICE' => 1900, 'DURATION' => 60, 'CATEGORY' => 'Маникюр', 'BADGE' => ''],
            ],
            [
                'XML_ID' => 'srv-micro-french',
                'CODE' => 'mikro-french-i-vyravnivanie',
                'NAME' => 'Микро-френч и выравнивание',
                'SORT' => 500,
                'PREVIEW_TEXT' => 'Полупрозрачный камуфляж в тон кожи и тончайшая линия улыбки вручную без утолщения края.',
                'PROPS' => ['PRICE' => 3600, 'DURATION' => 105, 'CATEGORY' => 'Покрытие', 'BADGE' => 'Тренд'],
            ],
            [
                'XML_ID' => 'srv-smart-pedicure-gel',
                'CODE' => 'smart-pedikyur-gel-lak',
                'NAME' => 'Смарт-педикюр с покрытием гель-лак',
                'SORT' => 600,
                'PREVIEW_TEXT' => 'Атравматичная обработка стоп смарт-диском с молекулярным маслом и тонкое стойкое покрытие.',
                'PROPS' => ['PRICE' => 3900, 'DURATION' => 90, 'CATEGORY' => 'Педикюр', 'BADGE' => 'Хит'],
            ],
            [
                'XML_ID' => 'srv-smart-pedicure-clean',
                'CODE' => 'smart-pedikyur-bez-pokrytiya',
                'NAME' => 'Эстетический смарт-педикюр',
                'SORT' => 700,
                'PREVIEW_TEXT' => 'Деликатный уход за пальцами и стопами, шлифовка, кремовая маска и лёгкий массаж.',
                'PROPS' => ['PRICE' => 2800, 'DURATION' => 60, 'CATEGORY' => 'Педикюр', 'BADGE' => ''],
            ],
            [
                'XML_ID' => 'srv-hand-spa',
                'CODE' => 'spa-ritual-ruk',
                'NAME' => 'SPA-ритуал восстановления кожи рук',
                'SORT' => 800,
                'PREVIEW_TEXT' => 'Тёплая маска с церамидами, энзимный пилинг и расслабляющий массаж кистей с маслом ши.',
                'PROPS' => ['PRICE' => 1600, 'DURATION' => 45, 'CATEGORY' => 'Уход', 'BADGE' => 'Релакс'],
            ],
        ];

        foreach ($servicesData as $srv)
        {
            $helper->Iblock()->saveElementByXmlId($servicesIblockId, [
                'XML_ID' => $srv['XML_ID'],
                'CODE' => $srv['CODE'],
                'NAME' => $srv['NAME'],
                'ACTIVE' => 'Y',
                'SORT' => $srv['SORT'],
                'PREVIEW_TEXT' => $srv['PREVIEW_TEXT'],
                'PREVIEW_TEXT_TYPE' => 'text',
            ], $srv['PROPS']);
        }

        // 3. Инфоблок «Мастера» (masters)
        $mastersIblockId = $helper->Iblock()->saveIblock([
            'IBLOCK_TYPE_ID' => 'studio',
            'LID' => [$siteId],
            'CODE' => 'masters',
            'API_CODE' => 'Masters',
            'NAME' => 'Мастера',
            'ACTIVE' => 'Y',
            'SORT' => 200,
            'LIST_PAGE_URL' => '',
            'DETAIL_PAGE_URL' => '',
            'SECTION_PAGE_URL' => '',
            'INDEX_ELEMENT' => 'N',
            'INDEX_SECTION' => 'N',
            'VERSION' => 2,
            'GROUP_ID' => ['2' => 'R'],
        ]);

        $helper->Iblock()->saveProperty($mastersIblockId, [
            'NAME' => 'Специализация',
            'ACTIVE' => 'Y',
            'SORT' => 100,
            'CODE' => 'SPECIALIZATION',
            'PROPERTY_TYPE' => 'S',
            'IS_REQUIRED' => 'Y',
        ]);
        $helper->Iblock()->saveProperty($mastersIblockId, [
            'NAME' => 'Опыт',
            'ACTIVE' => 'Y',
            'SORT' => 200,
            'CODE' => 'EXPERIENCE',
            'PROPERTY_TYPE' => 'S',
        ]);

        $assetsDir = $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/migrations/assets';
        $mastersData = [
            [
                'XML_ID' => 'master-alina-sokolova',
                'CODE' => 'alina-sokolova',
                'NAME' => 'Алина Соколова',
                'SORT' => 100,
                'PREVIEW_TEXT' => 'Основательница студии. Работает с ослабленными ногтями, виртуозно делает чистый комби-срез и японский глянец P.Shine.',
                'PHOTO' => $assetsDir . '/master-1.jpg',
                'PROPS' => [
                    'SPECIALIZATION' => 'Топ-мастер · Японский уход и чистая архитектура',
                    'EXPERIENCE' => '8 лет опыта',
                ],
            ],
            [
                'XML_ID' => 'master-darya-mironova',
                'CODE' => 'darya-mironova',
                'NAME' => 'Дарья Миронова',
                'SORT' => 200,
                'PREVIEW_TEXT' => 'Мастер безупречного микро-френча и невесомого гелевого укрепления. Подбирает нюд точно под подтон кожи.',
                'PHOTO' => $assetsDir . '/master-2.jpg',
                'PROPS' => [
                    'SPECIALIZATION' => 'Старший мастер · Микро-френч и тонкий гель',
                    'EXPERIENCE' => '6 лет опыта',
                ],
            ],
            [
                'XML_ID' => 'master-ksenia-lebedeva',
                'CODE' => 'ksenia-lebedeva',
                'NAME' => 'Ксения Лебедева',
                'SORT' => 300,
                'PREVIEW_TEXT' => 'Специализируется на сдержанном минималистичном дизайне, тонких линиях и сложной коррекции формы.',
                'PHOTO' => $assetsDir . '/master-3.jpg',
                'PROPS' => [
                    'SPECIALIZATION' => 'Мастер · Минималистичный дизайн и коррекция',
                    'EXPERIENCE' => '5 лет опыта',
                ],
            ],
            [
                'XML_ID' => 'master-veronika-gromova',
                'CODE' => 'veronika-gromova',
                'NAME' => 'Вероника Громова',
                'SORT' => 400,
                'PREVIEW_TEXT' => 'Эстетический подолог: деликатный смарт-педикюр без боли, восстановление стоп и восстанавливающие SPA-ритуалы.',
                'PHOTO' => $assetsDir . '/master-4.jpg',
                'PROPS' => [
                    'SPECIALIZATION' => 'Подолог-эстетист · Смарт-педикюр и SPA',
                    'EXPERIENCE' => '7 лет опыта',
                ],
            ],
        ];

        foreach ($mastersData as $master)
        {
            $fields = [
                'XML_ID' => $master['XML_ID'],
                'CODE' => $master['CODE'],
                'NAME' => $master['NAME'],
                'ACTIVE' => 'Y',
                'SORT' => $master['SORT'],
                'PREVIEW_TEXT' => $master['PREVIEW_TEXT'],
                'PREVIEW_TEXT_TYPE' => 'text',
            ];
            if (is_file($master['PHOTO']))
            {
                $fileArray = \CFile::MakeFileArray($master['PHOTO']);
                if (is_array($fileArray))
                {
                    $fields['PREVIEW_PICTURE'] = $fileArray;
                }
            }

            $helper->Iblock()->saveElementByXmlId($mastersIblockId, $fields, $master['PROPS']);
        }

        // 4. Привязка шаблона сайта laktochka к s1
        $helper->Site()->setSiteTemplates($siteId, [
            [
                'TEMPLATE' => 'laktochka',
                'SORT' => 1,
                'CONDITION' => '',
            ],
        ]);

        // Обновим название сайта (не затирая SERVER_NAME/DOMAINS)
        $siteObj = new \CSite();
        $siteObj->Update($siteId, [
            'NAME' => 'Лак&Точка',
            'SITE_NAME' => 'Лак&Точка',
        ]);

        // 5. Установка модуля bxmax.booking и генерация расписания (14 дней, 10:00–20:00, шаг 60 мин)
        $installerFile = $_SERVER['DOCUMENT_ROOT'] . '/local/modules/bxmax.booking/install/index.php';
        if (is_file($installerFile))
        {
            require_once $installerFile;
            $installer = new \bxmax_booking();
            if (!ModuleManager::isModuleInstalled('bxmax.booking'))
            {
                $installer->InstallDB();
            }
            $installer->InstallFiles();
            $installer->InstallMailEvents();
        }

        if (Loader::includeModule('bxmax.booking'))
        {
            /** @var ScheduleGeneratorService $generator */
            $generator = ServiceLocator::getInstance()->get(ScheduleGeneratorService::class);
            $created = $generator->generateForAllMasters(14, 10, 20, 60);
            $this->outSuccess(sprintf('Создано слотов расписания: %d', $created));
        }
    }

    public function down(): void
    {
        $helper = $this->getHelperManager();

        $installerFile = $_SERVER['DOCUMENT_ROOT'] . '/local/modules/bxmax.booking/install/index.php';
        if (ModuleManager::isModuleInstalled('bxmax.booking') && is_file($installerFile))
        {
            require_once $installerFile;
            $installer = new \bxmax_booking();
            $installer->UnInstallMailEvents();
            $installer->UnInstallFiles();
            $installer->UnInstallDB(true);
        }

        $helper->Iblock()->deleteIblockIfExists('services', 'studio');
        $helper->Iblock()->deleteIblockIfExists('masters', 'studio');
        $helper->Iblock()->deleteIblockTypeIfExists('studio');
    }
}
