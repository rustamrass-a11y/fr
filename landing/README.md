# Интеграция Tilda-лендинга в 1С-Битрикс

## Пути и структура
- Страница лендинга: `/landing/index.php`
- Обработчик отправки форм/квиза в Bitrix24: `/landing/ajax/b24-form-handler.php`
- JS-интеграция форм: `/landing/js/landing-b24-integration.js`
- REST-клиент Bitrix24: `/landing/lib/B24LeadSender.php`
- Экспортные ассеты Tilda:
  - `/landing/css/*`
  - `/landing/js/*`
  - `/landing/files/page103414686body.html`
- Картинки должны лежать в `/landing/images/*` (папка добавляется отдельно)

## Что настроено
1. Лендинг из Tilda подключен как отдельная страница с ручным подключением CSS/JS через `Bitrix\Main\Page\Asset`.
2. Общий шаблон сайта не используется: страница рендерится из `prolog_before/epilog_after`, это уменьшает конфликты с глобальными стилями/скриптами.
3. Все формы `form.js-form-proccess` перехватываются единым JS-обработчиком и отправляются на локальный бэкенд.

## Интеграция с Bitrix24 CRM

### Метод
- REST webhook (входящий вебхук Bitrix24)
- Переменная окружения для настройки: `B24_WEBHOOK_URL`
- Вызываемый метод: `crm.lead.add`

### Объект CRM
- По умолчанию создается **Лид**.

### Маппинг полей
- `TITLE` = `Заявка с лендинга`
- `NAME` = поле формы, похожее на `Имя / Name`
- `PHONE` = поле формы, похожее на `Телефон / Phone / WhatsApp`
- `EMAIL` = поле формы, похожее на `Email / E-mail`
- `COMMENTS` = комментарий + расшифровка ответов квиза + URL + UTM
- `SOURCE_DESCRIPTION` = URL страницы лендинга
- `UTM_SOURCE`, `UTM_MEDIUM`, `UTM_CAMPAIGN`, `UTM_CONTENT`, `UTM_TERM` = из query string URL

### Квиз
- Ответы всех шагов квиза отправляются в `COMMENTS`:
  - как список `Вопрос: Ответ`
  - вместе с контактными данными и UTM
- Если нужны кастомные поля (`UF_CRM_*`), добавьте их в массив `$leadFields` в `/landing/ajax/b24-form-handler.php`.

## Валидация и защита
- Frontend:
  - обязательные проверки Tilda сохраняются
  - отправка идет только после заполнения формы
- Backend:
  - CSRF: `check_bitrix_sessid()`
  - антибот: honeypot `company_website` (должно быть пусто)
  - anti-fast-submit: минимальное время заполнения формы (`minimum_elapsed_sec`)
  - обязательный контакт: должен быть `телефон` или `email`

## Важно перед запуском
1. Установить `B24_WEBHOOK_URL` в окружении PHP/веб-сервера.
2. Добавить папку изображений в `/landing/images` из исходного экспорта.
3. Проверить, что вебхук имеет права на CRM (добавление лидов).
4. При необходимости поменять создание Лида на Сделку (`crm.deal.add`) в `B24LeadSender`/handler.
