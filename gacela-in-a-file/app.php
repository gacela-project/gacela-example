<?php

declare(strict_types=1);

#########################################################################
# A full Gacela module example using anonymous classes in a single file #
#########################################################################

require __DIR__ . '/vendor/autoload.php';

use Gacela\Framework\AbstractConfig;
use Gacela\Framework\AbstractFacade;
use Gacela\Framework\AbstractFactory;
use Gacela\Framework\AbstractProvider;
use Gacela\Framework\Container\Container;
use Gacela\Framework\Gacela;

Gacela::bootstrap(__DIR__);

interface ExternalGreeterInterface # will be used in the Provider
{
    public function greet(string $name): string;
}

interface InternalGreeterInterface # will be used in the Factory
{
    public function greet(string $name): string;
}

Gacela::addGlobal(
    new class() extends AbstractConfig {
        /** @return list<int> */
        public function getValues(): array
        {
            return [1, 2, 3];
        }
    }
);

Gacela::addGlobal(
    new class() extends AbstractProvider {
        public function provideModuleDependencies(Container $container): void
        {
            $container->set('external-greeter', new class() implements ExternalGreeterInterface {
                public function greet(string $name): string
                {
                    return "Hello, $name!";
                }
            });
        }
    }
);

Gacela::addGlobal(
    new class() extends AbstractFactory {
        /** @return list<int> */
        public function getConfigValues(): array
        {
            return $this->getConfig()->getValues();
        }

        public function createGreeter(): InternalGreeterInterface
        {
            /** @var ExternalGreeterInterface $externalGreeter */
            $externalGreeter = $this->getProvidedDependency('external-greeter');

            return new class($externalGreeter) implements InternalGreeterInterface {
                private ExternalGreeterInterface $externalGreeter;

                public function __construct(ExternalGreeterInterface $externalGreeter)
                {
                    $this->externalGreeter = $externalGreeter;
                }

                public function greet(string $name): string
                {
                    return $this->externalGreeter->greet($name);
                }
            };
        }
    }
);

$facade = new class() extends AbstractFacade {
    public function getConfigValues(): array
    {
        return $this->getFactory()->getConfigValues();
    }

    public function greet(string $name): string
    {
        return $this->getFactory()
            ->createGreeter()
            ->greet($name);
    }
};

dump($facade->getConfigValues());
dump($facade->greet('World'));

/**
 * OUTPUT:
 * array:3 [
 *   0 => 1
 *   1 => 2
 *   2 => 3
 * ]
 * "Hello, World!".
 */
