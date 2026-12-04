<?php

declare (strict_types=1);

namespace pvcTests\container\integration_tests\container_builder;

use pvc\container\container_builder\PhpdiContainerBuilder;
use pvc\container\defs\DefinitionCollection;

#[\PHPUnit\Framework\Attributes\CoversClass(\pvc\container\container_builder\PhpdiContainerBuilder::class)]
class PhpdiContainerTest extends AbstractContainerTestCase
{
	function getContainerBuilder(DefinitionCollection $definitionCollection): PhpdiContainerBuilder
	{
		return new PhpdiContainerBuilder($definitionCollection);
	}
}
