(function () {
  'use strict';

  var HANDLER_URL = '/landing/ajax/b24-form-handler.php';
  var MIN_SECONDS_TO_SUBMIT = 3;

  function parseUtmParams() {
    var params = new URLSearchParams(window.location.search);
    var keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];
    var utm = {};

    keys.forEach(function (key) {
      utm[key] = params.get(key) || '';
    });

    return utm;
  }

  function ensureHiddenInput(form, name, value) {
    var input = form.querySelector('input[name="' + name + '"]');
    if (!input) {
      input = document.createElement('input');
      input.type = 'hidden';
      input.name = name;
      form.appendChild(input);
    }

    input.value = value;
  }

  function initForm(form) {
    ensureHiddenInput(form, 'sessid', window.landingBitrixSessid || '');
    ensureHiddenInput(form, 'landing_url', window.location.href);
    ensureHiddenInput(form, 'form_page', window.location.pathname);
    ensureHiddenInput(form, 'form_start_ts', String(Math.floor(Date.now() / 1000)));
    ensureHiddenInput(form, 'company_website', '');

    var utm = parseUtmParams();
    Object.keys(utm).forEach(function (key) {
      ensureHiddenInput(form, key, utm[key]);
    });
  }

  function showSuccess(form) {
    var successBox = form.querySelector('.js-successbox');
    var inputBox = form.querySelector('.t-form__inputsbox');
    var callbackName = form.getAttribute('data-success-callback');

    if (inputBox) {
      inputBox.style.display = 'none';
    }

    if (successBox) {
      successBox.style.display = 'block';
      successBox.classList.add('t-form__successbox');
    }

    if (callbackName && typeof window[callbackName] === 'function') {
      try {
        window[callbackName](form);
      } catch (e) {
        console.warn(e);
      }
    }
  }

  function showError(form, message) {
    var errorBoxes = form.querySelectorAll('.js-errorbox-all');
    var errorItems = form.querySelectorAll('.js-rule-error-all');

    errorBoxes.forEach(function (box) {
      box.style.display = 'block';
    });

    errorItems.forEach(function (item) {
      item.textContent = message || 'Ошибка отправки. Попробуйте еще раз.';
    });
  }

  function hideErrors(form) {
    form.querySelectorAll('.js-errorbox-all').forEach(function (box) {
      box.style.display = 'none';
    });
  }

  function submitForm(form) {
    hideErrors(form);

    var formData = new FormData(form);
    var startedAt = parseInt(formData.get('form_start_ts') || '0', 10);
    var elapsed = Math.floor(Date.now() / 1000) - startedAt;

    formData.set('form_elapsed_sec', String(elapsed));
    formData.set('minimum_elapsed_sec', String(MIN_SECONDS_TO_SUBMIT));

    return fetch(HANDLER_URL, {
      method: 'POST',
      credentials: 'same-origin',
      body: formData
    }).then(function (response) {
      return response.json();
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    var forms = document.querySelectorAll('form.js-form-proccess');
    forms.forEach(initForm);

    document.addEventListener('submit', function (event) {
      var form = event.target;
      if (!form || !form.matches('form.js-form-proccess')) {
        return;
      }

      event.preventDefault();
      if (form.dataset.sending === 'Y') {
        return;
      }
      form.dataset.sending = 'Y';

      submitForm(form)
        .then(function (result) {
          if (result && result.success) {
            showSuccess(form);
            return;
          }

          showError(form, result && result.error ? result.error : 'Не удалось отправить форму.');
        })
        .catch(function () {
          showError(form, 'Сервис временно недоступен.');
        })
        .finally(function () {
          form.dataset.sending = 'N';
        });
    }, true);
  });
})();
