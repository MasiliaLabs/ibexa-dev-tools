<?php

declare(strict_types=1);

namespace Masilia\Fixture\Bundle\Site;

use Ibexa\Contracts\Core\Repository\Repository;

final readonly class SudoInInstaller
{
    public function __construct(private Repository $repository)
    {
    }

    public function install(): mixed
    {
        return $this->repository->sudo(static fn (): int => 1);
    }
}
