<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

// Форматирование дат и дополнительная подготовка данных для шаблона.
// Логика отделена от template.php, чтобы шаблон оставался чистым.
foreach ($arResult['ITEMS'] as &$arItem) {
    if (!empty($arItem['ACTIVE_FROM'])) {
        $arItem['DISPLAY_ACTIVE_FROM'] = FormatDate(
            'd F Y',
            MakeTimeStamp($arItem['ACTIVE_FROM'])
        );
    }
}
unset($arItem);
