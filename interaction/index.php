<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Взаимодействие с&nbsp;образовательной средой");
?>
    <main class="page" itemprop="mainContentOfPage">
        <section class="interaction">
            <div class="interaction__container container">
                <div class="interaction__banner banner">
                    <div class="banner__image">
                        <picture>
                            <source srcset="/img/interaction.webp" type="image/webp"><img src="/img/interaction.jpg" fetchpriority="high" class="cover-image" alt="Фото компании">
                        </picture>
                    </div>
                    <div class="banner__description description-block description-block--left">
                        <h1 class="banner__title title">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/inter/header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </h1>
                        <div class="banner__text">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/inter/text.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </div>
                        <a href="#callback" data-fancybox data-form-title="Оставить заявку" class="banner__btn btn btn-primary">Оставить заявку</a>
                    </div>
                </div>
            </div>
        </section>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "advantages",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "22",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "30",
                "PROPERTY_CODE" => array("ICON", "TEXT",),
                "SET_STATUS_404" => "N",
                "SET_TITLE" => "N",
                "SORT_BY1" => "SORT",
                "SORT_BY2" => "DATE_ACTIVE_FROM",
                "SORT_ORDER1" => "ASC",
                "SORT_ORDER2" => "ASC"
            )
        );?>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "partners",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "23",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "30",
                "PROPERTY_CODE" => array("PICTURE", "TEXT",),
                "SET_STATUS_404" => "N",
                "SET_TITLE" => "N",
                "SORT_BY1" => "SORT",
                "SORT_BY2" => "DATE_ACTIVE_FROM",
                "SORT_ORDER1" => "ASC",
                "SORT_ORDER2" => "ASC"
            )
        );?>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "prof_gallery",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "24",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "30",
                "PROPERTY_CODE" => array("GALLERY",),
                "SET_STATUS_404" => "N",
                "SET_TITLE" => "N",
                "SORT_BY1" => "SORT",
                "SORT_BY2" => "DATE_ACTIVE_FROM",
                "SORT_ORDER1" => "ASC",
                "SORT_ORDER2" => "ASC"
            )
        );?>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "results",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "25",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "30",
                "PROPERTY_CODE" => array("ICON", "TEXT",),
                "SET_STATUS_404" => "N",
                "SET_TITLE" => "N",
                "SORT_BY1" => "SORT",
                "SORT_BY2" => "DATE_ACTIVE_FROM",
                "SORT_ORDER1" => "ASC",
                "SORT_ORDER2" => "ASC"
            )
        );?>

        <?include($_SERVER["DOCUMENT_ROOT"].SITE_TEMPLATE_PATH.'/includes/blockOrder.php');?>

    </main>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>