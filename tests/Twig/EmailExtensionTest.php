<?php

declare(strict_types=1);

namespace App\Tests\Twig;

use App\Twig\EmailExtension;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class EmailExtensionTest extends TestCase
{
    #[DataProvider('addresses')]
    public function testItHidesTheMiddleOfTheAddress(string $address, string $masked): void
    {
        self::assertSame($masked, EmailExtension::mask($address));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function addresses(): iterable
    {
        yield 'usual' => ['ainhoa@example.org', 'ai•••@example.org'];
        yield 'short local part' => ['a@example.org', 'a•••@example.org'];
        yield 'two letters' => ['ab@example.org', 'a•••@example.org'];
        yield 'no at sign' => ['nonsense', '•••'];
    }
}
