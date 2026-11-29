<?php

declare(strict_types=1);

namespace Masilia\DevTools\Tests\PhpStan;

use Masilia\DevTools\PhpStan\NoOtherPackageInternalsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/** @extends RuleTestCase<NoOtherPackageInternalsRule> */
final class NoOtherPackageInternalsRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoOtherPackageInternalsRule();
    }

    public function testTheClassesOfAnotherPackageAreRefusedAndItsContractsAreNot(): void
    {
        $this->analyse([__DIR__.'/data/Layers/UsesAnotherPackage.php'], [
            ['Masilia\Bundle\IbexaBlocks\Site\SettingsProvider is a class of the package IbexaBlocks, which this package (IbexaAiCraft) may only use through its contracts (Masilia\Contracts\IbexaBlocks).', 7],
            ['Masilia\IbexaBlocks\Value\Image is a class of the package IbexaBlocks, which this package (IbexaAiCraft) may only use through its contracts (Masilia\Contracts\IbexaBlocks).', 11],
        ]);
    }
}
