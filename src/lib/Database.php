<?php
/**
 * SQLite Database wrapper
 * Handles all database operations with prepared statements
 */
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        Config::load();
        $dbPath = Config::getOrDie('DB_PATH');

        try {
            $this->pdo = new PDO('sqlite:' . $dbPath);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Erreur connexion DB: " . $e->getMessage() . "\n");
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function prepare($sql) {
        return $this->pdo->prepare($sql);
    }

    public function exec($sql) {
        return $this->pdo->exec($sql);
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function fetchOne($sql, $params = []) {
        return $this->query($sql, $params)->fetch(PDO::FETCH_ASSOC);
    }

    public function fetchAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($table, $data) {
        $cols = array_keys($data);
        $placeholders = array_fill(0, count($cols), '?');
        $sql = "INSERT INTO $table (" . implode(',', $cols) . ") VALUES (" . implode(',', $placeholders) . ")";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_values($data));
        return $this->pdo->lastInsertId();
    }

    public function update($table, $data, $where) {
        $sets = [];
        $values = [];
        foreach ($data as $col => $val) {
            $sets[] = "$col = ?";
            $values[] = $val;
        }

        foreach ($where as $col => $val) {
            $values[] = $val;
        }

        $whereClause = [];
        foreach ($where as $col => $val) {
            $whereClause[] = "$col = ?";
        }

        $sql = "UPDATE $table SET " . implode(', ', $sets) . " WHERE " . implode(' AND ', $whereClause);
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    public function delete($table, $where) {
        $whereClause = [];
        $values = [];
        foreach ($where as $col => $val) {
            $whereClause[] = "$col = ?";
            $values[] = $val;
        }
        $sql = "DELETE FROM $table WHERE " . implode(' AND ', $whereClause);
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }

    public function commit() {
        return $this->pdo->commit();
    }

    public function rollBack() {
        return $this->pdo->rollBack();
    }

    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
}
