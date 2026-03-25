<?php

/**
 * AJAX-обработчик формы обратной связи.
 *
 * Принимает POST-запрос, валидирует данные, сохраняет заявку
 * в инфоблок и отправляет почтовое событие.
 *
 * ID инфоблока «Обратная связь» — в реальном проекте вынести
 * в .settings.php или в административные настройки модуля.
 */

const FEEDBACK_IBLOCK_ID = 7;

// Подключение ядра без визуальной части
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use Bitrix\Main\Web\Json;

$request = Context::getCurrent()->getRequest();

// Только POST
if (!$request->isPost()) {
    sendJsonResponse(['success' => false, 'error' => 'Метод не поддерживается.'], 405);
}

// Проверка CSRF-токена
if (!check_bitrix_sessid()) {
    sendJsonResponse(['success' => false, 'error' => 'Недействительный токен сессии.'], 403);
}

// Сбор и очистка входных данных
$name    = trim((string)$request->getPost('name'));
$email   = trim((string)$request->getPost('email'));
$message = trim((string)$request->getPost('message'));

// Валидация
$errors = [];

if ($name === '') {
    $errors[] = 'Укажите имя.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Укажите корректный e-mail.';
}

if (mb_strlen($message) < 10) {
    $errors[] = 'Сообщение должно содержать не менее 10 символов.';
}

if (!empty($errors)) {
    sendJsonResponse(['success' => false, 'errors' => $errors], 422);
}

// Сохранение заявки
try {
    if (!Loader::includeModule('iblock')) {
        throw new \RuntimeException('Модуль iblock недоступен.');
    }

    $el = new CIBlockElement();

    $elementId = $el->Add([
        'IBLOCK_ID'       => FEEDBACK_IBLOCK_ID,
        'NAME'            => 'Заявка от ' . htmlspecialcharsEx($name),
        'ACTIVE'          => 'Y',
        'ACTIVE_FROM'     => ConvertTimeStamp(time(), 'FULL'),
        'PROPERTY_VALUES' => [
            'EMAIL'   => $email,
            'MESSAGE' => $message,
        ],
    ]);

    if (!$elementId) {
        throw new \RuntimeException($el->LAST_ERROR ?: 'Ошибка сохранения заявки.');
    }

    // Отправка почтового события (шаблон FEEDBACK_FORM должен существовать)
    \CEvent::Send('FEEDBACK_FORM', SITE_ID, [
        'AUTHOR'  => htmlspecialcharsEx($name),
        'EMAIL'   => htmlspecialcharsEx($email),
        'MESSAGE' => htmlspecialcharsEx($message),
    ]);

    sendJsonResponse(['success' => true, 'message' => 'Заявка отправлена.']);

} catch (\Throwable $e) {
    sendJsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}

/**
 * Формирует JSON-ответ, отдаёт HTTP-код и завершает скрипт.
 */
function sendJsonResponse(array $data, int $httpCode = 200): void
{
    http_response_code($httpCode);
    header('Content-Type: application/json');
    echo Json::encode($data);

    require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_after.php';
    die();
}
