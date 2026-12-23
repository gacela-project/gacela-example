<?php

declare(strict_types=1);

namespace App\Price;

use App\Price\Domain\CheckerErrorsResult;
use Gacela\Framework\AbstractFacade;

/**
 * @extends AbstractFacade<PriceFactory>
 */
final class PriceFacade extends AbstractFacade
{
    /**
     * @param array<mixed> $options
     *
     * @return list<CheckerErrorsResult>
     */
    public function checkPrices(array $options): array
    {
        return $this->getFactory()
            ->createPriceListChecker()
            ->checkPrices($options);
    }
}
