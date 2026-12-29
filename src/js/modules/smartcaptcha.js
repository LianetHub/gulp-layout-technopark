let widgetId = null;
let pendingResolve = null;
let pendingReject = null;
let pendingTimer = null;

function clearSmartTokens() {
	const inputs = document.querySelectorAll('input[name="smart-token"]');
	console.log('[SmartCaptcha] очистка smart-token полей', { количествоПолей: inputs.length });
	inputs.forEach((input) => {
		input.value = '';
	});
}

function clearPending() {
	const hadPending = Boolean(pendingResolve || pendingReject || pendingTimer);
	if (hadPending) {
		console.log('[SmartCaptcha] сброс ожидающего запроса', {
			былResolve: Boolean(pendingResolve),
			былReject: Boolean(pendingReject),
			былТаймер: Boolean(pendingTimer),
		});
	}

	pendingResolve = null;
	pendingReject = null;

	if (pendingTimer) {
		clearTimeout(pendingTimer);
		pendingTimer = null;
	}
}

function handleCaptchaCallback(token) {
	const tokenLength = typeof token === 'string' ? token.length : 0;
	console.log('[SmartCaptcha] получен callback', {
		естьОжидающийЗапрос: Boolean(pendingResolve),
		типТокена: typeof token,
		длинаТокена: tokenLength,
		токенЕсть: tokenLength > 0,
	});

	if (!pendingResolve) {
		console.warn('[SmartCaptcha] callback без ожидающего запроса');
		return;
	}

	const resolve = pendingResolve;
	const reject = pendingReject;
	clearPending();

	if (typeof token === 'string' && token.length > 0) {
		console.log('[SmartCaptcha] токен успешно получен', { длинаТокена: tokenLength });
		resolve(token);
		return;
	}

	console.error('[SmartCaptcha] пустой или некорректный токен', {
		типТокена: typeof token,
		длинаТокена: tokenLength,
	});
	reject(new Error('Не удалось пройти проверку. Попробуйте ещё раз.'));
}

function handleNetworkError() {
	console.error('[SmartCaptcha] ошибка сети (network-error)', {
		естьОжидающийЗапрос: Boolean(pendingReject),
		widgetId,
		онлайн: navigator.onLine,
		apiДоступно: typeof window.smartCaptcha !== 'undefined',
	});

	if (!pendingReject) return;

	const reject = pendingReject;
	clearPending();
	reject(new Error('Ошибка сети при проверке капчи. Попробуйте ещё раз.'));
}

function handleTokenExpired() {
	console.warn('[SmartCaptcha] токен истёк (token-expired)', { widgetId });
	clearSmartTokens();
}

export function initSmartCaptcha(sitekey) {
	const sitekeyStr = String(sitekey ?? '');
	console.log('[SmartCaptcha] старт инициализации', {
		apiДоступно: Boolean(window.smartCaptcha),
		онлайн: navigator.onLine,
		длинаSitekey: sitekeyStr.length,
		превьюSitekey: sitekeyStr.slice(0, 8),
	});

	if (!window.smartCaptcha) {
		console.error('[SmartCaptcha] инициализация прервана: window.smartCaptcha отсутствует');
		return false;
	}

	widgetId = window.smartCaptcha.render('captcha-container', {
		sitekey,
		invisible: true,
		callback: handleCaptchaCallback,
	});

	console.log('[SmartCaptcha] виджет отрисован', { widgetId });

	window.smartCaptcha.subscribe(widgetId, 'token-expired', handleTokenExpired);
	window.smartCaptcha.subscribe(widgetId, 'network-error', handleNetworkError);
	console.log('[SmartCaptcha] подписки оформлены', {
		события: ['token-expired', 'network-error'],
		widgetId,
	});

	return true;
}

export function isSmartCaptchaReady() {
	return Boolean(window.smartCaptcha && widgetId !== null);
}

export function resetSmartCaptcha() {
	console.log('[SmartCaptcha] сброс', {
		готова: isSmartCaptchaReady(),
		widgetId,
		естьОжидающийЗапрос: Boolean(pendingResolve || pendingReject),
	});

	clearPending();
	clearSmartTokens();

	if (isSmartCaptchaReady()) {
		window.smartCaptcha.reset(widgetId);
		console.log('[SmartCaptcha] вызван reset виджета', { widgetId });
	}
}

export function requestSmartCaptchaToken(timeout = 30000) {
	return new Promise((resolve, reject) => {
		const ready = isSmartCaptchaReady();
		console.log('[SmartCaptcha] запрос токена', {
			таймаутМс: timeout,
			widgetId,
			готова: ready,
			apiДоступно: Boolean(window.smartCaptcha),
			онлайн: navigator.onLine,
		});

		if (!ready) {
			console.error('[SmartCaptcha] капча ещё не готова');
			reject(new Error('Подождите, загружается защита формы'));
			return;
		}

		clearPending();
		pendingResolve = resolve;
		pendingReject = reject;

		pendingTimer = setTimeout(() => {
			if (!pendingReject) return;

			console.error('[SmartCaptcha] таймаут ожидания токена', {
				таймаутМс: timeout,
				widgetId,
				онлайн: navigator.onLine,
			});
			const rejectFn = pendingReject;
			clearPending();
			rejectFn(new Error('Не удалось пройти проверку. Попробуйте ещё раз.'));
		}, timeout);

		console.log('[SmartCaptcha] вызов execute', { widgetId });
		window.smartCaptcha.execute(widgetId);
	});
}
