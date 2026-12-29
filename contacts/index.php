<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Контакты");
?>
    <main class="page" itemprop="mainContentOfPage">
        <section class="contacts" itemscope itemtype="http://schema.org/Organization">
            <link itemprop="logo" href="/img/logo.svg">
            <meta itemprop="name" content="Технопарк Искра-Волга">
            <meta itemprop="url" content="https://iskra-volga.ru/">
            <div class="contacts__container container">
                <h1 class="contacts__title title">Контакты</h1>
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

        <?include($_SERVER["DOCUMENT_ROOT"].SITE_TEMPLATE_PATH.'/includes/blockContacts.php');?>

    </main>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>