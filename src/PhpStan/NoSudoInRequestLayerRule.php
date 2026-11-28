<?php

declare(strict_types=1);

namespace Masilia\DevTools\PhpStan;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\ObjectType;

/**
 * Repository::sudo() lifts the permission checks: it belongs to installers and scanners, never to the code that answers a request.
 *
 * @implements Rule<MethodCall>
 */
final class NoSudoInRequestLayerRule implements Rule
{
    private const string REPOSITORY = \Ibexa\Contracts\Core\Repository\Repository::class;

    /** The namespaces of the code that answers a request. */
    private const array REQUEST_LAYERS = ['\Controller\\', '\Templating\\'];

    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if (!$node->name instanceof Node\Identifier || $node->name->toLowerString() !== 'sudo') {
            return [];
        }

        $class = $scope->getClassReflection();
        if ($class === null || !$this->isRequestLayer($class->getName())) {
            return [];
        }

        if (!(new ObjectType(self::REPOSITORY))->isSuperTypeOf($scope->getType($node->var))->yes()) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf('%s calls Repository::sudo(): permissions must not be lifted in code that answers a request.', $class->getName()))
                ->identifier('masilia.noSudoInRequestLayer')
                ->build(),
        ];
    }

    private function isRequestLayer(string $class): bool
    {
        foreach (self::REQUEST_LAYERS as $layer) {
            if (str_contains($class, $layer)) {
                return true;
            }
        }

        return false;
    }
}
