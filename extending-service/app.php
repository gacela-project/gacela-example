#!/usr/bin/env php
<?php

declare(strict_types = 1);

use ExtendingService\Calculator\CalculatorProvider;
use ExtendingService\Calculator\CalculatorFacade;
use ExtendingService\Calculator\Domain\ProductOperation;
use Gacela\Framework\Bootstrap\GacelaConfig;
use Gacela\Framework\Gacela;

require __DIR__ . '/vendor/autoload.php';

Gacela::bootstrap(__DIR__, static function (GacelaConfig $config) {
    $config->extendService(
        CalculatorProvider::OPERATIONS,
        static fn (array $operations): array => [...$operations, new ProductOperation()],
    );
});

$facade = new CalculatorFacade();
$result = $facade->applyOperations(5, 5);
dump($result);
/**
 * It applies:
 * - SumOperation     [defined in the CalculatorProvider class]
 * - ProductOperation [added by extendService() above]
 *
 * 5+5(=10) * 5*5(=25) = 250
 */
assert($result === 250.0);
