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
    <section class="solutions">
        <div class="container">
            <h2 class="solutions__title title" data-animate="bottom">
                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/solution_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
            </h2>
            <ul class="solutions__list">
                <? foreach ($arResult['ITEMS'] as $key => $arItem) {
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <li class="solutions__card" data-animate="bottom" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                        <div class="solutions__card-header">
                            <div class="solutions__card-num">
                                <div class="solutions__card-diagram">
                                    <svg viewBox="0 0 114 114" xmlns="http://www.w3.org/2000/svg">
                                        <circle class="diagram-bg" cx="57" cy="57" r="54" stroke="#000" stroke-opacity="0.05" stroke-width="6" fill="none" />
                                        <circle class="diagram-line" cx="57" cy="57" r="54" stroke="#2342A7" stroke-width="6" stroke-linecap="round" fill="none" pathLength="100" />
                                    </svg>
                                </div> <?= sprintf('%02d', $key+1);?>
                            </div>
                            <div class="solutions__card-caption"><?=$arItem['NAME']?></div>
                        </div>
                        <p class="solutions__card-desc"><?=$arItem['PROPERTIES']['TEXT']['VALUE']?></p>
                    </li>
                <? } ?>
            </ul>
        </div>
    </section>
<?php } ?>