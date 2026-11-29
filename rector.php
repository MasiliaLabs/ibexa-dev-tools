<?php

declare(strict_types=1);

// RectorConfig names the rules that it skips by string, on purpose: Rector would turn them into ::class.
return Masilia\DevTools\RectorConfig::create(__DIR__, exclude: ['tests/PhpStan/data', 'src/RectorConfig.php']);
