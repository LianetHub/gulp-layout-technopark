<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Конкурс");
?>
    <main class="page page--contest" itemprop="mainContentOfPage">
        <section class="contest-hero">
            <div class="contest-hero__wrapper">
                <div class="contest-hero__container container">
                    <div class="contest-hero__content">
                        <h1 class="contest-hero__title" data-animate="bottom">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/contest/header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </h1>
                        <div class="contest-hero__text" data-animate="bottom">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/contest/promotext.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "accepted",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "27",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "10",
                "PROPERTY_CODE" => array("ICON", "TITLE_HTML", "TEXT", "FILE", ),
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
            "contest.docs",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "CACHE_FILTER" => "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "FIELD_CODE" => array("NAME","DATE_CREATE",),
                "FILTER_NAME" => "",
                "IBLOCK_ID" => "28",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "NEWS_COUNT" => "20",
                "PROPERTY_CODE" => array("ICON", "FILE", ),
                "SET_STATUS_404" => "N",
                "SET_TITLE" => "N",
                "SORT_BY1" => "SORT",
                "SORT_BY2" => "DATE_ACTIVE_FROM",
                "SORT_ORDER1" => "ASC",
                "SORT_ORDER2" => "ASC"
            )
        );?>
        <section class="contest-apply">
            <div class="contest-apply__container container">
                <div class="contest-apply__banner" data-animate="bottom">
                    <div class="contest-apply__image">
                        <picture>
                            <source srcset="/img/contest/plane.webp" type="image/webp"><img src="/img/contest/plane.png" alt="Рисунок самолетика">
                        </picture>
                    </div>
                    <div class="contest-apply__content">
                        <h2 class="contest-apply__title title">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/contest/form_title.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </h2>
                        <p class="contest-apply__desc">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/contest/form_text.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                        </p>
                        <a href="#contest" data-fancybox data-form-title="Подать заявку на участие" class="contest-apply__btn btn btn-primary">Участвовать</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>