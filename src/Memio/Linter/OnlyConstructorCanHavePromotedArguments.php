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

class OnlyConstructorCanHavePromotedArguments implements Constraint
{
    public function validate($model): Violation
    {
        if ('__construct' === $model->name) {
            return new NoneViolation();
        }
        foreach ($model->arguments as $argument) {
            if ('' !== $argument->visibility) {
                return new SomeViolation(
                    "Method {$model->name} has promoted argument \${$argument->name},"
                    .' but only __construct can have promoted arguments',
                );
            }
        }

        return new NoneViolation();
    }
}
