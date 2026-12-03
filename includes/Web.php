<?php
declare(strict_types=1);

final class Web
{
    public static function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
            session_start();
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Cache-Control: no-store');
    }

    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function url(string $path = ''): string
    {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
        $marker = strpos($script, '/views/');
        $base = $marker === false ? dirname($script) : substr($script, 0, $marker);
        return rtrim($base, '/.') . '/' . ltrim($path, '/');
    }

    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function verifyCsrf(): void
    {
        $value = $_POST['csrf'] ?? null;
        if (!is_string($value) || !hash_equals(self::token(), $value)) {
            http_response_code(403);
            exit('Solicitud no válida. Regresa al formulario y recarga la página.');
        }
    }

    public static function redirect(string $message): never
    {
        $_SESSION['flash'] = $message;
        header('Location: index.php', true, 303);
        exit;
    }

    public static function id(): string
    {
        $id = $_GET['id'] ?? null;
        if (!is_string($id) || !preg_match('/^[A-Za-z0-9-]{1,6}$/D', $id)) {
            http_response_code(404);
            exit('Registro no encontrado.');
        }
        return $id;
    }

    public static function databaseError(PDOException $e): string
    {
        error_log($e->getMessage());
        return $e->getCode() === '23000'
            ? 'No se pudo guardar o eliminar: hay una referencia vinculada o un registro duplicado.'
            : 'No se pudo completar la operación. Revisa la conexión y vuelve a intentarlo.';
    }
}
