<?php
declare(strict_types=1);

foreach (token_get_all(stream_get_contents(STDIN)) as $token) {
    if (is_string($token)) {
        echo $token;
        continue;
    }

    [$type, $text] = $token;
    echo match ($type) {
        T_COMMENT, T_DOC_COMMENT => preg_replace('/[^\r\n]+/', ' ', $text),
        T_INLINE_HTML => preg_replace('/<!--[\s\S]*?-->/', '', $text),
        default => $text,
    };
}
