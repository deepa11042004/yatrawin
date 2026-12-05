<?php
declare(strict_types=1);

final class RateLimit {
    public static function count(string $bucket, string $id, int $windowSec): int {
        return (int) Db::val('SELECT COUNT(*) FROM rate_limits WHERE bucket=? AND identifier=? AND created_at > (NOW() - INTERVAL ' . (int) $windowSec . ' SECOND)', [$bucket, $id]);
    }
    public static function hit(string $bucket, string $id): void {
        Db::insert('rate_limits', ['bucket' => $bucket, 'identifier' => $id]);
        if (mt_rand(1, 50) === 1) Db::run('DELETE FROM rate_limits WHERE created_at < (NOW() - INTERVAL 1 DAY)');
    }
    public static function clear(string $bucket, string $id): void {
        Db::run('DELETE FROM rate_limits WHERE bucket=? AND identifier=?', [$bucket, $id]);
    }
    /** Count + record; abort with 429 when over the limit. */
    public static function throttle(string $bucket, string $id, int $max, int $windowSec): void {
        if (self::count($bucket, $id, $windowSec) >= $max) Response::error('Too many requests. Please try again later.', 429);
        self::hit($bucket, $id);
    }
}
