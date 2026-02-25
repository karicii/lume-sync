<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Base model — provides shared database access and helper methods.
 */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Fetch all rows from a prepared query.
     */
    protected function queryAll(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Fetch one row or null.
     */
    protected function queryOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ?: null;
    }

    /**
     * Execute a statement (INSERT/UPDATE/DELETE). Returns affected row count.
     */
    protected function exec(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Execute INSERT and return the last inserted ID.
     */
    protected function insert(string $sql, array $params = []): int
    {
        $this->exec($sql, $params);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Fetch a single scalar value.
     */
    protected function scalar(string $sql, array $params = []): mixed
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    /**
     * Check if a row exists.
     */
    protected function exists(string $sql, array $params = []): bool
    {
        return $this->queryOne($sql, $params) !== null;
    }

    /**
     * Build and execute a whitelisted partial UPDATE.
     */
    protected function updateWhitelisted(
        string $table,
        array $data,
        array $allowed,
        string $where,
        array $whereParams
    ): bool {
        $fields = [];
        $values = [];

        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "`{$field}` = ?";
                $values[] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE `{$table}` SET " . implode(', ', $fields) . " WHERE {$where}";
        $this->exec($sql, array_merge($values, $whereParams));
        return true;
    }
}
