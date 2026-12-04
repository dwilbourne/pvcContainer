<?php

namespace pvcTests\container\unit_tests\defs;

use PHPUnit\Framework\TestCase;
use pvc\container\defs\Definition;
use pvc\container\defs\MethodCall;

use function PHPUnit\Framework\assertInstanceOf;

#[\PHPUnit\Framework\Attributes\CoversClass(\pvc\container\defs\Definition::class)]
class DefinitionTest extends TestCase
{
	protected string $alias = 'alias';
	protected string $classString = 'a_class_string';

	/**
	 * @var array<mixed>
	 */
	protected array $constructorArgs = ['foo', 'bar'];


	protected Definition $definition;

	/**
     * testConstructWithJustClassString
     *
     * @return void
     */
    public function testConstructWithJustClassString(): void
	{
		$def = new Definition($this->classString);
		self::assertInstanceOf(Definition::class, $def);

		self::assertEquals($this->classString, $def->getAlias());
		self::assertEquals($this->classString, $def->getClassString());
		self::assertEquals([], $def->getConstructorArgs());
		self::assertEquals([], $def->getMethodCalls());
	}

	/**
     * testConstructWithAlias
     * @return void
     */
    public function testConstructWithAlias(): void
	{
		$def = new Definition($this->alias, $this->classString);
		self::assertInstanceOf(Definition::class, $def);
		self::assertEquals($this->alias, $def->getAlias());
		self::assertEquals($this->classString, $def->getClassString());
	}

	/**
     * testWithConstructorArgs
     * @return void
     */
    public function testWithConstructorArgs(): void
	{
		$def = new Definition($this->alias, $this->classString)
			->addConstructorArgs(... $this->constructorArgs);

		self::assertInstanceOf(Definition::class, $def);
		self::assertEquals($this->alias, $def->getAlias());
		self::assertEquals($this->classString, $def->getClassString());
		self::assertEquals($this->constructorArgs, $def->getConstructorArgs());
	}

	/**
     * testWithMethodCalls
     * @return void
     */
    public function testWithMethodCalls(): void
	{
		$methodA = 'initialize';
		$methodB = 'setProperty';
		$methodBArgs = ['some other value', 4];


		$def = new Definition($this->alias, $this->classString)
			->addConstructorArgs(... $this->constructorArgs)
			->addMethodCall($methodA)
			->addMethodCall($methodB, ... $methodBArgs);


		foreach($def->getMethodCalls() as $methodCall) {
			assertInstanceOf(MethodCall::class, $methodCall);
		}
	}
}
