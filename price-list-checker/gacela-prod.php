<?php

declare(strict_types=1);

use App\Shared\Database\DbConnectionInterface;
use App\Shared\Database\DbCredentials;
use App\Shared\Database\OracleConnection;
use Gacela\Framework\Bootstrap\GacelaConfig;

# Read after gacela.php when APP_ENV=prod. It needs the oci8 extension.
return static function (GacelaConfig $config): void {
    $config->addBinding(
        DbConnectionInterface::class,
        static fn (): OracleConnection => OracleConnection::connect(DbCredentials::fromArray([
            'sodb' => [
                'connection' => (string) getenv('DB_CONNECTION'),
                'username' => (string) getenv('DB_USERNAME'),
                'password' => (string) getenv('DB_PASSWORD'),
                'characterset' => 'AL32UTF8',
            ],
        ])),
    );
};
