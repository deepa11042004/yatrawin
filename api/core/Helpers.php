<?php
declare(strict_types=1);

function slugify(string $text): string {
    $text = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text), '-'));
    return $text !== '' ? $text : 'item';
}
function unique_slug(string $table, string $base, ?int $ignoreId = null): string {
    $slug = slugify($base); $i = 1; $try = $slug;
    while (Db::val("SELECT id FROM `$table` WHERE slug=?" . ($ignoreId ? ' AND id<>' . (int) $ignoreId : ''), [$try])) $try = $slug . '-' . (++$i);
    return $try;
}
function client_ip(): string { return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; }
