<?php

declare(strict_types=1);

namespace WonderWp\Component\Task\Tests\Fixtures\Commands;

use WonderWp\Component\Task\Definition\WpCliCommandInterface;

class ValidCommand implements WpCliCommandInterface
{
    public static function getName(): string
    {
        return 'wwp:valid';
    }

    public static function getArgsDefinition(): array
    {
        return [];
    }
}
