<?php

declare(strict_types=1);

namespace WonderWp\Component\Task\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use WonderWp\Component\Task\Traits\HasFocusArg;
use WonderWp\Component\Task\Traits\HasLimitArg;

final class CommandArgsParsingTest extends TestCase
{
    private function newSubject(): object
    {
        return new class () {
            use HasLimitArg, HasFocusArg;

            public static function parseLimit(array $assocArgs): ?int
            {
                return self::parseLimitArg($assocArgs);
            }

            public static function parseFocus(array $assocArgs): ?array
            {
                return self::parseFocusArg($assocArgs);
            }
        };
    }

    public function testParseLimitArgReturnsAPositiveInteger(): void
    {
        $subject = $this->newSubject();

        self::assertSame(10, $subject::parseLimit(['limit' => '10']));
    }

    public function testParseLimitArgReturnsNullWhenAbsent(): void
    {
        $subject = $this->newSubject();

        self::assertNull($subject::parseLimit([]));
    }

    #[DataProvider('invalidLimits')]
    public function testParseLimitArgRejectsInvalidValues(string $value): void
    {
        $subject = $this->newSubject();

        $this->expectException(\InvalidArgumentException::class);

        $subject::parseLimit(['limit' => $value]);
    }

    public static function invalidLimits(): array
    {
        return [
            'negative' => ['-1'],
            'zero' => ['0'],
            'non-numeric' => ['abc'],
            'trailing garbage' => ['10abc'],
        ];
    }

    public function testParseFocusArgTrimsAndDropsEmptyValues(): void
    {
        $subject = $this->newSubject();

        self::assertSame(['12', 'abc'], $subject::parseFocus(['focus' => ' 12, ,abc ']));
    }

    public function testParseFocusArgReturnsNullWhenAbsent(): void
    {
        $subject = $this->newSubject();

        self::assertNull($subject::parseFocus([]));
    }
}
