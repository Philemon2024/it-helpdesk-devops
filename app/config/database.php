
<?php

class Database
{
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $database = null;

    public function __construct()
    {
        // Docker environment variables, with XAMPP defaults
        $this->host = getenv('DB_HOST') ?: 'localhost';

        $this->db_name = getenv('DB_NAME') ?: 'it_helpdesk_db';

        $this->username = getenv('DB_USER') ?: 'root';

        $this->password = getenv('DB_PASSWORD') !== false
            ? getenv('DB_PASSWORD')
            : '';
    }

    public function connect()
    {
        if ($this->database === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";

                $this->database = new PDO(
                    $dsn,
                    $this->username,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );

            } catch (PDOException $e) {
                error_log("Database connection failed: " . $e->getMessage());

                throw new RuntimeException(
                    "Unable to connect to database."
                );
            }
        }

        return $this->database;
    }
}
