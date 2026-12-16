<?php

declare(strict_types=1);

namespace TH\DocTest\Tests;

use PHPUnit\Framework\Assert;

/**
 * an unknown assertion name reaching Webmozart Assert fails differently per
 * major: 1.x rejects it from its `__callStatic` with a BadMethodCallException,
 * 2.x (no magic left) raises the native undefined-method Error
 */
final class UnknownWebmozartAssertion
{
    public static function assertThrown(string $method, \Throwable $thrown): void
    {
        if ($thrown instanceof \BadMethodCallException) {
            Assert::assertSame("No such method: {$method}", $thrown->getMessage());

            return;
        }

        Assert::assertInstanceOf(\Error::class, $thrown);
        Assert::assertSame("Call to undefined method Webmozart\\Assert\\Assert::{$method}()", $thrown->getMessage());
    }
}
