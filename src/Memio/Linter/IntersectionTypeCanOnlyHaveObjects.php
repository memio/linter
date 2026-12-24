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

class IntersectionTypeCanOnlyHaveObjects implements Constraint
{
    public function validate($model): Violation
    {
        if (null === $model->type) {
            return new NoneViolation();
        }
        $name = $model instanceof Constant ? $model->name : "\${$model->name}";
        if ($model->type->isIntersectionType && $model->type->isNullable) {
            return new SomeViolation("{$name} cannot have a nullable intersection type, use `({$model->type->name})|null` instead");
        }
        // Unions can also have intersections, e.g. `(Countable&Iterator)|null`
        $intersections = array_filter(
            $model->type->isUnionType ? $model->type->types : [$model->type],
            static fn (Type $type): bool => $type->isIntersectionType,
        );
        foreach ($intersections as $intersection) {
            foreach ($intersection->types as $type) {
                if (!$type->isObject && !in_array($type->name, ['parent', 'self'], true)) {
                    return new SomeViolation("{$name} cannot have {$type->name} in its intersection type, because it isn't a class or an interface");
                }
            }
        }

        return new NoneViolation();
    }
}
