
<?php

class Database
{
    private $host = "sql302.infinityfree.com";
    private $db_name = "if0_43678765_it_helpdesk_db";
    private $username = "if0_43678765";
    private $password = "k2Vj7JNGtgY";

    private $database = null;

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
                error_log("Database connection error: " . $e->getMessage());

                throw new RuntimeException(
                    "Unable to connect to database."
                );
            }
        }

        return $this->database;
    }
}
