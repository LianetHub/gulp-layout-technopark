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
<?php if (!empty($arResult['ITEMS'])) {?>
    <section class="infrastructure">
        <div class="container">
            <h2 class="infrastructure__title title" data-animate="bottom">
                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/about/inf_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
            </h2>
            <ul class="infrastructure__grid">
                <? foreach ($arResult['ITEMS'] as $arItem) {
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    $filePicture = $arItem['DISPLAY_PROPERTIES']['PICTURE']['FILE_VALUE']['SRC'] ?? '';
                    $fileWebp = convertToWebp($_SERVER['DOCUMENT_ROOT'] . $filePicture);
                    ?>
                    <li class="infrastructure__card" data-animate="bottom">
                        <h3 class="infrastructure__card-title"><?=$arItem['PROPERTIES']['TITLE_EX']['~VALUE'] ?? $arItem['NAME']?></h3>
                        <div class="infrastructure__card-image">
                            <picture>
                                <source srcset="<?=$fileWebp?>" type="image/webp">
                                <img src="<?=$filePicture?>" class="cover-image" alt="<?=$arItem['NAME']?>">
                            </picture>
                        </div>
                        <div class="infrastructure__card-body">
                            <p class="infrastructure__card-text"><?=$arItem['PROPERTIES']['TEXT']['VALUE']?></p>
                        </div>
                    </li>
                <? } ?>
            </ul>
        </div>
    </section>
<?php } ?>