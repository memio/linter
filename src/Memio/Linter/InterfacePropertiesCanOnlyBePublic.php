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

class InterfacePropertiesCanOnlyBePublic implements Constraint
{
    public function validate($model): Violation
    {
        foreach ($model->properties as $property) {
            if ('public' !== $property->visibility) {
                return new SomeViolation("Interface property {$model->getName()}::\${$property->name} can only be public");
            }
        }

        return new NoneViolation();
    }
}
