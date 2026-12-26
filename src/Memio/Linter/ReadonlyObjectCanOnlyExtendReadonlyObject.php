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

class ReadonlyObjectCanOnlyExtendReadonlyObject implements Constraint
{
    public function validate($model): Violation
    {
        if (null === $model->parent || $model->isReadonly === $model->parent->isReadonly) {
            return new NoneViolation();
        }
        if ($model->isReadonly) {
            return new SomeViolation("Readonly class {$model->getName()} can only extend a readonly class, and {$model->parent->getName()} isn't one");
        }

        return new SomeViolation("Class {$model->getName()} must be readonly, because it extends the readonly class {$model->parent->getName()}");
    }
}
