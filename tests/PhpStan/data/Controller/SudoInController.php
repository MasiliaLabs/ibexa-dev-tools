<?php

declare(strict_types=1);

namespace Masilia\Fixture\Bundle\Controller;

use Ibexa\Contracts\Core\Repository\Repository;

final class SudoInController
{
    public function __construct(private readonly Repository $repository)
    {
    }

    public function show(): mixed
    {
        return $this->repository->sudo(static fn (): int => 1);
    }
}
