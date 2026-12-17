<?php

declare(strict_types=1);

namespace WonderWp\Component\Task\Tests\Fixtures\Commands;

use WonderWp\Component\Task\Definition\WpCliCommandInterface;

class NeedsArgCommand implements WpCliCommandInterface
{
    public function __construct(\stdClass $dependency)
    {
    }

    public static function getName(): string
    {
        return 'wwp:needs-arg';
    }

    public static function getArgsDefinition(): array
    {
        return [];
    }
}
