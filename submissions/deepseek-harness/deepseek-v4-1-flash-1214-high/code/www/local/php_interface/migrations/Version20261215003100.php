<?php

namespace Sprint\Migration;

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Loader;
use Bxmax\Booking\Internals\Service\ScheduleService;

class Version20261215003100 extends Version
{
    protected $author = 'bxmax';
    protected $description = 'Создать инфоблоки services и masters и наполнить каталог';
    protected $moduleVersion = '6.0.6';

    public function up()
    {
        $helper = $this->getHelperManager();
        $helper->Iblock()->saveIblockType([
            'ID' => 'laktochka',
            'SECTIONS' => 'N',
            'IN_RSS' => 'N',
            'SORT' => 500,
            'LANG' => [
                'ru' => [
                    'NAME' => 'Лак&Точка',
                    'SECTION_NAME' => 'Разделы',
                    'ELEMENT_NAME' => 'Элементы',
                ],
            ],
        ]);

        $servicesId = $helper->Iblock()->saveIblock([
            'CODE' => 'services',
            'IBLOCK_TYPE_ID' => 'laktochka',
            'LID' => ['s1'],
            'NAME' => 'Услуги',
            'ACTIVE' => 'Y',
            'SORT' => 100,
            'INDEX_ELEMENT' => 'N',
            'INDEX_SECTION' => 'N',
        ]);
        $mastersId = $helper->Iblock()->saveIblock([
            'CODE' => 'masters',
            'IBLOCK_TYPE_ID' => 'laktochka',
            'LID' => ['s1'],
            'NAME' => 'Мастера',
            'ACTIVE' => 'Y',
            'SORT' => 110,
            'INDEX_ELEMENT' => 'N',
            'INDEX_SECTION' => 'N',
        ]);

        $helper->Iblock()->saveProperty($servicesId, [
            'CODE' => 'PRICE',
            'NAME' => 'Цена, ₽',
            'PROPERTY_TYPE' => 'N',
            'SORT' => 100,
            'MULTIPLE' => 'N',
            'IS_REQUIRED' => 'Y',
        ]);
        $helper->Iblock()->saveProperty($servicesId, [
            'CODE' => 'DURATION',
            'NAME' => 'Длительность, мин',
            'PROPERTY_TYPE' => 'N',
            'SORT' => 110,
            'MULTIPLE' => 'N',
            'IS_REQUIRED' => 'N',
        ]);
        $helper->Iblock()->saveProperty($mastersId, [
            'CODE' => 'SPECIALIZATION',
            'NAME' => 'Специализация',
            'PROPERTY_TYPE' => 'S',
            'SORT' => 100,
            'MULTIPLE' => 'N',
            'IS_REQUIRED' => 'Y',
        ]);
        $helper->Iblock()->saveProperty($mastersId, [
            'CODE' => 'EXPERIENCE',
            'NAME' => 'Опыт',
            'PROPERTY_TYPE' => 'S',
            'SORT' => 110,
            'MULTIPLE' => 'N',
            'IS_REQUIRED' => 'N',
        ]);

        $services = [
            [
                'XML_ID' => 'service-gel-manicure',
                'CODE' => 'gel-manicure',
                'NAME' => 'Маникюр с покрытием гель-лак',
                'SORT' => 100,
                'PREVIEW_TEXT' => 'Аппаратная или комбинированная обработка, форма и стойкое покрытие в один тон. Держится 3–4 недели.',
                'PRICE' => '2800',
                'DURATION' => '90',
                'IMAGE' => 'services/01.jpg',
            ],
            [
                'XML_ID' => 'service-classic-manicure',
                'CODE' => 'classic-manicure',
                'NAME' => 'Классический маникюр',
                'SORT' => 110,
                'PREVIEW_TEXT' => 'Аккуратная обрезная техника, питательный крем и лёгкий массаж кистей. Без покрытия или с лечебным лаком.',
                'PRICE' => '1600',
                'DURATION' => '60',
                'IMAGE' => 'services/02.jpg',
            ],
            [
                'XML_ID' => 'service-hardware-manicure',
                'CODE' => 'hardware-manicure',
                'NAME' => 'Аппаратный маникюр',
                'SORT' => 120,
                'PREVIEW_TEXT' => 'Бережная обработка кутикулы фрезой: подходит чувствительной коже и тем, кто хочет минимум инструмента.',
                'PRICE' => '2200',
                'DURATION' => '75',
                'IMAGE' => 'services/03.jpg',
            ],
            [
                'XML_ID' => 'service-design',
                'CODE' => 'nail-design',
                'NAME' => 'Дизайн и авторская роспись',
                'SORT' => 130,
                'PREVIEW_TEXT' => 'Градиент, френч, тонкие линии или ручная роспись. Придумаем эскиз вместе и перенесём его на ногти.',
                'PRICE' => '1500',
                'DURATION' => '45',
                'IMAGE' => 'services/04.jpg',
            ],
            [
                'XML_ID' => 'service-pedicure',
                'CODE' => 'pedicure',
                'NAME' => 'Педикюр с покрытием',
                'SORT' => 140,
                'PREVIEW_TEXT' => 'Обработка стоп и ногтей, уход за кожей и плотное покрытие гель-лаком. Всё в стерильной технике.',
                'PRICE' => '3500',
                'DURATION' => '120',
                'IMAGE' => 'services/05.jpg',
            ],
            [
                'XML_ID' => 'service-strengthening',
                'CODE' => 'nail-strengthening',
                'NAME' => 'Укрепление ногтей',
                'SORT' => 150,
                'PREVIEW_TEXT' => 'База-укрепление или акриловая пудра для слабых ногтей. Помогает отрастить длину без сколов.',
                'PRICE' => '1200',
                'DURATION' => '45',
                'IMAGE' => 'services/06.jpg',
            ],
            [
                'XML_ID' => 'service-removal',
                'CODE' => 'gel-removal',
                'NAME' => 'Снятие гель-лака',
                'SORT' => 160,
                'PREVIEW_TEXT' => 'Бережное снятие покрытия с последующим уходом: масло для кутикулы и защитный крем.',
                'PRICE' => '700',
                'DURATION' => '30',
                'IMAGE' => 'services/07.jpg',
            ],
            [
                'XML_ID' => 'service-spa-ritual',
                'CODE' => 'hand-spa',
                'NAME' => 'Спа-ритуал для рук',
                'SORT' => 170,
                'PREVIEW_TEXT' => 'Тёплая ванночка, скраб, маска и массаж кистей. Небольшой сеанс восстановления после долгой недели.',
                'PRICE' => '1100',
                'DURATION' => '40',
                'IMAGE' => 'services/08.jpg',
            ],
        ];

        foreach ($services as $service)
        {
            $image = $this->imagePath($service['IMAGE']);
            $fields = [
                'XML_ID' => $service['XML_ID'],
                'CODE' => $service['CODE'],
                'NAME' => $service['NAME'],
                'SORT' => $service['SORT'],
                'ACTIVE' => 'Y',
                'PREVIEW_TEXT' => $service['PREVIEW_TEXT'],
                'PREVIEW_TEXT_TYPE' => 'text',
                'DETAIL_TEXT' => $service['PREVIEW_TEXT'],
                'DETAIL_TEXT_TYPE' => 'text',
            ];
            if ($image !== null)
            {
                $fields['DETAIL_PICTURE'] = $image;
            }
            $helper->Iblock()->saveElementByXmlId($servicesId, $fields, [
                'PRICE' => $service['PRICE'],
                'DURATION' => $service['DURATION'],
            ]);
        }

        $masters = [
            [
                'XML_ID' => 'master-anna',
                'CODE' => 'anna-belova',
                'NAME' => 'Анна Белова',
                'SORT' => 100,
                'SPECIALIZATION' => 'Аппаратный маникюр · Нюд и френч',
                'EXPERIENCE' => '8 лет',
                'DETAIL_TEXT' => 'Любит чистые линии и спокойные оттенки. Внимательно относится к чувствительной кутикуле и всегда объясняет, как ухаживать за руками дома.',
                'IMAGE' => 'masters/01.jpg',
            ],
            [
                'XML_ID' => 'master-maria',
                'CODE' => 'maria-sokolova',
                'NAME' => 'Мария Соколова',
                'SORT' => 110,
                'SPECIALIZATION' => 'Сложный дизайн · Роспись',
                'EXPERIENCE' => '6 лет',
                'DETAIL_TEXT' => 'Художник по образованию, поэтому на ногтях у неё получаются тонкие веточки, геометрия и миниатюры. Не боится экспериментов, но всегда следит за читаемостью дизайна.',
                'IMAGE' => 'masters/02.jpg',
            ],
            [
                'XML_ID' => 'master-ekaterina',
                'CODE' => 'ekaterina-morozova',
                'NAME' => 'Екатерина Морозова',
                'SORT' => 120,
                'SPECIALIZATION' => 'Педикюр · Уходовые ритуалы',
                'EXPERIENCE' => '9 лет',
                'DETAIL_TEXT' => 'Работает бережно и без спешки, особенно с проблемными ногтями. Подбирает домашний уход и любит, когда клиент уходит с лёгкой походкой.',
                'IMAGE' => 'masters/03.jpg',
            ],
            [
                'XML_ID' => 'master-olga',
                'CODE' => 'olga-vetrova',
                'NAME' => 'Ольга Ветрова',
                'SORT' => 130,
                'SPECIALIZATION' => 'Гель-лак · Укрепление',
                'EXPERIENCE' => '5 лет',
                'DETAIL_TEXT' => 'Знает всё о стойкости покрытия и восстановлении слабых ногтей. Поможет выбрать базу под ваш образ жизни и не перегрузить пластину.',
                'IMAGE' => 'masters/04.jpg',
            ],
        ];

        foreach ($masters as $master)
        {
            $image = $this->imagePath($master['IMAGE']);
            $fields = [
                'XML_ID' => $master['XML_ID'],
                'CODE' => $master['CODE'],
                'NAME' => $master['NAME'],
                'SORT' => $master['SORT'],
                'ACTIVE' => 'Y',
                'PREVIEW_TEXT' => $master['SPECIALIZATION'],
                'PREVIEW_TEXT_TYPE' => 'text',
                'DETAIL_TEXT' => $master['DETAIL_TEXT'],
                'DETAIL_TEXT_TYPE' => 'text',
            ];
            if ($image !== null)
            {
                $fields['DETAIL_PICTURE'] = $image;
            }
            $helper->Iblock()->saveElementByXmlId($mastersId, $fields, [
                'SPECIALIZATION' => $master['SPECIALIZATION'],
                'EXPERIENCE' => $master['EXPERIENCE'],
            ]);
        }

        if (Loader::includeModule('bxmax.booking'))
        {
            ServiceLocator::getInstance()->get(ScheduleService::class)->ensureUpcoming();
        }
        else
        {
            $this->outError('Модуль bxmax.booking не установлен — расписание не создано');

            return false;
        }

        $this->outNotice('Инфоблоки услуг и мастеров наполнены, расписание создано');

        return true;
    }

    public function down()
    {
        $helper = $this->getHelperManager();
        $helper->Iblock()->deleteIblockIfExists('services', 'laktochka');
        $helper->Iblock()->deleteIblockIfExists('masters', 'laktochka');
        $helper->Iblock()->deleteIblockTypeIfExists('laktochka');

        return true;
    }

    private function imagePath(string $relativePath): ?array
    {
        $absolutePath = $_SERVER['DOCUMENT_ROOT']
            . '/local/templates/laktochka/assets/images/'
            . $relativePath;
        if (!is_file($absolutePath))
        {
            return null;
        }

        return \CFile::MakeFileArray($absolutePath);
    }
}
