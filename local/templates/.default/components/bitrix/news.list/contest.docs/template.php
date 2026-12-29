<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<?php if (!empty($arResult['ITEMS'])) { ?>
    <section class="contest-docs">
        <div class="contest-docs__container container">
            <h2 class="contest-docs__title title" data-animate="bottom">
                <? $APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => "/includes/contest/docs.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO"), false); ?>
            </h2>
            <ul class="contest-docs__list">
                <? foreach ($arResult['ITEMS'] as $arItem) {
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <li class="documents__item" data-animate="bottom" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                        <div class="documents__item-info">
                            <div class="documents__item-icon">
                                <img src="<?=$arItem['DISPLAY_PROPERTIES']['ICON']['FILE_VALUE']['SRC'] ?? ''?>" alt="PDF">
                            </div>
                            <span class="documents__item-name"><?=$arItem['NAME']?></span>
                        </div>
                        <?if(!empty($arItem['DISPLAY_PROPERTIES']['FILE']['FILE_VALUE'])){?>
                            <a href="<?=$arItem['DISPLAY_PROPERTIES']['FILE']['FILE_VALUE']['SRC']?>" class="documents__item-btn" download> <span class="btn btn-primary icon-download">Скачать</span> </a>
                        <?}?>
                    </li>
                <? } ?>
            </ul>
        </div>
    </section>
<?php } ?>