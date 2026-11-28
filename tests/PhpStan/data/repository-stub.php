<?php

declare(strict_types=1);

namespace Ibexa\Contracts\Core\Repository;

interface Repository
{
    public function sudo(callable $callback): mixed;
}
