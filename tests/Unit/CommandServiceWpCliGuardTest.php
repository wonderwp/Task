<?php

declare(strict_types=1);

namespace WonderWp\Component\Task\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WonderWp\Component\Task\Response\CommandRegistrationResponseInterface;
use WonderWp\Component\Task\Service\WpCliCommandService;

final class CommandServiceWpCliGuardTest extends TestCase
{
    protected function setUp(): void
    {
        $GLOBALS['wwp_test_actions'] = [];
    }

    public function testRegisterDoesNothingOutsideWpCli(): void
    {
        (new WpCliCommandService())->register();

        self::assertSame([], $GLOBALS['wwp_test_actions']);
    }

    public function testRegisterHooksInitWhenRunningUnderWpCli(): void
    {
        $service = new class () extends WpCliCommandService {
            protected function isWpCliRun(): bool
            {
                return true;
            }
        };

        $service->register();

        self::assertCount(1, $GLOBALS['wwp_test_actions']['init'] ?? []);
        self::assertSame(9, $GLOBALS['wwp_test_actions']['init'][0]['priority']);
    }

    public function testRegisterCommandFailsOutsideWpCli(): void
    {
        $command = new class () implements \WonderWp\Component\Task\Definition\WpCliCommandInterface {
            public static function getName(): string
            {
                return 'wwp:test';
            }

            public static function getArgsDefinition(): array
            {
                return [];
            }
        };

        $response = (new WpCliCommandService())->registerCommand($command);

        self::assertSame(500, $response->getCode());
        self::assertSame(CommandRegistrationResponseInterface::ERROR, $response->getMsgKey());
    }
}
