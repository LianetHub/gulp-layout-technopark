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
    <section class="management">
        <div class="management__container container">
            <h2 class="management__title title" data-animate="bottom">
                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/univ/management.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
            </h2>
            <ul class="management__list">
                <? foreach ($arResult['ITEMS'] as $arItem) {
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <li class="management__person" data-animate="bottom" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                        <h3 class="management__person-name"><?=$arItem['NAME']?></h3>
                        <p class="management__person-position"><?=$arItem['PROPERTIES']['POSITION']['VALUE']?></p>
                        <div class="management__person-contacts">
                            <?if(!empty($arItem['PROPERTIES']['PHONE']['VALUE'])){?>
                                <a href="tel:<?=$arItem['PROPERTIES']['PHONE']['VALUE']?>" class="management__person-link icon-phone"><?=$arItem['PROPERTIES']['PHONE']['DESCRIPTION'] ?? $arItem['PROPERTIES']['PHONE']['VALUE']?></a>
                            <?}?>
                            <?if(!empty($arItem['PROPERTIES']['EMAIL']['VALUE'])){?>
                                <a href="mailto:<?=$arItem['PROPERTIES']['EMAIL']['VALUE']?>" class="management__person-link icon-envelope"><?=$arItem['PROPERTIES']['EMAIL']['VALUE']?></a>
                            <?}?>
                        </div>
                    </li>
                <?}?>
            </ul>
        </div>
    </section>
<?php } ?>