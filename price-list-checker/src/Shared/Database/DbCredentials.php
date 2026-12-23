<?php

declare(strict_types=1);

namespace App\Shared\Database;

use RuntimeException;

final class DbCredentials
{
    private string $connection;

    private string $username;

    private string $password;

    private string $characterSet;

    private int $clientId;

    /**
     * @param array{sodb?: array{connection?: string, username?: string, password?: string, characterset?: string, clientId?: int}} $array
     */
    public static function fromArray(array $array): self
    {
        $settings = $array['sodb'] ?? [];

        return new self(
            self::required('connection', $settings['connection'] ?? ''),
            self::required('username', $settings['username'] ?? ''),
            self::required('password', $settings['password'] ?? ''),
            self::required('characterset', $settings['characterset'] ?? ''),
            $settings['clientId'] ?? 1
        );
    }

    public static function empty(): self
    {
        return new self('', '', '', '', 0);
    }

    private function __construct(
        string $connection,
        string $username,
        string $password,
        string $characterSet,
        int $clientId = 1
    ) {
        $this->connection = $connection;
        $this->username = $username;
        $this->password = $password;
        $this->characterSet = $characterSet;
        $this->clientId = $clientId;
    }

    public function characterSet(): string
    {
        return $this->characterSet;
    }

    public function username(): string
    {
        return $this->username;
    }

    public function password(): string
    {
        return $this->password;
    }

    public function connection(): string
    {
        return $this->connection;
    }

    public function clientId(): int
    {
        return $this->clientId;
    }

    private static function required(string $name, string $value): string
    {
        if ('' === $value) {
            throw new RuntimeException('Missing database setting: ' . $name);
        }

        return $value;
    }
}
