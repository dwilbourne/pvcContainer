<?php

namespace pvcTests\container\unit_tests\defs;

use PHPUnit\Framework\TestCase;
use pvc\container\defs\MethodCall;

#[\PHPUnit\Framework\Attributes\CoversClass(\pvc\container\defs\MethodCall::class)]
class MethodCallTest extends TestCase
{
	protected MethodCall $methodCall;

	protected string $methodName = 'someName';

	/**
	 * @var array<mixed>
	 */
	protected array $args = [5, 'someValue'];

	protected function setUp(): void
	{
		$this->methodCall = new MethodCall($this->methodName, ... $this->args);
	}

	/**
     * testConstruct
     * @return void
     */
    public function testConstruct(): void
	{
		$this->assertInstanceOf(MethodCall::class, $this->methodCall);
	}

	/**
     * testGetMethodName
     * @return void
     */
    public function testGetMethodName(): void
	{
		$this->assertEquals($this->methodName, $this->methodCall->getMethodName());
	}

	/**
     * testGetArguments
     * @return void
     */
    public function testGetArguments(): void
	{
		$this->assertEquals($this->args, $this->methodCall->getArguments());
	}
}
