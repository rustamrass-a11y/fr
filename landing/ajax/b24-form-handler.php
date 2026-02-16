<?php

define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('DisableEventsCheck', true);

use Bitrix\Main\Context;
use Bitrix\Main\Web\Json;
use Landing\B24LeadSender;

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/landing/lib/B24LeadSender.php';

header('Content-Type: application/json; charset=UTF-8');

function landingRespond(array $data): void
{
    echo Json::encode($data, JSON_UNESCAPED_UNICODE);
    require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_after.php';
    exit;
}

$request = Context::getCurrent()->getRequest();
if (!$request->isPost()) {
    landingRespond(['success' => false, 'error' => 'Метод не поддерживается']);
}

if (!check_bitrix_sessid()) {
    landingRespond(['success' => false, 'error' => 'CSRF проверка не пройдена']);
}

if (trim((string)$request->getPost('company_website')) !== '') {
    landingRespond(['success' => false, 'error' => 'Спам-защита']);
}

$elapsed = (int)$request->getPost('form_elapsed_sec');
$minElapsed = (int)$request->getPost('minimum_elapsed_sec');
if ($elapsed < max(1, $minElapsed)) {
    landingRespond(['success' => false, 'error' => 'Форма отправлена слишком быстро']);
}

$rawPost = $request->getPostList()->toArray();
$technicalFields = [
    'sessid', 'landing_url', 'form_page', 'form_start_ts', 'form_elapsed_sec', 'minimum_elapsed_sec',
    'company_website', 'tildaspec-formname', 'formservices[]',
];

$normalized = [];
foreach ($rawPost as $key => $value) {
    if (in_array($key, $technicalFields, true)) {
        continue;
    }

    if (is_array($value)) {
        $value = implode(', ', array_map('trim', $value));
    }

    $cleanKey = trim((string)$key);
    $cleanValue = trim((string)$value);

    if ($cleanKey !== '' && $cleanValue !== '') {
        $normalized[$cleanKey] = $cleanValue;
    }
}

$name = '';
$phone = '';
$email = '';
$message = '';
$quizAnswers = [];

foreach ($normalized as $fieldName => $fieldValue) {
    $lower = mb_strtolower($fieldName);

    if ($name === '' && preg_match('/имя|name/u', $lower)) {
        $name = $fieldValue;
        continue;
    }

    if ($phone === '' && preg_match('/телефон|phone|whatsapp/u', $lower)) {
        $phone = $fieldValue;
        continue;
    }

    if ($email === '' && preg_match('/email|e-mail|почт/u', $lower)) {
        $email = $fieldValue;
        continue;
    }

    if ($message === '' && preg_match('/сообщ|коммент|message/u', $lower)) {
        $message = $fieldValue;
        continue;
    }

    $quizAnswers[] = sprintf('%s: %s', $fieldName, $fieldValue);
}

if ($phone === '' && $email === '') {
    landingRespond(['success' => false, 'error' => 'Укажите телефон или email']);
}

$landingUrl = (string)$request->getPost('landing_url');
$formPage = (string)$request->getPost('form_page');
$utm = [
    'utm_source' => (string)$request->getPost('utm_source'),
    'utm_medium' => (string)$request->getPost('utm_medium'),
    'utm_campaign' => (string)$request->getPost('utm_campaign'),
    'utm_content' => (string)$request->getPost('utm_content'),
    'utm_term' => (string)$request->getPost('utm_term'),
];

$comments = [];
if ($message !== '') {
    $comments[] = 'Комментарий: ' . $message;
}
if (!empty($quizAnswers)) {
    $comments[] = "Ответы квиза:\n- " . implode("\n- ", $quizAnswers);
}
$comments[] = 'URL страницы: ' . ($landingUrl !== '' ? $landingUrl : $formPage);
$comments[] = 'UTM: ' . implode(', ', array_map(static fn($k, $v) => $k . '=' . $v, array_keys($utm), $utm));

$leadFields = [
    'TITLE' => 'Заявка с лендинга',
    'NAME' => $name,
    'PHONE' => $phone !== '' ? [['VALUE' => $phone, 'VALUE_TYPE' => 'WORK']] : [],
    'EMAIL' => $email !== '' ? [['VALUE' => $email, 'VALUE_TYPE' => 'WORK']] : [],
    'COMMENTS' => implode("\n\n", $comments),
    'SOURCE_DESCRIPTION' => 'Лендинг: ' . ($landingUrl !== '' ? $landingUrl : $formPage),
    'UTM_SOURCE' => $utm['utm_source'],
    'UTM_MEDIUM' => $utm['utm_medium'],
    'UTM_CAMPAIGN' => $utm['utm_campaign'],
    'UTM_CONTENT' => $utm['utm_content'],
    'UTM_TERM' => $utm['utm_term'],
];

$webhookUrl = (string)(getenv('B24_WEBHOOK_URL') ?: '');
$sender = new B24LeadSender($webhookUrl);

if (!$sender->isConfigured()) {
    landingRespond(['success' => false, 'error' => 'Не настроен B24_WEBHOOK_URL']);
}

$result = $sender->sendLead($leadFields);
landingRespond($result);
