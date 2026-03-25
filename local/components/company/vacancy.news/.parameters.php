<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;

// Получаем список типов инфоблоков и самих инфоблоков для настроек компонента
$arIBlockTypes = [];
$arIBlocks     = [];

if (Loader::includeModule('iblock')) {
    $rsTypes = CIBlockType::GetList(['SORT' => 'ASC'], ['ACTIVE' => 'Y']);
    while ($arType = $rsTypes->Fetch()) {
        $arIBlockTypes[$arType['ID']] = '[' . $arType['ID'] . '] ' . ($arType['~NAME'] ?? $arType['ID']);
    }

    $iblockFilter = ['ACTIVE' => 'Y'];
    if (!empty($arCurrentValues['IBLOCK_TYPE'])) {
        $iblockFilter['TYPE'] = $arCurrentValues['IBLOCK_TYPE'];
    }

    $rsIBlocks = CIBlock::GetList(['SORT' => 'ASC'], $iblockFilter);
    while ($arIBlock = $rsIBlocks->Fetch()) {
        $arIBlocks[$arIBlock['ID']] = '[' . $arIBlock['ID'] . '] ' . $arIBlock['NAME'];
    }
}

$arComponentParameters = [
    'GROUPS' => [
        'PAGER' => [
            'NAME' => 'Постраничная навигация',
        ],
    ],
    'PARAMETERS' => [
        'IBLOCK_TYPE' => [
            'PARENT'  => 'BASE',
            'NAME'    => 'Тип инфоблока',
            'TYPE'    => 'LIST',
            'VALUES'  => $arIBlockTypes,
            'REFRESH' => 'Y',
        ],
        'IBLOCK_ID' => [
            'PARENT'  => 'BASE',
            'NAME'    => 'Инфоблок',
            'TYPE'    => 'LIST',
            'VALUES'  => $arIBlocks,
            'REFRESH' => 'Y',
        ],
        'NEWS_COUNT' => [
            'PARENT'  => 'BASE',
            'NAME'    => 'Количество элементов на странице',
            'TYPE'    => 'STRING',
            'DEFAULT' => '10',
        ],
        'SORT_BY' => [
            'PARENT'  => 'BASE',
            'NAME'    => 'Поле сортировки',
            'TYPE'    => 'LIST',
            'VALUES'  => [
                'SORT'        => 'Индекс сортировки',
                'NAME'        => 'Название',
                'ACTIVE_FROM' => 'Дата активности',
                'ID'          => 'ID',
            ],
            'DEFAULT' => 'SORT',
        ],
        'SORT_ORDER' => [
            'PARENT'  => 'BASE',
            'NAME'    => 'Направление сортировки',
            'TYPE'    => 'LIST',
            'VALUES'  => [
                'ASC'  => 'По возрастанию',
                'DESC' => 'По убыванию',
            ],
            'DEFAULT' => 'ASC',
        ],
        'PAGER_TITLE' => [
            'PARENT'  => 'PAGER',
            'NAME'    => 'Заголовок навигации',
            'TYPE'    => 'STRING',
            'DEFAULT' => 'Новости',
        ],
        'CACHE_TIME' => [
            'DEFAULT' => 3600,
        ],
    ],
];
