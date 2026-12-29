import { isSmartCaptchaReady, requestSmartCaptchaToken, resetSmartCaptcha } from './smartcaptcha.js';

const getFormContext = (form) => {
	const dialog = form.closest('dialog, [id]');
	return {
		idФормы: form.id || null,
		idДиалога: dialog?.id || null,
		action: form.getAttribute('action') || null,
		естьКапча: form.hasAttribute('data-ya-captcha-form'),
	};
};

const summarizeFormData = (formData) => {
	const fields = [];
	const sensitive = new Set(['name', 'email', 'phone', 'comment', 'captcha']);

	for (const [key, value] of formData.entries()) {
		if (value instanceof File) {
			fields.push({
				поле: key,
				тип: 'файл',
				имяФайла: value.name,
				размер: value.size,
				пустой: !value.name,
			});
			continue;
		}

		const str = String(value ?? '');
		if (sensitive.has(key) || key === 'policy') {
			fields.push({ поле: key, заполнено: str.length > 0, длина: str.length });
		} else if (key === 'smart-token' || key === 'application_file_id') {
			fields.push({ поле: key, заполнено: str.length > 0, длина: str.length });
		} else {
			fields.push({ поле: key, заполнено: str.length > 0, длина: str.length });
		}
	}

	return fields;
};

const parseFormResponse = async (response) => {
	const contentType = response.headers.get("content-type") || "";
	console.log('[FormSubmit] разбор ответа сервера', {
		статус: response.status,
		ok: response.ok,
		contentType,
	});

	if (!contentType.includes("application/json")) {
		console.warn('[FormSubmit] ответ не JSON', { contentType, ok: response.ok });
		return { success: response.ok, error: response.ok ? "" : "Ошибка сервера" };
	}

	try {
		const data = await response.json();
		const success =
			data?.result === "ok" ||
			data?.success === true ||
			data?.STATUS === "success" ||
			data?.status === "success";
		const error =
			data?.error ??
			data?.ERROR ??
			data?.message ??
			data?.MESSAGE ??
			(!success ? "Ошибка сервера" : "");

		console.log('[FormSubmit] JSON разобран', {
			result: data?.result,
			success: data?.success,
			STATUS: data?.STATUS,
			status: data?.status,
			успех: Boolean(success),
			ошибка: String(error || ""),
		});

		return { success: Boolean(success), error: String(error || "") };
	} catch (e) {
		console.error('[FormSubmit] не удалось разобрать JSON', { сообщение: e?.message });
		return { success: false, error: "Некорректный ответ сервера" };
	}
};

const isFileAttachValid = (input) => {
	const attach = input.closest("[data-file-attach]");
	const state = attach?.dataset.state;
	const fileId = attach?.querySelector("[data-file-attach-id]")?.value;
	const hasUploadUrl = Boolean(attach?.dataset.uploadUrl);
	const hasFile = Boolean(input.files && input.files.length > 0);

	if (state === "loading" || state === "error") return false;

	// AJAX-режим: к отправке нужен только токен (file id)
	if (hasUploadUrl) {
		return state === "ready" && Boolean(fileId);
	}

	return hasFile || (state === "ready" && (Boolean(fileId) || Boolean(attach?.fileAttach?.getFile?.())));
};

export const formSubmit = () => {
	const forms = document.querySelectorAll("form");

	forms.forEach((form) => {
		if (form.classList.contains('configurator') || form.classList.contains('search')) return;

		form.addEventListener("submit", formSend);

		if (!form.querySelector('[name="captcha"]')) {
			form.insertAdjacentHTML("beforeend", `<input type="hidden" name="captcha" value="${navigator.userAgent}"/>`);
		}

		const inputs = form.querySelectorAll('[data-required]');
		inputs.forEach(input => {
			input.addEventListener('blur', () => {
				validateField(input);
				toggleButtonState(form);
			});

			input.addEventListener('input', () => {
				if (input.classList.contains('_error')) {
					validateField(input);
				}
				toggleButtonState(form);
			});

			if (input.type === 'checkbox' || input.type === 'file') {
				input.addEventListener('change', () => {
					validateField(input);
					toggleButtonState(form);
				});
			}
		});
	});

	async function formSend(e) {
		e.preventDefault();
		const form = e.target;
		const submitBtn = form.querySelector('.form__submit');
		const currentUrl = form.getAttribute("action");
		const ctx = getFormContext(form);

		console.log('[FormSubmit] старт отправки', ctx);

		const isFormValid = validateForm(form);

		if (!isFormValid) {
			const failed = [];
			form.querySelectorAll("[data-required]").forEach((input) => {
				if (!validateField(input)) {
					failed.push({
						поле: input.name || input.type,
						тип: input.type,
						причина: getValidationReason(input),
					});
				}
			});
			console.warn('[FormSubmit] валидация не пройдена', { ...ctx, ошибки: failed });
			return;
		}

		console.log('[FormSubmit] валидация успешна', ctx);

		try {
			if (form.hasAttribute('data-ya-captcha-form')) {
				const captchaReady = isSmartCaptchaReady();
				console.log('[FormSubmit] проверка капчи', { готова: captchaReady });

				if (!captchaReady) {
					console.warn('[FormSubmit] капча не готова, показан alert');
					alert('Подождите, загружается защита формы');
					return;
				}

				console.log('[FormSubmit] запрос токена капчи');
				const token = await requestSmartCaptchaToken();
				const tokenInput = form.querySelector('[name="smart-token"]');

				console.log('[FormSubmit] токен капчи получен', {
					длинаТокена: typeof token === 'string' ? token.length : 0,
					полеНайдено: Boolean(tokenInput),
				});

				if (tokenInput) {
					tokenInput.value = token;
					console.log('[FormSubmit] smart-token записан в форму');
				} else {
					console.error('[FormSubmit] поле smart-token не найдено');
				}
			}

			form.classList.add("_sending");
			if (submitBtn) submitBtn.classList.add("_loading");

			const formData = new FormData(form);
			console.log('[FormSubmit] отправка fetch', {
				url: currentUrl,
				поля: summarizeFormData(formData),
			});

			const response = await fetch(currentUrl, {
				method: "POST",
				body: formData,
				headers: {
					"X-Requested-With": "XMLHttpRequest",
				},
			});

			console.log('[FormSubmit] ответ fetch', {
				статус: response.status,
				ok: response.ok,
				contentType: response.headers.get("content-type") || "",
			});

			const result = await parseFormResponse(response);

			if (result.success) {
				form.reset();
				toggleButtonState(form);
				showModal("#success");
				console.log('[FormSubmit] отправка успешна', { модалка: '#success' });

				const shouldReachGoal =
					form.closest("#contest") &&
					document.querySelector(".page--contest") &&
					typeof ym === "function";

				if (shouldReachGoal) {
					ym(109724318, "reachGoal", "contest-form-send");
					console.log('[FormSubmit] цель Метрики отправлена', { цель: 'contest-form-send' });
				} else {
					console.log('[FormSubmit] цель Метрики пропущена', {
						формаКонкурса: Boolean(form.closest("#contest")),
						страницаКонкурса: Boolean(document.querySelector(".page--contest")),
						естьYm: typeof ym === "function",
					});
				}
			} else {
				throw new Error(result.error || "Ошибка сервера");
			}
		} catch (error) {
			const isCaptchaError =
				form.hasAttribute('data-ya-captcha-form') &&
				error?.message &&
				/капч|защит|captcha/i.test(error.message);

			console.error('[FormSubmit] ошибка отправки', {
				имя: error?.name,
				сообщение: error?.message,
				ошибкаКапчи: isCaptchaError,
			});

			if (isCaptchaError) {
				alert(error.message);
			} else {
				showModal("#error");
			}
		} finally {
			console.log('[FormSubmit] завершение (finally)', {
				...ctx,
				сбросКапчи: form.hasAttribute('data-ya-captcha-form'),
			});

			form.classList.remove("_sending");
			form.reset();
			if (submitBtn) {
				submitBtn.setAttribute('disabled', 'disabled');
				submitBtn.classList.remove("_loading");
			}

			if (form.hasAttribute('data-ya-captcha-form')) {
				resetSmartCaptcha();
			}
		}
	}

	function getValidationReason(input) {
		if (input.matches("[name='email']")) return 'некорректный_email';
		if (input.matches("[type='checkbox']")) return 'не_отмечен';
		if (input.matches("[type='tel']")) return 'некорректный_телефон';
		if (input.matches("[type='file']")) {
			const attach = input.closest("[data-file-attach]");
			return `состояние_файла:${attach?.dataset.state || 'неизвестно'}`;
		}
		return 'пустое';
	}

	function validateField(input) {
		let isFieldValid = true;

		if (input.matches("[name='email']")) {
			isFieldValid = emailTest(input.value);
		} else if (input.matches("[type='checkbox']")) {
			isFieldValid = input.checked;
		} else if (input.matches("[type='tel']")) {
			isFieldValid = phoneTest(input.value);
		} else if (input.matches("[type='file']")) {
			isFieldValid = isFileAttachValid(input);
		} else {
			isFieldValid = input.value.trim() !== "";
		}

		if (input.matches("[type='file']") && input.closest("[data-file-attach]")) {
			formRemoveError(input);
			return isFieldValid;
		}

		if (!isFieldValid) {
			formAddError(input);
		} else {
			formRemoveError(input);
		}

		return isFieldValid;
	}

	function validateForm(form) {
		let errorCount = 0;
		const inputs = form.querySelectorAll("[data-required]");
		inputs.forEach(input => {
			if (!validateField(input)) {
				errorCount++;
			}
		});
		return errorCount === 0;
	}

	function toggleButtonState(form) {
		const submitBtn = form.querySelector('.form__submit');
		if (!submitBtn) return;

		let isInvalid = false;
		const inputs = form.querySelectorAll("[data-required]");

		inputs.forEach(input => {
			if (input.matches("[name='email']")) {
				if (!emailTest(input.value)) isInvalid = true;
			} else if (input.matches("[type='checkbox']")) {
				if (!input.checked) isInvalid = true;
			} else if (input.matches("[type='tel']")) {
				if (!phoneTest(input.value)) isInvalid = true;
			} else if (input.matches("[type='file']")) {
				if (!isFileAttachValid(input)) isInvalid = true;
			} else if (input.value.trim() === "") {
				isInvalid = true;
			}
		});

		submitBtn.disabled = isInvalid;
	}

	function formAddError(input) {
		input.classList.add("_error");
		input.parentElement.classList.add("_error");
	}

	function formRemoveError(input) {
		input.classList.remove("_error");
		input.parentElement.classList.remove("_error");
	}

	function emailTest(email) {
		return /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/.test(String(email).toLowerCase());
	}

	function phoneTest(phone) {
		const cleaned = phone.replace(/\D/g, '');
		return cleaned.length >= 10 && /^[1-9]\d{9,14}$/.test(cleaned);
	}

	function showModal(id) {
		console.log('[FormSubmit] показ модалки', {
			id,
			естьFancybox: typeof Fancybox !== "undefined",
		});
		if (typeof Fancybox !== "undefined") {
			Fancybox.close(true);
			Fancybox.show([{ src: id, type: "inline" }], {
				dragToClose: false,
				mainClass: "custom-modal",
			});
		}
	}
};
