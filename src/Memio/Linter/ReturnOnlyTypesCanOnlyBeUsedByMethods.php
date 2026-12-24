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

class ReturnOnlyTypesCanOnlyBeUsedByMethods implements Constraint
{
    public function validate($model): Violation
    {
        if (in_array($model->type?->name, ['never', 'static', 'void'], true)) {
            return new SomeViolation("\${$model->name} cannot be of type {$model->type->name}, because it can only be a return type");
        }

        return new NoneViolation();
    }
}
