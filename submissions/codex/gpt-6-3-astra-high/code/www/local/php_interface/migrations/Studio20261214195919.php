<?php
declare(strict_types=1);

namespace Sprint\Migration;

final class Studio20261214195919 extends Version
{
    protected $description = 'Лак&Точка. Каталог, шаблон и онлайн-запись';
    protected $moduleVersion = '6.0.6';

    public function up(): void
    {
        $helper = $this->getHelperManager()->Iblock();
        $helper->saveIblockType([
            'ID' => 'lak', 'SECTIONS' => 'N', 'IN_RSS' => 'N',
            'LANG' => ['ru' => ['NAME' => 'Студия'], 'en' => ['NAME' => 'Studio']],
        ]);
        $items = [
            'services' => [
                ['natural', 'Маникюр без покрытия', 'Подберём форму, обработаем кутикулу и отполируем ногти до мягкого блеска.', 4, 1400],
                ['gel', 'Гель-лак', 'Снимем старое покрытие, сделаем маникюр и нанесём тонкий слой цвета под кутикулу.', 17, 2300],
                ['french', 'Френч', 'Смешаем молочную базу под тон кожи. Толщину белой линии выберем вместе.', 8, 2700],
                ['strength', 'Укрепление гелем', 'Добавим прочности тонким ногтям и выровняем край. Однотонное покрытие входит в цену.', 9, 2600],
                ['design', 'Маникюр с дизайном', 'Нарисуем тонкие линии или добавим фольгу на два ногтя. Приносите фото идеи.', 14, 2800],
                ['spa', 'Спа для рук', 'Мягкий пилинг, тёплая маска в варежках и массаж кистей до запястья.', 1, 1200],
            ],
            'masters' => [
                ['anna', 'Анна Мирова', 'Короткие ногти, тонкий гель-лак', 43],
                ['rita', 'Рита Соколова', 'Укрепление и тонкий френч', 51],
                ['vera', 'Вера Лисина', 'Графика и ручная роспись', 55],
            ],
        ];
        foreach ($items as $code => $rows) {
            $id = $helper->saveIblock([
                'IBLOCK_TYPE_ID' => 'lak', 'CODE' => $code, 'API_CODE' => 'Lak' . ucfirst($code),
                'NAME' => $code === 'masters' ? 'Мастера' : 'Услуги', 'ACTIVE' => 'Y',
                'LID' => ['s1'], 'GROUP_ID' => [1 => 'X', 2 => 'R'], 'VERSION' => 2,
                'INDEX_ELEMENT' => 'N', 'INDEX_SECTION' => 'N',
            ]);
            $properties = ['PHOTO_ID' => 'Номер фотографии'];
            if ($code === 'services') {
                $properties['PRICE'] = 'Цена в рублях';
            }
            foreach ($properties as $key => $label) {
                $helper->saveProperty($id, [
                    'CODE' => $key, 'NAME' => $label, 'PROPERTY_TYPE' => 'N', 'MULTIPLE' => 'N',
                ]);
            }
            foreach ($rows as $i => $row) {
                [$slug, $name, $description, $photo] = $row;
                $props = ['PHOTO_ID' => $photo];
                if (isset($row[4])) {
                    $props['PRICE'] = $row[4];
                }
                $helper->saveElementByCode($id, [
                    'NAME' => $name, 'CODE' => $slug, 'ACTIVE' => 'Y', 'SORT' => 10 * ($i + 1),
                    'PREVIEW_TEXT' => $description, 'PREVIEW_TEXT_TYPE' => 'text',
                ], $props);
            }
        }
        // CSite also updates the template bindings and resets their cache.
        $site = new \CSite();
        $fields = ['NAME' => 'Лак&Точка', 'TEMPLATE' => [
            ['SORT' => 1, 'CONDITION' => '', 'TEMPLATE' => 'lak'],
        ]];
        if (!$site->Update('s1', $fields)) {
            throw new \RuntimeException($site->LAST_ERROR);
        }
        \CModule::CreateModuleObject('bxmax.booking')->DoInstall();
    }

    public function down(): void
    {
        throw new \RuntimeException('Студия содержит пользовательские данные. Автоматический откат отключён.');
    }
}
