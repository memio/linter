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

use Memio\Model\Argument;
use Memio\Model\Constant;
use Memio\Validator\Constraint;
use Memio\Validator\Violation;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;

class OnlyArgumentsCanBeCallable implements Constraint
{
    public function validate($model): Violation
    {
        // Promoted arguments are also properties
        if (null === $model->type || ($model instanceof Argument && !$model->isPromoted())) {
            return new NoneViolation();
        }
        foreach ($model->type->types ?: [$model->type] as $type) {
            if ('callable' === $type->name) {
                $name = $model instanceof Constant ? $model->name : "\${$model->name}";

                return new SomeViolation("{$name} cannot be of type callable, because PHP only allows it for arguments and return types");
            }
        }

        return new NoneViolation();
    }
}
