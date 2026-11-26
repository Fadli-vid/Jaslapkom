<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Base model PDO dengan prepared statements untuk mencegah SQL injection.
 */
abstract class BaseModel
{
    protected PDO $db;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    /**
     * @return list<object>
     */
    public function all(string $orderBy = ''): array
    {
        $sql = "SELECT * FROM `{$this->table}`";
        if ($orderBy !== '') {
            $sql .= " ORDER BY {$orderBy}";
        }
        return $this->fetchAll($sql);
    }

    public function find(string|int $id): ?object
    {
        return $this->fetchOne(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id LIMIT 1",
            ['id' => $id]
        );
    }

    public function delete(string|int $id): bool
    {
        return $this->execute(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id",
            ['id' => $id]
        );
    }

    /**
     * Menggeser urutan baris ('up' atau 'down') berdasarkan kolom `urutan`.
     */
    public function moveOrder(int $id, string $direction, string $extraWhere = ''): bool
    {
        $sql = "SELECT `{$this->primaryKey}` AS id, `urutan` FROM `{$this->table}`";
        if ($extraWhere !== '') {
            $sql .= " WHERE {$extraWhere}";
        }
        $sql .= " ORDER BY `urutan` ASC, `{$this->primaryKey}` ASC";

        $rows = $this->fetchAll($sql);
        $count = count($rows);
        if ($count < 2) {
            return false;
        }

        // Pastikan seluruh baris memiliki urutan unik berurutan (1..N)
        $targetIdx = null;
        foreach ($rows as $idx => $row) {
            $expected = $idx + 1;
            if ((int) $row->urutan !== $expected) {
                $this->execute(
                    "UPDATE `{$this->table}` SET `urutan` = :u WHERE `{$this->primaryKey}` = :id",
                    ['u' => $expected, 'id' => $row->id]
                );
                $row->urutan = $expected;
            }
            if ((int) $row->id === $id) {
                $targetIdx = $idx;
            }
        }

        if ($targetIdx === null) {
            return false;
        }

        $swapIdx = $direction === 'up' ? $targetIdx - 1 : $targetIdx + 1;
        if ($swapIdx < 0 || $swapIdx >= $count) {
            return false;
        }

        $current = $rows[$targetIdx];
        $neighbor = $rows[$swapIdx];

        $this->execute(
            "UPDATE `{$this->table}` SET `urutan` = :u WHERE `{$this->primaryKey}` = :id",
            ['u' => (int) $neighbor->urutan, 'id' => $current->id]
        );
        $this->execute(
            "UPDATE `{$this->table}` SET `urutan` = :u WHERE `{$this->primaryKey}` = :id",
            ['u' => (int) $current->urutan, 'id' => $neighbor->id]
        );

        return true;
    }

    /**
     * Menyimpan urutan baru dari daftar ID terurut (hasil drag-and-drop).
     *
     * @param list<int> $orderedIds
     */
    public function saveOrder(array $orderedIds): void
    {
        $pos = 1;
        foreach ($orderedIds as $id) {
            $intId = (int) $id;
            if ($intId > 0) {
                $this->execute(
                    "UPDATE `{$this->table}` SET `urutan` = :u WHERE `{$this->primaryKey}` = :id",
                    ['u' => $pos++, 'id' => $intId]
                );
            }
        }
    }

    /**
     * @param array<string, mixed> $params
     * @return list<object>
     */
    protected function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        /** @var list<object> */
        return $stmt->fetchAll();
    }

    /**
     * @param array<string, mixed> $params
     */
    protected function fetchOne(string $sql, array $params = []): ?object
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * @param array<string, mixed> $params
     */
    protected function execute(string $sql, array $params = []): bool
    {
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    protected function lastInsertId(): string
    {
        return $this->db->lastInsertId();
    }
}
