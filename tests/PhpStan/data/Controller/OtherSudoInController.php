<?php

declare(strict_types=1);

namespace Masilia\Fixture\Bundle\Controller;

final class OtherSudoInController
{
    public function show(object $helper): mixed
    {
        return $helper->sudo();
    }
}
