<?php

declare(strict_types=1);

namespace WonderWp\Component\Task\Tests\Fixtures\Commands;

use WonderWp\Component\Task\Definition\WpCliCommandInterface;

abstract class AbstractBaseCommand implements WpCliCommandInterface
{
    public static function getArgsDefinition(): array
    {
        return [];
    }
}
