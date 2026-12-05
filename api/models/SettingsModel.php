<?php
declare(strict_types=1);

final class SettingsModel {
    private static ?array $cache = null;
    public static function all(): array {
        if (self::$cache === null) {
            self::$cache = [];
            try { foreach (Db::all('SELECT setting_key, setting_value FROM website_settings') as $r) self::$cache[$r['setting_key']] = (string) $r['setting_value']; }
            catch (Throwable $e) { /* DB not ready */ }
        }
        return self::$cache;
    }
    public static function get(string $key, string $default = ''): string {
        $v = self::all()[$key] ?? '';
        return $v !== '' ? $v : $default;
    }
    public static function save(array $values): void {
        foreach ($values as $k => $v) {
            Db::run('INSERT INTO website_settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)', [$k, (string) $v]);
        }
        self::$cache = null;
    }
    /** Settings safe to expose publicly. */
    public static function publicOnly(): array {
        $a = self::all();
        return array_intersect_key($a, array_flip(['site_name','tagline','logo','favicon','contact_email','phone','whatsapp','address','instagram','facebook','youtube','footer_description','copyright']));
    }
}
