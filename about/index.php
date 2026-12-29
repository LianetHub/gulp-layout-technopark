<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("О технопарке");
?><main class="page" itemprop="mainContentOfPage">
    <section class="about-park">
        <div class="about-park__container container">
            <div class="about-park__banner banner">
                <div class="banner__info">
                    <h1 class="banner__title title">
                        <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/about/header.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                    </h1>
                </div>
                <div class="banner__slider swiper">
                    <div class="swiper-wrapper">
                        <div class="banner__slide swiper-slide">
                            <picture>
                                <source srcset="/img/about/01_new.webp" type="image/webp"><img src="/img/about/01_new.jpg" fetchpriority="high" class="cover-image" alt="Фото технопарка">
                            </picture>
                        </div>
                        <div class="banner__slide swiper-slide">
                            <picture>
                                <source srcset="/img/about/02.webp" type="image/webp"><img src="/img/about/02.jpg" fetchpriority="high" class="cover-image" alt="Фото технопарка">
                            </picture>
                        </div>
                    </div>
                </div>
                <div class="banner__description description-block description-block--left">
                    <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/about/text.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                </div>
            </div>
        </div>
    </section>
    <?$APPLICATION->IncludeComponent(
        "bitrix:news.list",
        "eco",
        Array(
            "ACTIVE_DATE_FORMAT" => "d.m.Y",
            "ADD_SECTIONS_CHAIN" => "N",
            "CACHE_FILTER" => "N",
            "CACHE_GROUPS" => "Y",
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "A",
            "FIELD_CODE" => array("NAME","DATE_CREATE",),
            "FILTER_NAME" => "",
            "IBLOCK_ID" => "8",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
            "NEWS_COUNT" => "10",
            "PROPERTY_CODE" => array("ICON", "SIZE_SMALL",),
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
        "territory_gallery",
        Array(
            "ACTIVE_DATE_FORMAT" => "d.m.Y",
            "ADD_SECTIONS_CHAIN" => "N",
            "CACHE_FILTER" => "N",
            "CACHE_GROUPS" => "Y",
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "A",
            "FIELD_CODE" => array("NAME","DATE_CREATE",),
            "FILTER_NAME" => "",
            "IBLOCK_ID" => "9",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
            "NEWS_COUNT" => "10",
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
        "directions",
        Array(
            "ACTIVE_DATE_FORMAT" => "d.m.Y",
            "ADD_SECTIONS_CHAIN" => "N",
            "CACHE_FILTER" => "N",
            "CACHE_GROUPS" => "Y",
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "A",
            "FIELD_CODE" => array("NAME","DATE_CREATE",),
            "FILTER_NAME" => "",
            "IBLOCK_ID" => "10",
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
    <?$APPLICATION->IncludeComponent(
        "bitrix:news.list",
        "infrastructure",
        Array(
            "ACTIVE_DATE_FORMAT" => "d.m.Y",
            "ADD_SECTIONS_CHAIN" => "N",
            "CACHE_FILTER" => "N",
            "CACHE_GROUPS" => "Y",
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "A",
            "FIELD_CODE" => array("NAME","DATE_CREATE",),
            "FILTER_NAME" => "",
            "IBLOCK_ID" => "11",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
            "NEWS_COUNT" => "10",
            "PROPERTY_CODE" => array("TITLE_EX", "TEXT", "PICTURE", ),
            "SET_STATUS_404" => "N",
            "SET_TITLE" => "N",
            "SORT_BY1" => "SORT",
            "SORT_BY2" => "DATE_ACTIVE_FROM",
            "SORT_ORDER1" => "ASC",
            "SORT_ORDER2" => "ASC"
        )
    );?>
    <section class="contacts" itemscope itemtype="http://schema.org/Organization">
        <link itemprop="logo" href="/img/logo.svg">
        <meta itemprop="name" content="Технопарк Искра-Волга">
        <meta itemprop="url" content="https://iskra-volga.ru/">
        <div class="contacts__container container">
            <h2 class="contacts__title title">Месторасположение Технопарка</h2>
            <ul class="contacts__list">
                <li class="contacts__item icon-location" itemprop="address" itemscope itemtype="http://schema.org/PostalAddress">
                    <div class="contacts__item-caption">Адрес</div>
                    <address class="contacts__item-address">
                        <?echo \COption::GetOptionString( "askaron.settings", "UF_ADDRESS");?>
                    </address>
                </li>
                <?/*<li class="contacts__item icon-envelope">
                    <div class="contacts__item-caption">Email</div>
                    <a href="mailto:<?echo \COption::GetOptionString( "askaron.settings", "UF_EMAIL");?>" class="contacts__item-link" itemprop="email"><?echo \COption::GetOptionString( "askaron.settings", "UF_EMAIL");?></a>
                </li>*/?>
            </ul>
            <div class="contacts__map" id="map" data-coords="<?echo \COption::GetOptionString( "askaron.settings", "UF_MAP");?>" data-zoom="16" data-icon="/img/placemark.svg"></div>
        </div>
    </section>

    <?include($_SERVER["DOCUMENT_ROOT"].SITE_TEMPLATE_PATH.'/includes/blockOpen.php');?>

</main>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>