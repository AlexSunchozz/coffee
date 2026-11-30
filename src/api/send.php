<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';
require_once COFFEE_PRIVATE . '/helpers/forms.php';
require_once COFFEE_PRIVATE . '/services/FormService.php';
require_once COFFEE_PRIVATE . '/services/TelegramService.php';
require_once COFFEE_PRIVATE . '/services/MailService.php';
require_once COFFEE_PRIVATE . '/services/SubmissionStore.php';

ini_set('display_errors', '0');
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function coffee_submit(): array
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        return [405, 'method'];
    }

    if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 32768) {
        return [413, 'size'];
    }
    $contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0]));
    if (!in_array($contentType, ['multipart/form-data', 'application/x-www-form-urlencoded'], true)) {
        return [415, 'content_type'];
    }
    if ($_FILES || ($_POST['website'] ?? null) !== '') {
        return [422, 'invalid'];
    }

    $type = $_POST['type'] ?? null;
    $csrf = $_POST['csrf'] ?? null;
    $request = $_POST['request_id'] ?? null;
    if (!is_string($type) || !is_string($csrf) || !is_string($request)
        || !preg_match('/^[a-f0-9]{32}$/D', $request)) {
        return [422, 'invalid'];
    }
    $token = coffee_form_token();
    if ($token === null || !hash_equals($token, $csrf)) {
        return [403, 'csrf'];
    }

    $schemas = require COFFEE_PRIVATE . '/config/forms.php';
    $schema = $schemas[$type] ?? null;
    $form = new FormService();
    $values = $schema === null ? null : $form->validate($_POST, $schema);
    if ($values === null) {
        return [422, 'invalid'];
    }

    $key = hash('sha256', "$token:$request");
    $store = new SubmissionStore();
    $cached = $store->reserve($_SERVER['REMOTE_ADDR'] ?? '', $key);
    if ($cached !== null) {
        return $cached;
    }

    $result = $form->deliver($schema, $values);
    $store->finish($key, $result);
    return $result;
}

try {
    [$status, $code] = coffee_submit();
} catch (Throwable) {
    error_log('[coffee] submission could not be completed');
    [$status, $code] = [503, 'unavailable'];
}

http_response_code($status);
if ($status === 429) {
    header('Retry-After: 600');
}
echo json_encode([
    'ok' => in_array($code, ['sent', 'partial'], true),
    'test' => $code === 'test',
    'code' => $code,
], JSON_THROW_ON_ERROR);
