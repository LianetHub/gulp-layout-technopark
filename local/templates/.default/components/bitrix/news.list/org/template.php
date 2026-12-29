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
    <section class="org-info" itemscope itemtype="http://schema.org/EducationalOrganization">
        <link itemprop="parentOrganization" href="#main-org">
        <div class="container">
            <h2 class="org-info__title title" data-animate="bottom" itemprop="name">
                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/univ/org.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
            </h2>
            <ul class="org-info__grid">
                <? foreach ($arResult['ITEMS'] as $arItem) {
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <li class="org-info__card" data-animate="bottom" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                        <div class="org-info__card-label"><?=$arItem['NAME']?></div>
                        <div class="org-info__card-value"<?=$arItem['PROPERTIES']['ITEMPROP']['~VALUE'] ? ' itemprop="'.$arItem['PROPERTIES']['ITEMPROP']['~VALUE'].'"': ''?>><?=$arItem['PROPERTIES']['VALUE']['~VALUE']?></div>
                    </li>
                <?}?>
            </ul>
        </div>
    </section>
<?php } ?>