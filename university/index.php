<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Обучение и подготовка кадров");
?>
    <main class="page" itemprop="mainContentOfPage">
        <section class="university">
            <div class="university__container container">
                <div class="university__banner banner">
                    <div class="banner__image">
                        <picture>
                            <source srcset="/img/university/promo.webp" type="image/webp"><img src="/img/university/promo.jpg" fetchpriority="high" class="cover-image" alt="Фото компании">
                        </picture>
                    </div>
                    <div class="banner__description description-block description-block--left">
                        <h1 class="banner__title title">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/univ/header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </h1>
                        <div class="banner__text">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/univ/text.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </div>
                        <div class="banner__btns">
                            <a href="#callback" data-fancybox data-form-title="Оставить заявку" class="banner__btn btn btn-primary">Оставить заявку</a>
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/univ/button.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="education">
            <div class="education__container container">
                <div class="education__banner banner">
                    <div class="banner__image">
                        <picture>
                            <source srcset="/img/university/education.webp" type="image/webp"><img src="/img/university/education.jpg" fetchpriority="high" class="cover-image" alt="Фото компании">
                        </picture>
                    </div>
                    <div class="banner__description description-block description-block--right">
                        <h2 class="banner__title title-sm" data-animate="bottom">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/univ/edu_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </h2>
                        <div class="banner__text">
                            <p data-animate="bottom">
                                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/univ/edu_text1.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                            </p>
                            <p data-animate="bottom">
                                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/univ/edu_text2.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "edu_keys",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "12",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "10",
                "PROPERTY_CODE" => array("ICON", "TEXT", ),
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
            "edu_formats",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "13",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "10",
                "PROPERTY_CODE" => array("ICON", "TEXT", ),
                "SET_STATUS_404" => "N",
                "SET_TITLE" => "N",
                "SORT_BY1" => "SORT",
                "SORT_BY2" => "DATE_ACTIVE_FROM",
                "SORT_ORDER1" => "ASC",
                "SORT_ORDER2" => "ASC"
            )
        );?>
        <section class="education-business">
            <div class="education-business__container container">
                <div class="education-business__banner banner">
                    <div class="banner__image">
                        <picture>
                            <source srcset="/img/university/professional-engineer-workers.webp" type="image/webp"><img src="/img/university/professional-engineer-workers.jpg" class="cover-image" alt="Фото компании">
                        </picture>
                    </div>
                    <div class="banner__description description-block description-block--right">
                        <h2 class="banner__title title-sm" data-animate="bottom">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/edu/business_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </h2>
                        <div class="banner__text">
                            <p data-animate="bottom">
                                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/edu/business_text1.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                            </p>
                            <p data-animate="bottom">
                                <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/edu/business_text2.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "tech_base",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "14",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "10",
                "PROPERTY_CODE" => array("ICON", "TEXT", ),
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
            "edu_cond",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "15",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "10",
                "PROPERTY_CODE" => array("ICON", "TEXT", ),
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
            "org",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "16",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "10",
                "PROPERTY_CODE" => array("ITEMPROP", "VALUE", ),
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
            "accreditation",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "17",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "10",
                "PROPERTY_CODE" => array("ICON", "TEXT_HEADER", "TEXT_VALUE", "URL", ),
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
            "management",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "18",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "10",
                "PROPERTY_CODE" => array("POSITION", "PHONE", "EMAIL", ),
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
            "docs",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "19",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "30",
                "PROPERTY_CODE" => array("FILE",),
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
            "plan",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "20",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "30",
                "PROPERTY_CODE" => array("ICON", "FILE",),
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
            "request",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "21",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "30",
                "PROPERTY_CODE" => array("ICON", "URL",),
                "SET_STATUS_404" => "N",
                "SET_TITLE" => "N",
                "SORT_BY1" => "SORT",
                "SORT_BY2" => "DATE_ACTIVE_FROM",
                "SORT_ORDER1" => "ASC",
                "SORT_ORDER2" => "ASC"
            )
        );?>

        <?include($_SERVER["DOCUMENT_ROOT"].SITE_TEMPLATE_PATH.'/includes/blockConsult.php');?>

    </main>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>