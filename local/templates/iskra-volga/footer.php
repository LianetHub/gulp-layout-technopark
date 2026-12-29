<?php
/** @var $mainPhone */
/** @var $isPageKonkurs */
?>
<footer class="footer" itemscope itemtype="http://schema.org/WPFooter">
    <div class="footer__container container" itemscope itemtype="http://schema.org/Organization" itemid="#main-org">
        <meta itemprop="name" content="Технопарк «Искра-Волга»">
        <div class="footer__main">
            <a href="/" class="footer__logo" itemprop="url">
                <img src="/img/logo-white.svg" alt="Логотип" itemprop="logo">
            </a>
            <p class="footer__copyright">© <?=date('Y')?> Технопарк «Искра-Волга»</p>
            <a href="https://proudly.ru/" class="footer__prod" target="_blank" rel="noopener noreferrer nofollow"> Разработка сайта <img src="/img/prod-logo.svg" width="59" height="15" alt="Разработка сайта Proudly" loading="lazy">
            </a>
        </div>
        <div class="footer__contacts">
            <? if (!$isPageKonkurs && FALSE) { ?>
                <div class="footer__contacts-links">
                    <a href="tel:<?= filter_var_custom($mainPhone, FILTER_SANITIZE_NUMBER_INT) ?>"
                       class="footer__contacts-link" itemprop="telephone"><?= $mainPhone ?></a>
                    <a href="mailto:<?= \COption::GetOptionString("askaron.settings", "UF_EMAIL") ?>"
                       class="footer__contacts-link" itemprop="email"
                       target="_blank"><?= \COption::GetOptionString("askaron.settings", "UF_EMAIL") ?></a>
                </div>
            <? } ?>
            <address class="footer__address" itemprop="address" itemscope itemtype="http://schema.org/PostalAddress">
                <?=\COption::GetOptionString( "askaron.settings", "UF_ADDRESS")?>
            </address>
        </div>
        <div class="footer__side">
            <nav aria-label="Меню в подвале" class="footer__menu" itemscope itemtype="http://schema.org/SiteNavigationElement">
                <ul class="footer__menu-list">
                    <li class="footer__menu-item">
                        <a href="/" class="footer__menu-link" itemprop="url">
                            <span itemprop="name">Главная</span>
                        </a>
                    </li>
                    <li class="footer__menu-item">
                        <a href="/about/" class="footer__menu-link" itemprop="url">
                            <span itemprop="name">О технопарке</span>
                        </a>
                    </li>
                    <li class="footer__menu-item">
                        <a href="/university/" class="footer__menu-link" itemprop="url">
                            <span itemprop="name">Обучение</span>
                        </a>
                    </li>
                </ul>
            </nav>
            <a href="/policy/" rel="nofollow" class="footer__policy" target="_blank">Политика конфиденциальности</a>
        </div>
    </div>
</footer>
<dialog id="callback" class="popup" aria-labelledby="callback-modal-title">
    <h2 id="callback-modal-title" class="popup__title title-sm">Напишите нам, и мы свяжемся с вами</h2>
    <form action="/ajax/send.php" method="post" class="popup__form form" data-ya-captcha-form>
        <div class="form__field">
            <input type="text" name="name" autocomplete="name" class="form__control" placeholder="Контактное лицо" data-required>
            <span class="form__error">Введите ваше имя</span>
        </div>
        <div class="form__field">
            <input type="email" name="email" autocomplete="email" class="form__control" placeholder="Email" data-required>
            <span class="form__error">Введите корректный email</span>
        </div>
        <div class="form__field">
            <textarea name="comment" class="form__control" placeholder="Комментарий"></textarea>
        </div>
        <input type="hidden" name="smart-token" value="">
        <button type="submit" class="form__submit btn btn-primary" disabled>Отправить</button>
        <label class="form__checkbox checkbox">
            <input type="checkbox" name="policy" class="checkbox__input hidden" hidden data-required>
            <span class="checkbox__content">Нажимая на кнопку, Вы даете согласие на <a href="/policy/" target="_blank">обработку персональных данных</a></span>
            <span class="form__error">Необходимо согласие</span>
        </label>
    </form>
</dialog>
<dialog id="contest" class="popup popup--contest" aria-labelledby="contest-modal-title">
    <h2 id="contest-modal-title" class="popup__title title-sm">Подать заявку на участие</h2>
    <form action="/ajax/contest.php" method="post" enctype="multipart/form-data" class="popup__form form" data-ya-captcha-form>
        <div class="form__field">
            <input type="text" name="name" autocomplete="name" class="form__control" placeholder="ФИО" data-required>
            <span class="form__error">Введите ФИО</span>
        </div>
        <div class="form__field">
            <input type="email" name="email" autocomplete="email" class="form__control" placeholder="Email" data-required>
            <span class="form__error">Введите корректный email</span>
        </div>
        <div class="form__field">
            <input type="tel" name="phone" autocomplete="tel" class="form__control" placeholder="Телефон">
            <span class="form__error">Введите корректный телефон</span>
        </div>
        <div class="form__attach file-attach" data-file-attach data-state="empty" data-max-size="10" data-hint="PPTX, PDF до 10 МБ" data-accept=".pptx,.pdf" data-upload-url="/ajax/upload.php" data-file-id-name="application_file_id">
            <span class="file-attach__label">Прикрепить заявку</span>
            <input type="file" name="application" class="file-attach__input hidden" hidden accept=".pptx,.pdf,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/pdf" data-required>
            <input type="hidden" name="application_file_id" value="" data-file-attach-id>
            <div class="file-attach__area" data-file-attach-area></div>
        </div>
        <input type="hidden" name="smart-token" value="">
        <input type="hidden" name="form-title" value="Подать заявку на участие">
        <label class="form__checkbox checkbox">
            <input type="checkbox" name="policy" class="checkbox__input hidden" hidden data-required>
            <span class="checkbox__content">Я даю согласие на обработку <a href="/policy/">персональных данных</a></span>
            <span class="form__error">Необходимо согласие</span>
        </label>
        <button type="submit" class="form__submit btn btn-primary" disabled>Отправить</button>
    </form>
</dialog>
<dialog id="success" class="popup" aria-labelledby="success-modal-title">
    <div class="popup__icon">
        <img src="/img/icons/success.svg" alt="Иконка">
    </div>
    <h2 id="success-modal-title" class="popup__title title-sm">Спасибо!</h2>
    <p class="popup__subtitle">Мы свяжемся с вами в ближайшее время.</p>
</dialog>
<dialog id="error" class="popup" aria-labelledby="error-modal-title">
    <div class="popup__icon">
        <img src="/img/icons/error.svg" alt="Иконка">
    </div>
    <h2 id="error-modal-title" class="popup__title title-sm">Ошибка</h2>
    <p class="popup__subtitle">Что-то пошло не так. Попробуйте позже.</p>
</dialog> <!-- plugins -->
<script defer src="/js/libs/swiper-bundle.min.js?_v=<?=asset_ver('/js/libs/swiper-bundle.min.js')?>"></script>
<script defer src="/js/libs/fancybox.umd.js?_v=<?=asset_ver('/js/libs/fancybox.umd.js')?>"></script>
<!-- plugins -->
<script src="/js/app.min.js?_v=<?=asset_ver('/js/app.min.js')?>"></script>
<style>.SmartCaptcha-Shield {display: none}</style>
<div id="captcha-container" style="display:none" aria-hidden="true"></div>
<script src="https://smartcaptcha.yandexcloud.net/captcha.js?render=onload&onload=onSmartCaptchaLoad&_v=20260611140032" defer></script>
<script>
    function onSmartCaptchaLoad() {
        var hasInit = typeof window.initSmartCaptcha === 'function';
        var hasApi = typeof window.smartCaptcha !== 'undefined';
        console.log('[SmartCaptcha] скрипт загружен (onload)', {
            естьInit: hasInit,
            apiДоступно: hasApi,
            онлайн: navigator.onLine
        });

        if (hasInit) {
            window.initSmartCaptcha('ysc1_OPmVV4ebNJxpanfT2xc3YkiNNkiq85yEWdMowfSl77c6cef7');
        } else {
            console.error('[SmartCaptcha] onload: initSmartCaptcha ещё нет на window (гонка скриптов?)');
        }
    }
</script>
</div>
</body>

</html>