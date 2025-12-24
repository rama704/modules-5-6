<?php

class databasemysqli{

private static $instance=null;
private $conn;


private function __construct(){
    $env = parse_ini_file(__DIR__ . '/.env');
     $host = $env['DB_HOST'];
        $db   = $env['DB_NAME'];
        $user = $env['DB_USER'];
        $pass = $env['DB_PASS'];
        $charset = $env['DB_CHARSET'];

        $this->conn = new mysqli($host, $user, $pass, $db);

      if ($this->conn->connect_error) {
            die("MySQLi Connection failed: " . $this->conn->connect_error);
        }

     echo "Connected successfully!";
    }
     public static function getInstance(): DatabaseMySQLi
    {
        if (self::$instance === null) {
            self::$instance = new DatabaseMySQLi();
        }
        return self::$instance;
    }

    // ✅ دالة لإرجاع الاتصال
    public function getConnection(): mysqli {
        return $this->conn;
    }
    public function getAllcustomers(): array
    {
        $result = $this->conn->query("SELECT * FROM customers");
        return $result->fetch_all(MYSQLI_NUM);
    }

    public function execute(string $sql, array $params = []): bool
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }

        return $stmt->execute();
    }

    public function beginTransaction()
    {
        $this->conn->begin_transaction();
    }

    public function commit()
    {
        $this->conn->commit();
    }

    public function rollback()
    {
        $this->conn->rollback();
    }
}

?>







