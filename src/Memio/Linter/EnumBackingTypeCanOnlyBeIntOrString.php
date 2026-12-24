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

class EnumBackingTypeCanOnlyBeIntOrString implements Constraint
{
    public function validate($model): Violation
    {
        if (null !== $model->backingType && ($model->backingType->isNullable || !in_array($model->backingType->name, ['int', 'string'], true))) {
            return new SomeViolation("Enum {$model->getName()} can only be backed by int or string, not {$model->backingType->name}");
        }

        return new NoneViolation();
    }
}
