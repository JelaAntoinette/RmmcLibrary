<?php
/**
 * Database configuration and connection class
 * RMMC Library Management System
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'rmmc_library');

class Database {
    private $connection;

    public function __construct() {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->connection->connect_error) {
            throw new Exception("Database connection failed: " . $this->connection->connect_error);
        }

        $this->connection->set_charset('utf8mb4');
    }

    /**
     * Execute a query with optional prepared statement parameters.
     * Returns the mysqli_result or true/false.
     */
    public function query(string $sql, array $params = []) {
        if (empty($params)) {
            $result = $this->connection->query($sql);
            if ($result === false) {
                throw new Exception("Query error: " . $this->connection->error . " | SQL: $sql");
            }
            return $result;
        }

        $stmt = $this->connection->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare error: " . $this->connection->error . " | SQL: $sql");
        }

        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);

        if (!$stmt->execute()) {
            throw new Exception("Execute error: " . $stmt->error);
        }

        $result = $stmt->get_result();
        $stmt->close();

        // For non-SELECT queries get_result() returns false; return true instead
        return ($result !== false) ? $result : true;
    }

    /**
     * Fetch a single row as an associative array.
     */
    public function fetchOne(string $sql, array $params = []): ?array {
        $result = $this->query($sql, $params);

        if ($result === true || $result === false) {
            return null;
        }

        $row = $result->fetch_assoc();
        $result->free();

        return $row ?: null;
    }

    /**
     * Fetch all rows as an array of associative arrays.
     */
    public function fetchAll(string $sql, array $params = []): array {
        $result = $this->query($sql, $params);

        if ($result === true || $result === false) {
            return [];
        }

        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $rows;
    }

    /**
     * Insert a row into a table and return the new row's ID.
     */
    public function insert(string $table, array $data): int {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO `$table` ($columns) VALUES ($placeholders)";

        $this->query($sql, array_values($data));

        return (int) $this->connection->insert_id;
    }

    /**
     * Update rows in a table.
     * $where is a raw WHERE clause string, $whereParams are its bound values.
     */
    public function update(string $table, array $data, string $where, array $whereParams = []): bool {
        $setParts = array_map(fn($col) => "`$col` = ?", array_keys($data));
        $setClause = implode(', ', $setParts);
        $sql = "UPDATE `$table` SET $setClause WHERE $where";

        $params = array_merge(array_values($data), $whereParams);
        $this->query($sql, $params);

        return true;
    }

    /**
     * Delete rows from a table.
     */
    public function delete(string $table, string $where, array $whereParams = []): bool {
        $sql = "DELETE FROM `$table` WHERE $where";
        $this->query($sql, $whereParams);
        return true;
    }

    /**
     * Return the last inserted ID.
     */
    public function lastInsertId(): int {
        return (int) $this->connection->insert_id;
    }

    public function __destruct() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}
