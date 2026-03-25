<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;
use Bitrix\Main\SystemException;
use Bitrix\Main\ArgumentException;

class CompanyVacancyNewsComponent extends CBitrixComponent
{
    /**
     * Валидация и нормализация входных параметров.
     */
    public function onPrepareComponentParams($arParams): array
    {
        $arParams['IBLOCK_ID']  = (int)($arParams['IBLOCK_ID'] ?? 0);
        $arParams['NEWS_COUNT'] = (int)($arParams['NEWS_COUNT'] ?? 10);

        if ($arParams['NEWS_COUNT'] <= 0) {
            $arParams['NEWS_COUNT'] = 10;
        }

        $allowedSort = ['SORT', 'NAME', 'ACTIVE_FROM', 'ID'];
        $arParams['SORT_BY'] = in_array($arParams['SORT_BY'] ?? '', $allowedSort, true)
            ? $arParams['SORT_BY']
            : 'SORT';

        $arParams['SORT_ORDER'] = in_array($arParams['SORT_ORDER'] ?? '', ['ASC', 'DESC'], true)
            ? $arParams['SORT_ORDER']
            : 'ASC';

        $arParams['CACHE_TIME']  = (int)($arParams['CACHE_TIME'] ?? 3600);
        $arParams['PAGER_TITLE'] = trim($arParams['PAGER_TITLE'] ?? 'Новости');

        return $arParams;
    }

    public function executeComponent(): void
    {
        try {
            $this->checkModules();
            $this->validateParams();
            $this->doExecute();
        } catch (SystemException $e) {
            $this->abortResultCache();
            ShowError($e->getMessage());
        }
    }

    private function checkModules(): void
    {
        if (!Loader::includeModule('iblock')) {
            throw new SystemException('Модуль «iblock» не установлен.');
        }
    }

    private function validateParams(): void
    {
        if ($this->arParams['IBLOCK_ID'] <= 0) {
            throw new ArgumentException('Не указан параметр IBLOCK_ID.');
        }
    }

    /**
     * Выборка данных с учётом кеша и постраничной навигации.
     *
     * Номер страницы включается в ключ кеша, чтобы каждая страница
     * кешировалась независимо.
     */
    private function doExecute(): void
    {
        $page    = max(1, (int)$this->request->get('PAGEN_1'));
        $cacheId = $this->buildCacheId($page);

        if (!$this->startResultCache(false, $cacheId)) {
            return;
        }

        $this->arResult['ITEMS'] = [];

        $rsElements = \CIBlockElement::GetList(
            [$this->arParams['SORT_BY'] => $this->arParams['SORT_ORDER']],
            [
                'IBLOCK_ID' => $this->arParams['IBLOCK_ID'],
                'ACTIVE'    => 'Y',
            ],
            false,
            ['nPageSize' => $this->arParams['NEWS_COUNT']],
            ['ID', 'NAME', 'PREVIEW_TEXT', 'DETAIL_PAGE_URL', 'ACTIVE_FROM', 'PREVIEW_PICTURE']
        );

        while ($arElement = $rsElements->GetNext()) {
            if ($arElement['PREVIEW_PICTURE']) {
                $arElement['PREVIEW_PICTURE_SRC'] = \CFile::GetPath($arElement['PREVIEW_PICTURE']);
            }
            $this->arResult['ITEMS'][] = $arElement;
        }

        // Строка постраничной навигации
        $this->arResult['NAV_STRING'] = $rsElements->GetPageNavStringEx(
            $navComponentObject,
            $this->arParams['PAGER_TITLE']
        );

        // Тегированный кеш — автоматический сброс при изменении инфоблока
        if (defined('BX_COMP_MANAGED_CACHE')) {
            global $CACHE_MANAGER;
            $CACHE_MANAGER->RegisterTag('iblock_id_' . $this->arParams['IBLOCK_ID']);
        }

        if (empty($this->arResult['ITEMS'])) {
            $this->abortResultCache();
        }

        $this->includeComponentTemplate();
    }

    private function buildCacheId(int $page): string
    {
        return md5(serialize([
            $this->arParams['IBLOCK_ID'],
            $this->arParams['NEWS_COUNT'],
            $this->arParams['SORT_BY'],
            $this->arParams['SORT_ORDER'],
            $page,
        ]));
    }
}
