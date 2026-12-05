<?php
declare(strict_types=1);

final class Response {
    public static function json(array $payload, int $status = 200): never {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
        exit;
    }
    public static function success($data = null, string $message = 'Request completed successfully', int $status = 200, array $meta = []): never {
        $out = ['success' => true, 'message' => $message, 'data' => $data ?? new stdClass()];
        if ($meta) $out['meta'] = $meta;
        self::json($out, $status);
    }
    public static function error(string $message, int $status = 400, array $errors = []): never {
        self::json(['success' => false, 'message' => $message, 'errors' => $errors], $status);
    }
}
