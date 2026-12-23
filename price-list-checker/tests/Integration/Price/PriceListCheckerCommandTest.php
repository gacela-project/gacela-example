<?php

declare(strict_types=1);

namespace Tests\Integration\Price;

use App\Price\Infrastructure\Command\PriceListCheckerCommand;
use App\Price\Infrastructure\Notifier\Channel\FileGeneratorNotifier;
use App\Shared\Database\DbConnectionInterface;
use App\Shared\Database\FakeConnection;
use Gacela\Framework\Bootstrap\GacelaConfig;
use Gacela\Framework\Gacela;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

final class PriceListCheckerCommandTest extends TestCase
{
    private const PROJECT_DIR = __DIR__;

    public function setUp(): void
    {
        Gacela::bootstrap(__DIR__, static function (GacelaConfig $config): void {
            $config->addBinding(DbConnectionInterface::class, FakeConnection::class);
        });
    }

    public function test_generic_regression_test_using_default_db_connection(): void
    {
        $command = new PriceListCheckerCommand();

        $command->run(
            $this->createStub(InputInterface::class),
            $this->createStub(OutputInterface::class),
        );

        $resultFilename = sprintf('%s/%s', self::PROJECT_DIR, FileGeneratorNotifier::FILENAME);
        $actual = file_get_contents($resultFilename);
        unlink($resultFilename);

        $expected = <<<TXT
> Prices with errors:
Price { productSku: 1111, price: 1000 }
Price { productSku: 2222, price: 2000 }
Price { productSku: 3333, price: 3000 }
Price { productSku: 4444, price: 4000 }

TXT;
        self::assertSame($expected, $actual);
    }
}
