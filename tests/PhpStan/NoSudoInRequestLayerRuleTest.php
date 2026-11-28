<?php

declare(strict_types=1);

namespace Masilia\DevTools\Tests\PhpStan;

use Masilia\DevTools\PhpStan\NoSudoInRequestLayerRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/** @extends RuleTestCase<NoSudoInRequestLayerRule> */
final class NoSudoInRequestLayerRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoSudoInRequestLayerRule();
    }

    public function testSudoInAControllerIsReported(): void
    {
        $this->analyse([__DIR__ . '/data/repository-stub.php', __DIR__ . '/data/Controller/SudoInController.php'], [
            [
                'Masilia\Fixture\Bundle\Controller\SudoInController calls Repository::sudo(): permissions must not be lifted in code that answers a request.',
                17,
            ],
        ]);
    }

    public function testSudoInAnInstallerIsAllowed(): void
    {
        $this->analyse([__DIR__ . '/data/repository-stub.php', __DIR__ . '/data/Site/SudoInInstaller.php'], []);
    }

    public function testAnotherSudoMethodInAControllerIsAllowed(): void
    {
        $this->analyse([__DIR__ . '/data/Controller/OtherSudoInController.php'], []);
    }
}
