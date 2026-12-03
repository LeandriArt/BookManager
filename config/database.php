<?php
declare(strict_types=1);

final class Database
{
    private ?PDO $connection = null;
    private array $settings;

    public function __construct(?array $settings = null)
    {
        $file = __DIR__ . '/local.php';
        $this->settings = $settings ?? (is_file($file) ? require $file : []);
    }

    public function getConnection(): PDO
    {
        if ($this->connection === null) {
            $host = $this->settings['host'] ?? getenv('DB_HOST') ?: '127.0.0.1';
            $port = $this->settings['port'] ?? getenv('DB_PORT') ?: '3306';
            $name = $this->settings['database'] ?? getenv('DB_NAME') ?: 'dblibreria';
            $user = $this->settings['username'] ?? getenv('DB_USER') ?: 'root';
            $pass = $this->settings['password'] ?? getenv('DB_PASS') ?: '';
            $this->connection = new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return $this->connection;
    }
}
