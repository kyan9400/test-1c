<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$arComponentDescription = [
    'NAME'        => 'Список новостей вакансий',
    'DESCRIPTION' => 'Выводит список элементов инфоблока с постраничной навигацией и кешированием',
    'PATH' => [
        'ID'   => 'company',
        'NAME' => 'Компания',
    ],
    'CACHE_PATH' => 'Y',
    'COMPLEX'    => 'N',
];
