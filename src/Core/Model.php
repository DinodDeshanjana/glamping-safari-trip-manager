<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Generic active-record style base model.
 * Each concrete model defines its own $table / $fillable.
 */
abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';
    /** @var array<int, string> */
    protected static array $fillable = [];

    public static function table(): string
    {
        if (static::$table === '') {
            $class = substr(strrchr(static::class, '\\') ?: static::class, 1);
            static::$table = strtolower((string) preg_replace('/(?<!^)[A-Z]/', '_$0', $class));
        }

        return static::$table;
    }

    public static function db(): Database
    {
        return Database::instance();
    }

    public static function find(int|string $id): ?array
    {
        return static::db()->fetch(
            sprintf('SELECT * FROM `%s` WHERE `%s` = ? LIMIT 1', static::table(), static::$primaryKey),
            [$id]
        );
    }

    public static function all(string $orderBy = 'id ASC'): array
    {
        return static::db()->fetchAll(
            sprintf('SELECT * FROM `%s` ORDER BY %s', static::table(), $orderBy)
        );
    }

    public static function where(string $column, mixed $value, string $orderBy = 'id ASC'): array
    {
        return static::db()->fetchAll(
            sprintf('SELECT * FROM `%s` WHERE `%s` = ? ORDER BY %s', static::table(), $column, $orderBy),
            [$value]
        );
    }

    public static function firstWhere(string $column, mixed $value): ?array
    {
        return static::db()->fetch(
            sprintf('SELECT * FROM `%s` WHERE `%s` = ? ORDER BY `%s` ASC LIMIT 1', static::table(), $column, static::$primaryKey),
            [$value]
        );
    }

    public static function count(string $column = '*', mixed $value = null): int
    {
        if ($value === null) {
            $row = static::db()->fetch(sprintf('SELECT COUNT(%s) AS c FROM `%s`', $column, static::table()));
        } else {
            $row = static::db()->fetch(
                sprintf('SELECT COUNT(%s) AS c FROM `%s` WHERE `%s` = ?', $column, static::table(), $column),
                [$value]
            );
        }

        return (int) ($row['c'] ?? 0);
    }

    public static function create(array $data): int
    {
        $data = static::filterFillable($data);

        if ($data === []) {
            throw new \InvalidArgumentException('No fillable attributes provided for ' . static::class);
        }

        $columns = array_keys($data);
        $placeholders = array_map(fn (string $c) => ':' . $c, $columns);

        $sql = sprintf(
            'INSERT INTO `%s` (`%s`) VALUES (%s)',
            static::table(),
            implode('`, `', $columns),
            implode(', ', $placeholders)
        );

        $params = [];
        foreach ($data as $key => $value) {
            $params[':' . $key] = $value;
        }

        static::db()->execute($sql, $params);

        return (int) static::db()->lastInsertId();
    }

    public static function update(int|string $id, array $data): bool
    {
        $data = static::filterFillable($data);

        if ($data === []) {
            return false;
        }

        $sets = array_map(fn (string $c) => '`' . $c . '` = :' . $c, array_keys($data));
        $params = [];
        foreach ($data as $key => $value) {
            $params[':' . $key] = $value;
        }
        $params[':pk'] = $id;

        $sql = sprintf(
            'UPDATE `%s` SET %s WHERE `%s` = :pk',
            static::table(),
            implode(', ', $sets),
            static::$primaryKey
        );

        return static::db()->execute($sql, $params) > 0;
    }

    public static function delete(int|string $id): bool
    {
        return static::db()->execute(
            sprintf('DELETE FROM `%s` WHERE `%s` = ?', static::table(), static::$primaryKey),
            [$id]
        ) > 0;
    }

    private static function filterFillable(array $data): array
    {
        if (static::$fillable === []) {
            return $data;
        }

        return array_intersect_key($data, array_flip(static::$fillable));
    }
}