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

class ReadonlyPropertyCannotHaveDefaultValue implements Constraint
{
    public function validate($model): Violation
    {
        if ($model->isReadonly && null !== $model->defaultValue) {
            return new SomeViolation("Readonly property \${$model->name} cannot have a default value");
        }

        return new NoneViolation();
    }
}
