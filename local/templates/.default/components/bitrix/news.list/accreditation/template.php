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
    <section class="accreditation">
        <div class="container">
            <h2 class="accreditation__title title" data-animate="bottom">
                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/univ/license_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
            </h2>
            <ul class="accreditation__grid">
                <? foreach ($arResult['ITEMS'] as $arItem) {
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <li class="accreditation__card" data-animate="bottom" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                        <div class="accreditation__card-header">
                            <div class="accreditation__card-icon">
                                <img src="<?=$arItem['DISPLAY_PROPERTIES']['ICON']['FILE_VALUE']['SRC'] ?? ''?>" alt="<?=$arItem['NAME']?>">
                            </div>
                            <div class="accreditation__card-info">
                                <h3 class="accreditation__card-title"><?=$arItem['NAME']?></h3>
                                <p class="accreditation__card-number"><?=$arItem['PROPERTIES']['TEXT_HEADER']['VALUE']?>: <span><?=$arItem['PROPERTIES']['TEXT_VALUE']['VALUE']?></span></p>
                            </div>
                        </div>
                        <a href="<?=$arItem['PROPERTIES']['URL']['VALUE']?>" target="_blank" class="accreditation__card-link icon-right">
                            <span>Проверить документ</span>
                        </a>
                    </li>
                <?}?>
            </ul>
        </div>
    </section>
<?php } ?>