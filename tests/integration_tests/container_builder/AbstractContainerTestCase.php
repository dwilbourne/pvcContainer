<?php

declare (strict_types=1);

namespace pvcTests\container\integration_tests\container_builder;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use pvc\container\defs\DefinitionCollection;
use pvc\interfaces\container\ContainerBuilderInterface;
use pvc\interfaces\container\DefinitionInterface;
use pvcTests\container\fixture\Bar;
use pvcTests\container\fixture\Foo;
use pvcTests\container\FixtureLocator;

#[\PHPUnit\Framework\Attributes\CoversClass(\pvc\container\Container::class)]
abstract class AbstractContainerTestCase extends TestCase
{
    protected ContainerInterface $container;

	abstract function getContainerBuilder(DefinitionCollection $definitionCollection): ContainerBuilderInterface;

    public function setUp() : void
    {
		$definitionCollection = new DefinitionCollection();
		$containerBuilder = $this->getContainerBuilder($definitionCollection);

		/** @var array<DefinitionInterface> $definitions */
		$definitions = include FixtureLocator::getFixturePath() . '/definitions.php';

        $this->container = $containerBuilder->build($definitions);
    }

	/**
     * testGetObjectWithNoArgs
     * @return void
     */
    public function testGetObjectWithNoArgs(): void
	{
		self::assertTrue($this->container->has(Bar::class));
		self::assertInstanceOf(Bar::class, $this->container->get(Bar::class));
	}

	/**
     * testGetObjectWithArgs
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\CoversNothing]
    public function testGetObjectWithArgs(): void
	{
		self::assertInstanceOf(Foo::class, $this->container->get(Foo::class));
	}

	/**
     * testGetObjectWithSetterInjection
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\CoversNothing]
    public function testGetObjectWithSetterInjection(): void
	{
		self::assertInstanceOf(Foo::class, $this->container->get('FooInitialized'));
	}
}
