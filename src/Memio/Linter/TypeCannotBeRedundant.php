<?php

declare(strict_types=1);

/*
 * This file is part of the memio/linter package.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Memio\Linter;

use Memio\Model\Constant;
use Memio\Model\Type;
use Memio\Validator\Constraint;
use Memio\Validator\Violation;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;

class TypeCannotBeRedundant implements Constraint
{
    public function validate($model): Violation
    {
        $reason = null === $model->type ? null : $this->findReason($model->type);
        if (null === $reason) {
            return new NoneViolation();
        }
        $name = $model instanceof Constant ? $model->name : "\${$model->name}";

        return new SomeViolation("{$name} cannot be of type {$model->type->name}, because {$reason}");
    }

    private function findReason(Type $type): ?string
    {
        foreach ([$type, ...$type->types] as $part) {
            $names = $this->split($part);
            if ($part->isIntersectionType && $names !== array_unique($names)) {
                return "{$part->name} has the same type twice";
            }
        }
        if (!$type->isUnionType) {
            $alreadyAcceptsNull = in_array($type->name, ['mixed', 'null'], true);

            return $type->isNullable && $alreadyAcceptsNull ? "{$type->name} is already nullable" : null;
        }
        $parts = array_map($this->split(...), $type->types);
        $names = array_map(static fn (array $part): string => implode('&', $part), $parts);
        if ($type->isNullable && !in_array('null', $names, true)) {
            return 'unions are made nullable with `|null` instead of `?`';
        }
        if (in_array('mixed', $names, true)) {
            return 'mixed already includes all types';
        }
        if (in_array('true', $names, true) && in_array('false', $names, true)) {
            return 'true and false together are a bool';
        }
        foreach ($type->types as $index => $part) {
            if (in_array('object', $names, true) && ($part->isObject || $part->isIntersectionType || in_array($part->name, ['parent', 'self', 'static'], true))) {
                return "object already includes {$part->name}";
            }
            foreach ($parts as $otherIndex => $other) {
                if ($index !== $otherIndex && $this->includes($other, $parts[$index])) {
                    return "{$type->types[$otherIndex]->name} already includes {$part->name}";
                }
            }
        }

        return null;
    }

    /** PHP ignores the case and the order of the types, e.g. `A&B` is the same as `b&a` */
    private function split(Type $type): array
    {
        $names = array_map(
            static fn (Type $part): string => strtolower(ltrim($part->name, '\\')),
            $type->types ?: [$type],
        );
        sort($names);

        return $names;
    }

    private function includes(array $wide, array $narrow): bool
    {
        $isIncluded = match ($wide) {
            ['bool'] => in_array($narrow, [['true'], ['false']], true),
            ['iterable'] => in_array($narrow, [['array'], ['traversable']], true),
            default => false,
        };

        // An object that is `A&B` is also an `A`
        return $isIncluded || [] === array_diff($wide, $narrow);
    }
}
