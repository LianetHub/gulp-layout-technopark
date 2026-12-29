<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php /** @var $arResult */?>
<?php /** @global $APPLICATION */?>
<?php
$currentPage = $APPLICATION->GetCurPage();
$arResult = array_filter($arResult, function($item) {
    return $item['PARAMS']['SHOW'] != 'N';
});
?>
<nav aria-label="Меню в шапке" class="menu__navbar" itemscope itemtype="http://schema.org/SiteNavigationElement">
    <ul class="menu__list">
        <?
        $previousLevel = 0;
        foreach ($arResult as $arItem) {
            if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel) {
                echo str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"]));
            }
            if ($arItem["IS_PARENT"]) { ?>
                <li class="menu__item menu__item--parent">
                    <a href="<?= $arItem['LINK'] ?>" class="menu__link<?=$arItem['SELECTED'] || ($currentPage == '/university/') ? ' active':''?>" itemprop="url">
                        <span itemprop="name"><?= $arItem['TEXT'] ?></span>
                    </a>
                    <button type="button" class="menu__arrow icon-chevron-down" aria-label="Открыть подменю"
                            aria-expanded="false" aria-haspopup="true"></button>
                    <ul class="submenu">
            <? } else { ?>
                <? if($arItem["DEPTH_LEVEL"] == 1) { ?>
                    <li class="menu__item">
                        <a href="<?= $arItem['LINK'] ?>" class="menu__link<?=$arItem['SELECTED'] ? ' active':''?>" itemprop="url">
                            <span itemprop="name"><?= $arItem['TEXT'] ?></span>
                        </a>
                    </li>
                <? } ?>
                <? if($arItem["DEPTH_LEVEL"] == 2) { ?>
                    <li class="submenu__item">
                        <a href="<?= $arItem['LINK'] ?>" class="submenu__link<?=$arItem['SELECTED'] || ($currentPage == '/interaction/' && $arItem['LINK'] == '/interaction/') ? ' active':''?>" itemprop="url">
                            <span itemprop="name"><?= $arItem['TEXT'] ?></span>
                        </a>
                    </li>
                <? } ?>
            <? } ?>
            <?
            $previousLevel = $arItem["DEPTH_LEVEL"];
        }
        if ($previousLevel > 1) {
            echo str_repeat("</ul></li>", ($previousLevel-1) );
        }
        ?>
    </ul>
</nav>