<?php

declare(strict_types=1);

namespace App\Shared\Database;

use RuntimeException;

final class OracleConnection implements DbConnectionInterface
{
    /** @var resource */
    private $connection;

    public static function connect(DbCredentials $credentials): self
    {
        if (!function_exists('oci_connect')) {
            throw new RuntimeException('Function oci_connect not found');
        }
        $connection = oci_connect(
            $credentials->username(),
            $credentials->password(),
            $credentials->connection(),
            $credentials->characterSet()
        );

        if (false === $connection) {
            throw new RuntimeException('No connection possible');
        }

        return new self($connection);
    }

    /**
     * @param resource $connection
     */
    private function __construct($connection)
    {
        $this->connection = $connection;
    }

    /**
     * @return array<mixed>
     */
    public function query(string $query): array
    {
        $sql = oci_parse($this->connection, trim((string) preg_replace('/\s\s+/', ' ', $query)));

        if (false === $sql) {
            throw new RuntimeException('The query could not be parsed');
        }
        oci_execute($sql);

        $rows = [];

        while (false !== ($row = oci_fetch_assoc($sql))) {
            $rows[] = $row;
        }

        return $rows;
    }
}
