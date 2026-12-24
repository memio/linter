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

use Memio\Validator\Constraint;
use Memio\Validator\Violation;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;

class IntersectionTypeCanOnlyHaveObjects implements Constraint
{
    public function validate($model): Violation
    {
        if (null === $model->type || !$model->type->isIntersectionType) {
            return new NoneViolation();
        }
        if ($model->type->isNullable) {
            return new SomeViolation("\${$model->name} cannot have a nullable intersection type");
        }
        foreach ($model->type->types as $type) {
            if (!$type->isObject && !in_array($type->name, ['parent', 'self'], true)) {
                return new SomeViolation("\${$model->name} cannot have {$type->name} in its intersection type, because it isn't a class or an interface");
            }
        }

        return new NoneViolation();
    }
}
