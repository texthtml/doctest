<?php

declare(strict_types=1);

namespace TH\DocTest\Tests\TestCase;

use PHPUnit\Framework\TestCase;
use TH\DocTest\TestCase\Example;
use TH\DocTest\Tests\UnknownWebmozartAssertion;

final class ExampleTest extends TestCase
{
    public function testUnknownAssertMethodWithPrefix(): void
    {
        // __callStatic proxies to Webmozart Assert; a bogus method name is expected to throw
        try {
            // @mago-expect analysis:non-documented-method
            Example::assertNoSuchMethod();
            static::fail('unknown assertions must throw');
        } catch (\Error|\BadMethodCallException $thrown) { // @mago-ignore analysis:avoid-catching-error (the native undefined-method Error IS the expected failure)
            UnknownWebmozartAssertion::assertThrown('NoSuchMethod', $thrown);
        }
    }

    public function testUnknownAssertMethodWithoutPrefix(): void
    {
        // __callStatic proxies to Webmozart Assert; a bogus method name is expected to throw
        try {
            // @mago-expect analysis:non-documented-method
            Example::noSuchMethod();
            static::fail('unknown assertions must throw');
        } catch (\Error|\BadMethodCallException $thrown) { // @mago-ignore analysis:avoid-catching-error (the native undefined-method Error IS the expected failure)
            UnknownWebmozartAssertion::assertThrown('noSuchMethod', $thrown);
        }
    }
}
