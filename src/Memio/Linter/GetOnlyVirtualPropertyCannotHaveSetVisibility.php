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

class GetOnlyVirtualPropertyCannotHaveSetVisibility implements Constraint
{
    public function validate($model): Violation
    {
        if ('' === $model->setVisibility || !HookedProperty::isVirtual($model)) {
            return new NoneViolation();
        }
        foreach ($model->hooks as $hook) {
            if ('set' === strtolower($hook->name)) {
                return new NoneViolation();
            }
        }

        return new SomeViolation("Property \${$model->name} cannot have a set visibility, because it can only be read");
    }
}
