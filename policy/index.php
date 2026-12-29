<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Политика конфиденциальности");
?>
    <main class="page" role="main" itemprop="mainContentOfPage">
        <section class="policy">
            <div class="container">
                <h1 class="policy__title title"> Политика обработки персональных данных </h1>
                <div class="policy__content typography-block">
                    <?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array( "AREA_FILE_SHOW" => "file", "PATH" => "/includes/policy.php", "EDIT_TEMPLATE" => "", "COMPOSITE_FRAME_MODE" => "A", "COMPOSITE_FRAME_TYPE" => "AUTO" ), false );?>
                </div>
            </div>
        </section>
    </main>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>