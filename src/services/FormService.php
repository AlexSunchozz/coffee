<?php
declare(strict_types=1);

defined('COFFEE_PRIVATE') || exit;

final class FormService
{
    public function validate(array $input, array $schema): ?array
    {
        $system = ['type', 'csrf', 'request_id', 'website', 'consent'];
        if (array_diff(array_keys($input), $system, array_keys($schema['fields']))) {
            return null;
        }
        if ($schema['consent'] && ($input['consent'] ?? null) !== '1') {
            return null;
        }

        $values = [];
        foreach ($schema['fields'] as $name => $field) {
            $value = $input[$name] ?? '';
            if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')
                || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value)) {
                return null;
            }

            $value = trim($value);
            if (mb_strlen($value, 'UTF-8') > $field['max'] || ($field['required'] && $value === '')) {
                return null;
            }
            if ($value !== '' && !$this->matchesType($value, $field['type'])) {
                return null;
            }
            if (isset($field['options']) && !array_key_exists($value, $field['options'])) {
                return null;
            }
            $values[$name] = $value;
        }
        return $values;
    }

    private function matchesType(string $value, string $type): bool
    {
        return match ($type) {
            'email' => filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
            'tel' => preg_match('/^\+?[0-9 ().-]{5,32}$/D', $value) === 1
                && preg_match('/[0-9].*[0-9].*[0-9].*[0-9].*[0-9]/', $value) === 1,
            'text' => strpbrk($value, "\r\n\t") === false,
            'textarea' => true,
            default => false,
        };
    }

    public function deliver(array $schema, array $values): array
    {
        $subject = $schema['subject'];
        $lines = [];
        foreach ($values as $name => $value) {
            $field = $schema['fields'][$name];
            $lines[] = $field['label'] . ': ' . ($field['options'][$value] ?? $value);
        }
        if ($schema['consent']) {
            $lines[] = 'Согласие получено';
        }
        $message = implode("\n", $lines);
        $channels = [];

        if (coffee_enabled('TELEGRAM_ENABLED')) {
            $channels['telegram'] = static fn () => (new TelegramService())->send($subject . "\n\n" . $message);
        }
        if (coffee_enabled('SMTP_ENABLED')) {
            $channels['smtp'] = static fn () => (new MailService())->send($subject, $message);
        }
        if (!$channels) {
            if (coffee_env('APP_ENV', 'production') === 'development' && coffee_enabled('FORM_TEST_MODE')) {
                return [200, 'test'];
            }
            return [503, 'disabled'];
        }

        $sent = 0;
        foreach ($channels as $channel => $send) {
            try {
                $send();
                ++$sent;
            } catch (Throwable) {
                error_log('[coffee] delivery failed: ' . $channel);
            }
        }
        if ($sent === 0) {
            return [502, 'delivery_unknown'];
        }
        return [200, $sent === count($channels) ? 'sent' : 'partial'];
    }
}
