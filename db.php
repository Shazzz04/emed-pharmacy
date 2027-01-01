<?php
// Uses XAMPP's default MySQL login. To use another one, copy config.example.php to config.php.
class Database {
    private static $conn = null;

    public function connect() {
        if (self::$conn === null) {
            $file = __DIR__ . '/config.php';
            $config = (file_exists($file) ? require $file : []) + [
                'host' => 'localhost',
                'database' => 'emed_pharmacy',
                'username' => 'root',
                'password' => '',
            ];
            try {
                self::$conn = new PDO(
                    "mysql:host={$config['host']};dbname={$config['database']};charset=utf8mb4",
                    $config['username'],
                    $config['password'],
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                error_log($e->getMessage());
                http_response_code(500);
                exit('Could not connect to the database. Check that MySQL is running and the database is imported.');
            }
        }
        return self::$conn;
    }
}
