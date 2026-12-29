<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Технопарк Искра-Волга | О технопарке");
?>
<main class="page" itemprop="mainContentOfPage">
    <section class="hero">
        <div class="hero__container container">
            <div class="hero__main">
                <h1 class="hero__title title-lg">
                    <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/title.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                </h1>
                <p class="hero__subtitle">
                    <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/text.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                </p>
                <div class="hero__actions">
                    <a href="#about" class="hero__btn btn btn-primary">О технопарке</a>
                    <a href="#callback" data-fancybox data-form-title="Оставить запрос" class="hero__btn btn btn-secondary">Оставить запрос</a>
                </div>
            </div>
            <div class="hero__video">
                <video class="hero__video-block" playsinline autoplay loop muted preload="metadata" fetchpriority="high" poster="/img/hero-poster.jpg">
                    <source src="/files/promo.webm" type='video/webm; codecs="vp9, vorbis"'>
                    <source src="/files/promo.mp4" type='video/mp4; codecs="avc1.42E01E, mp4a.40.2"'>
                </video>
            </div>
        </div>
    </section>
    <?$APPLICATION->IncludeComponent(
        "bitrix:news.list",
        "triggers",
        Array(
            "ACTIVE_DATE_FORMAT" => "d.m.Y",
            "ADD_SECTIONS_CHAIN" => "N",
            "CACHE_FILTER" => "N",
            "CACHE_GROUPS" => "Y",
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "A",
            "FIELD_CODE" => array("NAME","DATE_CREATE",),
            "FILTER_NAME" => "",
            "IBLOCK_ID" => "3",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
            "NEWS_COUNT" => "10",
            "PROPERTY_CODE" => array("COUNTER", "RATIO",),
            "SET_STATUS_404" => "N",
            "SET_TITLE" => "N",
            "SORT_BY1" => "SORT",
            "SORT_BY2" => "DATE_ACTIVE_FROM",
            "SORT_ORDER1" => "ASC",
            "SORT_ORDER2" => "ASC"
        )
    );?>
    <section id="about" class="about">
        <div class="about__container container">
            <div class="about__banner banner">
                <div class="banner__info">
                    <h2 class="banner__title title" data-animate="bottom">
                        <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/about_title.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                    </h2>
                    <p class="banner__subtitle" data-animate="bottom">
                        <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/about_subtitle.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                    </p>
                </div>
                <div class="banner__slider swiper">
                    <div class="swiper-wrapper">
                        <div class="banner__slide swiper-slide">
                            <picture>
                                <source srcset="/img/about/01_new.webp" type="image/webp"><img src="/img/about/01_new.jpg" class="cover-image" alt="Фото технопарка">
                            </picture>
                        </div>
                        <div class="banner__slide swiper-slide">
                            <picture>
                                <source srcset="/img/about/02.webp" type="image/webp"><img src="/img/about/02.jpg" class="cover-image" alt="Фото технопарка">
                            </picture>
                        </div>
                    </div>
                </div>
                <div class="banner__description description-block description-block--left">
                    <p data-animate="bottom">
                        <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/about_text1.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                    </p>
                    <p data-animate="bottom">
                        <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/about_text2.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <?$APPLICATION->IncludeComponent(
        "bitrix:news.list",
        "napravleniya",
        Array(
            "ACTIVE_DATE_FORMAT" => "d.m.Y",
            "ADD_SECTIONS_CHAIN" => "N",
            "CACHE_FILTER" => "N",
            "CACHE_GROUPS" => "Y",
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "A",
            "FIELD_CODE" => array("NAME","DATE_CREATE",),
            "FILTER_NAME" => "",
            "IBLOCK_ID" => "4",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
            "NEWS_COUNT" => "10",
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
        "residents",
        Array(
            "ACTIVE_DATE_FORMAT" => "d.m.Y",
            "ADD_SECTIONS_CHAIN" => "N",
            "CACHE_FILTER" => "N",
            "CACHE_GROUPS" => "Y",
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "A",
            "FIELD_CODE" => array("NAME","DATE_CREATE",),
            "FILTER_NAME" => "",
            "IBLOCK_ID" => "5",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
            "NEWS_COUNT" => "10",
            "PROPERTY_CODE" => array("ICON", "ICON_960", "ICON_576", "SHORT_DESC", "DESCRIPTION",),
            "SET_STATUS_404" => "N",
            "SET_TITLE" => "N",
            "SORT_BY1" => "SORT",
            "SORT_BY2" => "DATE_ACTIVE_FROM",
            "SORT_ORDER1" => "ASC",
            "SORT_ORDER2" => "ASC"
        )
    );?>
    <section class="about-center">
        <div class="about-center__container container">
            <div class="about-center__banner banner">
                <div class="banner__image">
                    <picture>
                        <source srcset="/img/about-center.webp" type="image/webp"><img src="img/about-center.jpg" class="cover-image" alt="Фото компании">
                    </picture>
                </div>
                <div class="banner__description description-block description-block--right">
                    <h2 class="banner__title title-sm" data-animate="bottom">
                        <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/centr_header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                    </h2>
                    <p class="banner__text" data-animate="bottom">
                        <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/front/centr_text.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                    </p>
                    <a href="#callback" data-fancybox data-form-title="Оставить заявку на испытания" data-animate="bottom" class="banner__btn btn btn-primary">Оставить заявку на испытания</a>
                </div>
            </div>
        </div>
    </section>
    <?$APPLICATION->IncludeComponent(
        "bitrix:news.list",
        "prepare",
        Array(
            "ACTIVE_DATE_FORMAT" => "d.m.Y",
            "ADD_SECTIONS_CHAIN" => "N",
            "CACHE_FILTER" => "N",
            "CACHE_GROUPS" => "Y",
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "A",
            "FIELD_CODE" => array("NAME","DATE_CREATE",),
            "FILTER_NAME" => "",
            "IBLOCK_ID" => "6",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
            "NEWS_COUNT" => "10",
            "PROPERTY_CODE" => array("ICON", "TEXT", "URL",),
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
        "solutions",
        Array(
            "ACTIVE_DATE_FORMAT" => "d.m.Y",
            "ADD_SECTIONS_CHAIN" => "N",
            "CACHE_FILTER" => "N",
            "CACHE_GROUPS" => "Y",
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "A",
            "FIELD_CODE" => array("NAME","DATE_CREATE",),
            "FILTER_NAME" => "",
            "IBLOCK_ID" => "7",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
            "NEWS_COUNT" => "10",
            "PROPERTY_CODE" => array("TEXT",),
            "SET_STATUS_404" => "N",
            "SET_TITLE" => "N",
            "SORT_BY1" => "SORT",
            "SORT_BY2" => "DATE_ACTIVE_FROM",
            "SORT_ORDER1" => "ASC",
            "SORT_ORDER2" => "ASC"
        )
    );?>

    <?include($_SERVER["DOCUMENT_ROOT"].SITE_TEMPLATE_PATH.'/includes/blockResident.php');?>

</main>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>