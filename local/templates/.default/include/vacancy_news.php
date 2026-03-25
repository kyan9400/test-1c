<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

$APPLICATION->SetTitle('Новости вакансий');
?>

<?php $APPLICATION->IncludeComponent(
    'company:vacancy.news',
    '.default',
    [
        'IBLOCK_TYPE' => 'news',
        'IBLOCK_ID'   => 5,
        'NEWS_COUNT'  => 10,
        'SORT_BY'     => 'ACTIVE_FROM',
        'SORT_ORDER'  => 'DESC',
        'PAGER_TITLE' => 'Новости',
        'CACHE_TYPE'  => 'A',
        'CACHE_TIME'  => 3600,
    ]
); ?>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
