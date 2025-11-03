<?php
class DataBase {
    private PDO $pdo;

    public function __construct(string $dsn, $user = null, $password = null) {
        $this->pdo = new PDO($dsn, $user, $password);
    }

    protected function query(string $query): PDOStatement {
        return $this->pdo->query($query);
    }

    public function getData(string $query, string $class, array $params = []): array {
        if (empty($params)) {
            return $this
                ->query($query)
                ->fetchAll(PDO::FETCH_CLASS, $class) ?? [];
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_CLASS, $class) ?? [];
    }

    public function execute(string $query): bool {
        return $this->pdo->exec($query) !== false;
    }
}