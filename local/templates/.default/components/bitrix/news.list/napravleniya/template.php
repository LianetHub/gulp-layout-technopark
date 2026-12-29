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
<?php if (!empty($arResult['ITEMS'])) {
    $arr_classes = [
        0 => 'direction-card--large  direction-card--connection-right-desktop direction-card--connection-bottom-desktop',
        1 => 'direction-card--large  direction-card--connection-bottom-desktop',
        2 => 'direction-card--default  direction-card--connection-right-desktop',
    ];
    ?>
    <section class="directions">
        <div class="container">
            <h2 class="directions__title title" data-animate="bottom">
                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/naprav_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
            </h2>
            <ul class="directions__list">
                <? foreach ($arResult['ITEMS'] as $key => $arItem) {
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <li class="direction-card direction-card--grey <?=isset($arr_classes[$key]) ? $arr_classes[$key] : 'direction-card--default' ?>" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                        <div class="direction-card__icon" data-animate="bottom">
                            <img src="<?=$arItem['DISPLAY_PROPERTIES']['ICON']['FILE_VALUE']['SRC'] ?? ''?>" alt="Иконка">
                        </div>
                        <div class="direction-card__content">
                            <div class="direction-card__caption" data-animate="bottom"><?=$arItem['NAME']?></div>
                            <div class="direction-card__desc" data-animate="bottom"><?=$arItem['PROPERTIES']['TEXT']['VALUE']?></div>
                        </div>
                    </li>
                <? } ?>
            </ul>
        </div>
    </section>
<?php } ?>