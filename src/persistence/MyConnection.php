<?php
class MyConnection {
    private ?PDO $pdo = null;
    private string $host;
    private string $user;
    private string $password;
    private string $database;
    private int $port;

    private static ?MyConnection $instance = null;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct(
        string $host = "localhost",
        string $user = "root",
        string $password = "",
        string $database = "biblioteca_db",
        int $port = 3306
    ) {
        $this->host = $host;
        $this->user = $user;
        $this->password = $password;
        $this->database = $database;
        $this->port = $port;
    }

    public function connect(): PDO {
        if ($this->pdo === null) {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4";
            try {
                $this->pdo = new PDO($dsn, $this->user, $this->password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $ex) {
                SimpleLogger::getInstance()->error("Error de conexión PDO", [
                    "error" => $ex->getMessage(),
                    "clase" => get_class($this)
                ]);
                die("Error de conexión a la base de datos: " . htmlspecialchars($ex->getMessage()));
            }
        }
        return $this->pdo;
    }

    public function query(string $sql, array $params = []): array {
        try {
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en consulta SELECT", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    public function execute(string $sql, array $params = []): int {
        try {
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en sentencia de escritura", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    public function close(): void {
        $this->pdo = null;
    }
}
