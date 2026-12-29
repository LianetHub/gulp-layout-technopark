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
    <section class="gallery" itemscope itemtype="http://schema.org/ImageGallery">
        <div class="gallery__container container">
            <h2 class="gallery__title title" data-animate="bottom" itemprop="name">
                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/about/gallery_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
            </h2>
            <? foreach ($arResult['ITEMS'] as $arItem) {
                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                ?>
                <div class="gallery__slider swiper" data-animate="bottom" itemprop="about" description="Фотогалерея технопарка" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                    <? if (!empty($arItem['DISPLAY_PROPERTIES']['GALLERY']['FILE_VALUE'])) {
                        if(isset($arItem['DISPLAY_PROPERTIES']['GALLERY']['FILE_VALUE']['ID'])) $arItem['DISPLAY_PROPERTIES']['GALLERY']['FILE_VALUE'] = array($arItem['DISPLAY_PROPERTIES']['GALLERY']['FILE_VALUE']);
                        ?>
                        <div class="swiper-wrapper">
                            <?foreach ($arItem['DISPLAY_PROPERTIES']['GALLERY']['FILE_VALUE'] as $arFile) {
                                $fileSmall = \CFile::ResizeImageGet($arFile['ID'], array("width" => 657, "height" => 541), BX_RESIZE_IMAGE_PROPORTIONAL)['src'];
                                $fileWebp = convertToWebp($_SERVER['DOCUMENT_ROOT'] . $fileSmall);
                                ?>
                                <a href="<?=$arFile['SRC'] ?? ''?>" class="gallery__slide swiper-slide"
                                   data-caption="<?=$arFile['DESCRIPTION'] ?? ''?>" data-fancybox="center-gallery"
                                   itemprop="associatedMedia" itemscope itemtype="http://schema.org/ImageObject"
                                   aria-label="<?=$arFile['DESCRIPTION'] ?? ''?>">
                                    <meta itemprop="caption" content="<?=$arFile['DESCRIPTION'] ?? ''?>">
                                    <span class="gallery__image">
                                        <picture>
                                            <source srcset="<?=$fileWebp?>" type="image/webp">
                                            <img src="<?=$fileSmall?>"
                                                 alt="<?=$arFile['DESCRIPTION'] ?? ''?>" class="cover-image"
                                                 itemprop="contentUrl">
                                        </picture>
                                    </span>
                                </a>
                            <? } ?>
                        </div>
                        <div class="gallery__slider-controls" data-animate="bottom">
                            <button type="button" class="gallery__slider-prev swiper-button-prev icon-prev"></button>
                            <button type="button" class="gallery__slider-next swiper-button-next icon-next"></button>
                        </div>
                    <? } ?>
                </div>
            <?}?>
        </div>
    </section>
<?php } ?>