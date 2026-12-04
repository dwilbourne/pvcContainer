<?php

namespace pvcTests\container\unit_tests;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use pvc\container\Container;
use pvc\interfaces\container\ContainerBuilderInterface;
use pvc\interfaces\container\DefinitionInterface;
use pvcTests\container\FixtureLocator;

#[\PHPUnit\Framework\Attributes\CoversClass(\pvc\container\Container::class)]
class ContainerTest extends TestCase
{
	protected ContainerBuilderInterface $builder;

	protected ContainerInterface&MockObject $psrInterface;

	protected string $definitionsFile;

	protected Container $container;

	protected function setUp(): void
	{
		/** @var array<DefinitionInterface> $definitions */
		$definitions = include FixtureLocator::getFixturePath() . '/definitions.php';
		$this->builder = $this->createMock(ContainerBuilderInterface::class);
		$this->psrInterface = $this->createMock(ContainerInterface::class);
		$this->builder->method('build')->willReturn($this->psrInterface);
		$this->container = new Container($this->builder, $definitions);
	}

	/**
     * testConstruct
     * @return void
     */
    public function testConstruct(): void
	{
		self::assertInstanceOf(Container::class, $this->container);
	}

	/**
     * testHas
     * @return void
     */
    public function testHas(): void
	{
		$this->psrInterface->expects(self::once())->method('has')->willReturn(true);
		self::assertTrue($this->container->has('foo'));
	}

	/**
     * testHas
     * @return void
     */
    public function testGet(): void
	{
		$alias = 'foo';
		$containerEntry = 'some value';
		$this->psrInterface->expects(self::once())->method('get')->with($alias)->willReturn($containerEntry);
		self::assertEquals($containerEntry, $this->container->get($alias));
	}
}
