<?php

declare(strict_types=1);

namespace App\Shared\Database;

interface DbConnectionInterface
{
    /**
     * @param array<string, int|string> $params the value of each :name in the query
     *
     * @return array<mixed>
     */
    public function query(string $query, array $params = []): array;
}
