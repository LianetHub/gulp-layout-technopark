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
    <section class="career-guidance">
        <div class="career-guidance__container container">
            <div class="career-guidance__header">
                <h2 class="career-guidance__title title" data-animate="bottom">
                    <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/inter/prof_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                </h2>
                <div class="career-guidance__controls" data-animate="bottom">
                    <button type="button" class="career-guidance__prev icon-prev swiper-button-prev"></button>
                    <button type="button" class="career-guidance__next icon-next swiper-button-next"></button>
                </div>
            </div>
            <div class="career-guidance__body">
                <div class="career-guidance__info">
                    <div class="career-guidance__stat" data-animate="bottom"><span data-counter>800</span>+</div>
                    <div class="career-guidance__caption" data-animate="bottom"><?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/inter/prof_uchastnikov.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?></div>
                    <p class="career-guidance__desc" data-animate="bottom"><?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/inter/prof_text.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?></p>
                </div>
                <div class="career-guidance__slider swiper" data-animate="bottom">
                    <div class="swiper-wrapper">
                        <? foreach ($arResult['ITEMS'] as $arItem) {
                            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                            if(!empty($arItem['DISPLAY_PROPERTIES']['GALLERY']['FILE_VALUE'])){
                                if(isset($arItem['DISPLAY_PROPERTIES']['GALLERY']['FILE_VALUE']['ID'])) $arItem['DISPLAY_PROPERTIES']['GALLERY']['FILE_VALUE'] = array($arItem['DISPLAY_PROPERTIES']['GALLERY']['FILE_VALUE']);
                                foreach($arItem['DISPLAY_PROPERTIES']['GALLERY']['FILE_VALUE'] as $file){
                                    $fileSmall = $file['SRC'];
                                    $fileWebp = convertToWebp($_SERVER['DOCUMENT_ROOT'] . $fileSmall);
                                    ?>
                                    <a href="<?=$fileSmall?>" data-fancybox="career-guidance" class="career-guidance__slide swiper-slide" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                                        <picture>
                                            <source srcset="<?=$fileWebp?>" type="image/webp">
                                            <img src="<?=$fileSmall?>" class="cover-image" alt="<?=$arItem['NAME']?>">
                                        </picture>
                                    </a>
                                <?}?>
                            <?}?>
                        <?}?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php } ?>