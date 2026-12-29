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
    <section class="residents">
        <div class="container">
            <h2 class="residents__title title" data-animate="bottom">
                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/residents_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
            </h2>
            <ul class="residents__list">
                <? foreach ($arResult['ITEMS'] as $arItem) {
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <li class="residents__card" data-animate="bottom" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                        <a href="#resident-popup-<?=$arItem['CODE']?>" data-fancybox class="residents__card-link">
                            <picture class="residents__card-logotype">
                                <source media="(min-width: 960px)" srcset="<?=$arItem['DISPLAY_PROPERTIES']['ICON_960']['FILE_VALUE']['SRC'] ?? ''?>">
                                <source media="(min-width: 576px)" srcset="<?=$arItem['DISPLAY_PROPERTIES']['ICON_576']['FILE_VALUE']['SRC'] ?? ''?>">
                                <img src="<?=$arItem['DISPLAY_PROPERTIES']['ICON']['FILE_VALUE']['SRC'] ?? ''?>" alt="Логотип компании '<?=$arItem['NAME']?>'">
                            </picture>
                            <p class="residents__card-desc"><?=$arItem['DISPLAY_PROPERTIES']['SHORT_DESC']['VALUE'] ?? ''?></p>
                            <div class="residents__card-more icon-arrow">Подробнее</div>
                        </a>
                        <dialog id="resident-popup-<?=$arItem['CODE']?>" class="popup popup--large" aria-labelledby="title-<?=$arItem['CODE']?>">
                            <div class="popup__resident-header">
                                <div class="popup__resident-logo">
                                    <img src="<?=$arItem['DISPLAY_PROPERTIES']['ICON_960']['FILE_VALUE']['SRC'] ?? ''?>" alt="<?=$arItem['NAME']?>">
                                </div>
                                <h2 class="popup__resident-title" id="title-<?=$arItem['CODE']?>"><?=$arItem['DISPLAY_PROPERTIES']['DESCRIPTION']['VALUE'] ?? ''?></h2>
                            </div>
                            <div class="popup__content typography-block">
                                <?=$arItem['PROPERTIES']['DESCRIPTION_HTML']['~VALUE']['TEXT'] ?? ''?>
                            </div>
                            <? if ($arItem['PROPERTIES']['URL']['~VALUE']) { ?>
                                <a href="<?=$arItem['PROPERTIES']['URL']['~VALUE']?>" class="popup__link icon-globe" target="_blank"
                                   rel="noopener">
                                    <span>Перейти на официальный сайт</span>
                                </a>
                            <? } ?>
                        </dialog>
                    </li>
                <? } ?>
            </ul>
        </div>
    </section>
<?php } ?>