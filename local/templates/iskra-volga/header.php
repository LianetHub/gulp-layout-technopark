<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Page\Asset;
global $APPLICATION;

$mainPhone = \COption::GetOptionString( "askaron.settings", "UF_PHONE");
$isKonkurs = \Bitrix\Main\Config\Option::get( "askaron.settings", "UF_KONKURS");
$isPageKonkurs = $APPLICATION->GetCurPage() == '/contest/';
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <title><?$APPLICATION->ShowTitle(false)?></title>
    <meta charset="UTF-8">
    <meta name="format-detection" content="telephone=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <!-- favicon -->
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="shortcut icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <meta name="apple-mobile-web-app-title" content="Искра Волга">
    <link rel="manifest" href="/site.webmanifest">
    <!-- favicon -->
    <!-- Open Graph  -->
    <meta property="og:type" content="business.business">
    <meta property="og:title" content="">
    <meta property="og:description" content="">
    <meta property="og:url" content="">
    <meta property="og:image" content="/OG.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="Искра-Волга">
    <meta property="og:locale" content="ru_RU">
    <meta name="twitter:card" content="summary_large_image">
    <!-- Open Graph  -->
    <!-- plugins -->
    <link rel="preload" href="/css/libs/swiper-bundle.min.css?_v=<?=asset_ver('/css/libs/swiper-bundle.min.css')?>" as="style"
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="/css/libs/swiper-bundle.min.css?_v=<?=asset_ver('/css/libs/swiper-bundle.min.css')?>">
    </noscript>
    <link rel="preload" href="/css/libs/fancybox.css?_v=<?=asset_ver('/css/libs/fancybox.css')?>" as="style"
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="/css/libs/fancybox.css?_v=<?=asset_ver('/css/libs/fancybox.css')?>">
    </noscript>
    <!-- plugins -->
    <link rel="stylesheet" href="/css/reset.min.css?_v=<?=asset_ver('/css/reset.min.css')?>">
    <link rel="stylesheet" href="/css/style.min.css?_v=<?=asset_ver('/css/style.min.css')?>">
    <noscript>
        <style>
            [data-animate] {
                opacity: 1;
                visibility: visible;
                transform: none;
                transition: none;
            }

        </style>
    </noscript>
    <meta name="yandex-verification" content="b27e589abd600c8e" />
    <?$APPLICATION->ShowHead();?>
</head>
<body itemscope itemtype="https://schema.org/WebPage">
<?$APPLICATION->ShowPanel()?>

<!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=109724318', 'ym');

    ym(109724318, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/109724318" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->

<div class="wrapper">
    <header class="header" itemscope itemtype="http://schema.org/WPHeader">
        <div class="header__container container">
            <a href="/" class="header__logo" itemprop="url">
                <img src="/img/logo.svg" alt="Логотип Искра-Волга" itemprop="image">
            </a>
            <div class="header__menu menu">
                <div class="menu__content">
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "top",
                        array(
                            "ROOT_MENU_TYPE" => "top",
                            "MENU_CACHE_TYPE" => "N",
                            "MENU_CACHE_TIME" => "36",
                            "MENU_CACHE_USE_GROUPS" => "Y",
                            "MENU_THEME" => "site",
                            "CACHE_SELECTED_ITEMS" => "N",
                            "MENU_CACHE_GET_VARS" => array(),
                            "MAX_LEVEL" => "2",
                            "USE_EXT" => "N",
                            "DELAY" => "N",
                            "ALLOW_MULTI_SELECT" => "N",
                            "CHILD_MENU_TYPE" => "submenu"
                        )
                    ); ?>
                    <? if (!$isPageKonkurs && FALSE) { ?>
                        <a href="tel:<?=filter_var_custom($mainPhone, FILTER_SANITIZE_NUMBER_INT)?>" class="menu__phone icon-phone"><?=$mainPhone?></a>
                    <? } ?>
                </div>
            </div>
            <div class="header__actions">
                <? if ($isKonkurs) { ?>
                    <a href="/contest/" class="header__contest active">Конкурс</a>
                <? } ?>
                <? if (!$isPageKonkurs && FALSE) { ?>
                    <a href="tel:<?= filter_var_custom($mainPhone, FILTER_SANITIZE_NUMBER_INT) ?>"
                       class="header__phone icon-phone"><?= $mainPhone ?></a>
                <? } ?>
            </div>
            <button type="button" aria-label="Открыть мобильное меню" class="header__menu-toggler icon-menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>