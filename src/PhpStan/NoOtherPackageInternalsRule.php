<?php

declare(strict_types=1);

namespace Masilia\DevTools\PhpStan;

use PhpParser\Node;
use PhpParser\Node\UseItem;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * A Masilia package talks to another one through its contracts (`Masilia\Contracts\<Package>`): the classes of its library
 * (`Masilia\<Package>`) and of its bundle (`Masilia\Bundle\<Package>`) are its own business.
 *
 * `@internal` cannot say it: PHPStan only applies it between root namespaces, and all of the packages are under `Masilia\`.
 *
 * @implements Rule<UseItem>
 */
final class NoOtherPackageInternalsRule implements Rule
{
    private const string NAME = '/^Masilia\\\\(?:(Bundle|Contracts)\\\\)?(\w+)(?:\\\\|$)/';

    public function getNodeType(): string
    {
        return UseItem::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $own = self::parse($scope->getNamespace() ?? '');
        $used = self::parse($node->name->toString());
        if ($own === null || $used === null || $used['kind'] === 'Contracts' || $own['package'] === $used['package']) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                '%s is a class of the package %s, which this package (%s) may only use through its contracts (Masilia\Contracts\%s).',
                $node->name->toString(),
                $used['package'],
                $own['package'],
                $used['package'],
            ))->identifier('masilia.otherPackageInternals')->build(),
        ];
    }

    /** @return array{kind: string, package: string}|null */
    private static function parse(string $name): ?array
    {
        if (preg_match(self::NAME, $name, $m) !== 1) {
            return null;
        }

        return ['kind' => $m[1] === '' ? 'Library' : $m[1], 'package' => $m[2]];
    }
}
