<?php

declare(strict_types=1);

namespace Tests\Unit\Price\Domain\QueryParams;

use App\Price\Domain\QueryParams\PriceCheckerQueryParamsFactory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PriceCheckerQueryParamsFactoryTest extends TestCase
{
    /**
     * @return iterable<string, array{array<string, mixed>, string}>
     */
    public static function provideOptions(): iterable
    {
        yield 'no option' => [[], '2026-02-25 00:00:00'];

        yield 'option left empty' => [['days' => null], '2026-02-25 00:00:00'];

        yield 'one day' => [['days' => '1'], '2026-03-01 00:00:00'];

        yield 'not a number' => [['days' => 'many'], '2026-02-25 00:00:00'];
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideOptions')]
    public function test_the_days_option_decides_the_oldest_date(array $options, string $expected): void
    {
        $params = (new PriceCheckerQueryParamsFactory('2026-03-02'))->createFromArray($options);

        self::assertSame($expected, $params->minLastUpdateDate());
    }
}
