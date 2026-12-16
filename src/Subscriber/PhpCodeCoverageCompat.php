<?php

declare(strict_types=1);

namespace TH\DocTest\Subscriber;

use SebastianBergmann\CodeCoverage\CodeCoverage as PhpCodeCoverage;
use SebastianBergmann\CodeCoverage\Driver\Driver;
use SebastianBergmann\CodeCoverage\Driver\Selector;
use SebastianBergmann\CodeCoverage\Filter;
use SebastianBergmann\CodeCoverage\Node\Directory;
use SebastianBergmann\CodeCoverage\Report\Clover;

/**
 * Bridges the php-code-coverage API changes between the majors shipped with
 * the supported PHPUnit versions (11 to 14).
 *
 * @internal
 */
final class PhpCodeCoverageCompat
{
    /**
     * php-code-coverage 14 (PHPUnit 13) deprecates `forLineCoverage()` in favor
     * of `select()`, which older majors lack. Called through a callable typed
     * for both majors, so static analysis holds whichever one is installed.
     */
    public static function lineCoverageDriver(Filter $filter): Driver
    {
        $selector = new Selector();

        /** @var callable(Filter): Driver $select */
        $select = \method_exists($selector, 'select') ? [$selector, 'select'] : [$selector, 'forLineCoverage'];

        return $select($filter);
    }

    /**
     * php-code-coverage 14 (PHPUnit 13) reports from the built node tree,
     * older majors from the CodeCoverage object itself
     *
     * @param non-empty-string $filename
     */
    public static function writeClover(PhpCodeCoverage $coverage, string $filename): void
    {
        $parameter = (new \ReflectionMethod(Clover::class, 'process'))->getParameters()[0] ?? null;
        $type = $parameter?->getType();
        $report =
            $type instanceof \ReflectionNamedType && $type->getName() === Directory::class
                ? $coverage->getReport()
                : $coverage;

        /** @var callable(Directory|PhpCodeCoverage, non-empty-string): string $process */
        $process = [new Clover(), 'process'];
        $process($report, $filename);
    }
}
