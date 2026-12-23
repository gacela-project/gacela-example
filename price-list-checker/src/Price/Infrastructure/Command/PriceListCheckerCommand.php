<?php

declare(strict_types=1);

namespace App\Price\Infrastructure\Command;

use App\Price\PriceFacade;
use Gacela\Framework\ServiceResolver\ServiceMap;
use Gacela\Framework\ServiceResolverAwareTrait;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[ServiceMap(method: 'getFacade', className: PriceFacade::class)]
final class PriceListCheckerCommand extends Command
{
    use ServiceResolverAwareTrait;

    protected function configure(): void
    {
        $this->setName('prices:check')
            ->setDescription('Compare the selling prices with the base prices and notify if there are some potential errors.')
            ->addOption(
                'days',
                null,
                InputOption::VALUE_REQUIRED,
                'Number of days that you will consider in your prices changes'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('<fg=yellow>This is just a "Proof of concept", the data used is from a Fake DB Connection!</>');

        $errors = $this->getFacade()->checkPrices($input->getOptions());
        $output->writeln(array_map(strval(...), $errors));

        return self::SUCCESS;
    }
}
