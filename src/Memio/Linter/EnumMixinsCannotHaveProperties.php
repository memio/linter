<?php

declare(strict_types=1);

/*
 * This file is part of the memio/model package.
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

class EnumMixinsCannotHaveProperties implements Constraint
{
    public function validate($model): Violation
    {
        foreach (NestedMixins::of($model) as $mixin) {
            $properties = $mixin->properties;
            foreach ($mixin->methods as $method) {
                foreach ($method->arguments as $argument) {
                    if ($argument->isPromoted()) {
                        $properties[] = $argument;
                    }
                }
            }
            foreach ($properties as $property) {
                return new SomeViolation("Enum {$model->getName()} cannot use trait {$mixin->getName()}, because it has a property \${$property->name}");
            }
        }

        return new NoneViolation();
    }
}
