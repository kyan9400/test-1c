<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);
?>

<div class="vacancy-news">
    <?php if (!empty($arResult['ITEMS'])): ?>
        <div class="vacancy-news__list">
            <?php foreach ($arResult['ITEMS'] as $arItem): ?>
                <div class="vacancy-news__item" id="news-<?= (int)$arItem['ID'] ?>">
                    <?php if (!empty($arItem['PREVIEW_PICTURE_SRC'])): ?>
                        <div class="vacancy-news__image">
                            <img
                                src="<?= htmlspecialcharsBx($arItem['PREVIEW_PICTURE_SRC']) ?>"
                                alt="<?= htmlspecialcharsBx($arItem['NAME']) ?>"
                                loading="lazy"
                            >
                        </div>
                    <?php endif; ?>

                    <div class="vacancy-news__content">
                        <a class="vacancy-news__title"
                           href="<?= htmlspecialcharsBx($arItem['DETAIL_PAGE_URL']) ?>">
                            <?= htmlspecialcharsBx($arItem['NAME']) ?>
                        </a>

                        <?php if (!empty($arItem['DISPLAY_ACTIVE_FROM'])): ?>
                            <time class="vacancy-news__date">
                                <?= htmlspecialcharsBx($arItem['DISPLAY_ACTIVE_FROM']) ?>
                            </time>
                        <?php endif; ?>

                        <?php // PREVIEW_TEXT уже экранирован через GetNext() ?>
                        <?php if (!empty($arItem['PREVIEW_TEXT'])): ?>
                            <div class="vacancy-news__preview">
                                <?= $arItem['PREVIEW_TEXT'] ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($arResult['NAV_STRING'])): ?>
            <div class="vacancy-news__pagination">
                <?= $arResult['NAV_STRING'] ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <p class="vacancy-news__empty">Записей не найдено.</p>
    <?php endif; ?>
</div>
