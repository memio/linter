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

class ObjectArgumentCanOnlyDefaultToNull implements Constraint
{
    public function validate($model): Violation
    {
        if (!$model->type->isObject || null === $model->defaultValue || 'null' === $model->defaultValue) {
            return new NoneViolation();
        }
        // Since PHP 8.1, it can also be a new object, an enum case or a constant holding one
        $canBeAnObject = 1 === preg_match('/^new\s|^[\w\\\\]+::\w+$/', $model->defaultValue);
        if (!$canBeAnObject) {
            return new SomeViolation("Argument \${$model->name} of type {$model->type->name} can only default to NULL, a new object, an enum case or a constant");
        }

        return new NoneViolation();
    }
}
