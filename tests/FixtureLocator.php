<?php

declare(strict_types=1);


namespace pvcTests\container;

class FixtureLocator
{

	public static function getFixturePath(): string
	{
		return __DIR__ . '/fixture';
	}
}