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
    <section class="ecosystem">
        <div class="container">
            <h2 class="ecosystem__title title" data-animate="bottom">
                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/about/eco_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
            </h2>
            <ul class="ecosystem__list">
                <? foreach ($arResult['ITEMS'] as $arItem) {
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <li class="ecosystem__card" data-animate="bottom" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                        <div class="ecosystem__card-header">
                            <div class="ecosystem__card-icon">
                                <img src="<?=$arItem['DISPLAY_PROPERTIES']['ICON']['FILE_VALUE']['SRC'] ?? ''?>" alt="Иконка">
                            </div>
                            <h3 class="ecosystem__card-title<?=$arItem['DISPLAY_PROPERTIES']['SIZE_SMALL']['VALUE'] == 'Y' ? '  ecosystem__card-title--size-small':''?>"><?=$arItem['NAME']?></h3>
                        </div>
                        <p class="ecosystem__card-text"><?=$arItem['PROPERTIES']['TEXT']['VALUE']?></p>
                    </li>
                <? } ?>
            </ul>
        </div>
    </section>
<?php } ?>