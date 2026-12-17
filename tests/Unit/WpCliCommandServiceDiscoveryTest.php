<?php

declare(strict_types=1);

namespace WonderWp\Component\Task\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WonderWp\Component\Task\Service\WpCliCommandService;
use WonderWp\Component\Task\Tests\Fixtures\Commands\AbstractBaseCommand;
use WonderWp\Component\Task\Tests\Fixtures\Commands\HelperRegistrable;
use WonderWp\Component\Task\Tests\Fixtures\Commands\NeedsArgCommand;
use WonderWp\Component\Task\Tests\Fixtures\Commands\ValidCommand;

final class WpCliCommandServiceDiscoveryTest extends TestCase
{
    protected function setUp(): void
    {
        HelperRegistrable::$registered = false;
    }

    public function testOnlyConcreteInstantiableCommandsAreBuilt(): void
    {
        $service = new class () extends WpCliCommandService {
            /** @var string[] */
            public array $built = [];

            protected function autoloadFile(string $className, string $filePath): object
            {
                $this->built[] = $className;

                // Never call the real engine here: this test only exercises the discovery filter.
                return new \stdClass();
            }
        };

        $callback = (function () {
            return $this->resolveSuccessCallback(null);
        })->call($service);

        foreach ([AbstractBaseCommand::class, NeedsArgCommand::class, HelperRegistrable::class, ValidCommand::class] as $className) {
            $callback($className, '/dev/null');
        }

        self::assertSame([ValidCommand::class], $service->built);
        self::assertFalse(HelperRegistrable::$registered);
    }
}
