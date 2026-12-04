<?php

declare (strict_types=1);

namespace pvcTests\container\integration_tests\container_builder;

use pvc\container\container_builder\LeagueContainerBuilder;
use pvc\container\defs\DefinitionCollection;

#[\PHPUnit\Framework\Attributes\CoversClass(\pvc\container\container_builder\LeagueContainerBuilder::class)]
class LeagueContainerTest extends AbstractContainerTestCase
{
	function getContainerBuilder(DefinitionCollection $definitionCollection): LeagueContainerBuilder
	{
		return new LeagueContainerBuilder($definitionCollection);
	}
}
