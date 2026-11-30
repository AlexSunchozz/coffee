<?php
declare(strict_types=1);

defined('COFFEE_PRIVATE') || exit;

/** One local store for a shared-hosting instance. Persist only counters, opaque keys and delivery status. */
final class SubmissionStore
{
    private const RETENTION = 86400;
    private string $directory;

    public function __construct()
    {
        $configured = coffee_env('APP_STORAGE_DIR');
        $directory = $configured ?: dirname(COFFEE_ROOT) . '/var';
        if ($configured !== '' && !is_dir($directory)) {
            throw new RuntimeException('Configured storage directory must already exist');
        }
        $parent = realpath(dirname($directory));
        if ($parent === false || !coffee_outside_public($parent . DIRECTORY_SEPARATOR . basename($directory))) {
            throw new RuntimeException('Application storage must be outside the document root');
        }
        if (!is_dir($directory) && !@mkdir($directory, 0700) && !is_dir($directory)) {
            throw new RuntimeException('Cannot create private application storage');
        }
        $resolved = realpath($directory);
        if ($resolved === false || !coffee_outside_public($resolved)) {
            throw new RuntimeException('Application storage must be outside the document root');
        }
        $this->directory = $resolved;
    }

    public function reserve(string $ip, string $key): ?array
    {
        return $this->transaction(function (array &$state) use ($ip, $key): ?array {
            if (isset($state['requests'][$key])) {
                return $state['requests'][$key]['result'];
            }

            $now = time();
            $ipKey = hash('sha256', $ip);
            $attempts = $state['rates'][$ipKey]['count'] ?? 0;
            if ($attempts >= 5 || count($state['requests']) >= 10000) {
                return [429, 'limited'];
            }
            $state['rates'][$ipKey] = [
                'count' => $attempts + 1,
                'expires' => $state['rates'][$ipKey]['expires'] ?? $now + 600,
            ];

            $state['requests'][$key] = ['result' => [409, 'pending'], 'expires' => $now + self::RETENTION];
            return null;
        });
    }

    public function finish(string $key, array $result): void
    {
        $this->transaction(static function (array &$state) use ($key, $result): void {
            $state['requests'][$key] = ['result' => $result, 'expires' => time() + self::RETENTION];
        });
    }

    private function transaction(callable $update): mixed
    {
        $lock = fopen($this->directory . '/submissions.lock', 'c');
        if ($lock === false) {
            throw new RuntimeException('Cannot open the submission lock');
        }
        try {
            if (!flock($lock, LOCK_EX)) {
                throw new RuntimeException('Cannot lock submission state');
            }
            $file = $this->directory . '/submissions.json';
            $state = is_file($file)
                ? json_decode((string) file_get_contents($file), true, 16, JSON_THROW_ON_ERROR)
                : ['rates' => [], 'requests' => []];
            $now = time();
            foreach ($state as &$entries) {
                $entries = array_filter($entries, static fn (array $entry) => $entry['expires'] > $now);
            }
            unset($entries);
            $result = $update($state);

            $temporary = tempnam($this->directory, 'forms-');
            if ($temporary === false) {
                throw new RuntimeException('Cannot stage submission state');
            }
            try {
                $json = json_encode($state, JSON_THROW_ON_ERROR);
                if (file_put_contents($temporary, $json) !== strlen($json) || !rename($temporary, $file)) {
                    throw new RuntimeException('Cannot save submission state');
                }
            } finally {
                if (is_file($temporary)) {
                    unlink($temporary);
                }
            }
            return $result;
        } finally {
            fclose($lock);
        }
    }
}
