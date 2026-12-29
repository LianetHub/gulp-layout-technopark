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
    <div class="stats">
        <ul class="stats__container container">
            <? foreach ($arResult['ITEMS'] as $arItem) {
                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                ?>
                <li class="stats__block" data-animate="bottom" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                    <div class="stats__block-value"><span data-counter><?=$arItem['PROPERTIES']['COUNTER']['VALUE'] ?? ''?></span> <?=$arItem['PROPERTIES']['RATIO']['VALUE'] ?? ''?></div>
                    <div class="stats__block-subtitle"><?=$arItem['NAME']?></div>
                </li>
            <? } ?>
        </ul>
    </div>
<?php } ?>