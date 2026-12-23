<?php

declare(strict_types=1);

namespace App\Shared\Database;

interface DbConnectionInterface
{
    /**
     * @return array<mixed>
     */
    public function query(string $query): array;
}
