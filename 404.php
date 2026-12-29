<?
include_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/urlrewrite.php');

CHTTP::SetStatus("404 Not Found");
@define("ERROR_404","Y");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle("404 Not Found");
?>
    <main class="page" itemprop="mainContentOfPage">
        <section class="not-found">
            <div class="not-found__container container">
                <div class="not-found__illustration">
                    <img src="/img/404.svg" width="435" height="245" class="not-found__img" alt="404" decoding="async">
                </div>
                <h1 class="not-found__title title">Страница не найдена</h1>
                <p class="not-found__lead">Попробуйте начать с&nbsp;<a href="/" class="not-found__link">главной страницы</a></p>
            </div>
        </section>

        <?include($_SERVER["DOCUMENT_ROOT"].SITE_TEMPLATE_PATH.'/includes/block404.php');?>

    </main>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>