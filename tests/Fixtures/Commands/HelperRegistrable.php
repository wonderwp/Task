<?php

declare(strict_types=1);

namespace WonderWp\Component\Task\Tests\Fixtures\Commands;

use WonderWp\Component\PluginSkeleton\Service\RegistrableInterface;

class HelperRegistrable implements RegistrableInterface
{
    public static bool $registered = false;

    public function register()
    {
        self::$registered = true;
    }
}
