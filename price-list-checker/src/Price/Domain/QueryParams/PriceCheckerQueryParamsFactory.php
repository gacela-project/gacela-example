<?php

declare(strict_types=1);

namespace App\Price\Domain\QueryParams;

use App\Shared\Transfer\PriceCheckerQueryParams;
use DateInterval;
use DateTimeImmutable;

final class PriceCheckerQueryParamsFactory implements PriceCheckerQueryParamsFactoryInterface
{
    private const DEFAULT_MAX_DAYS = 5;

    /** @var string Y-m-d */
    private string $currentDate;

    public function __construct(string $currentDate)
    {
        $this->currentDate = $currentDate;
    }

    /**
     * @param array<mixed> $params
     */
    public function createFromArray(array $params): PriceCheckerQueryParams
    {
        $minLastDate = $this->extractMinLastDate($params);

        return new PriceCheckerQueryParams($minLastDate);
    }

    /**
     * @param array<mixed> $params
     */
    private function extractMinLastDate(array $params): string
    {
        $days = filter_var($params['days'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            ?: self::DEFAULT_MAX_DAYS;

        return (new DateTimeImmutable($this->currentDate))
            ->sub(new DateInterval("P{$days}D"))
            ->format('Y-m-d 00:00:00');
    }
}
