<?php

declare(strict_types=1);

namespace Masilia\DevTools;

use Rector\Configuration\RectorConfigBuilder;
use Rector\Php81\Rector\Array_\ArrayToFirstClassCallableRector;
use Rector\Symfony\CodeQuality\Rector\Class_\EventSubscriberToAttributeRector;

/** The Rector sets of the Masilia packages. From a package: `return Masilia\DevTools\RectorConfig::create(__DIR__);` in its `rector.php`. */
final class RectorConfig
{
    /**
     * @param list<string> $directories relative to $root
     * @param list<string> $exclude     paths, relative to $root, that are not touched (the fixtures of a test, say)
     */
    public static function create(string $root, array $directories = ['src', 'tests'], array $exclude = []): RectorConfigBuilder
    {
        return \Rector\Config\RectorConfig::configure()
            ->withPaths(array_map(static fn (string $directory): string => $root.'/'.$directory, $directories))
            ->withPhpSets(php83: true)
            ->withAttributesSets(symfony: true, doctrine: true)
            ->withComposerBased(symfony: true, doctrine: true, phpunit: true)
            // Turning a subscriber into an attribute changes how the service is registered, and an array callable into a closure changes
            // what the code that inspects it (the controllers of Symfony) sees: neither is done by a tool.
            ->withSkip([EventSubscriberToAttributeRector::class, ArrayToFirstClassCallableRector::class, ...array_map(static fn (string $path): string => $root.'/'.$path, $exclude)]);
    }
}
