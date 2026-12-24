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

class ReadonlyObjectPropertiesMustHaveType implements Constraint
{
    public function validate($model): Violation
    {
        if (!$model->isReadonly) {
            return new NoneViolation();
        }
        $properties = $model->properties;
        foreach ($model->methods as $method) {
            foreach ($method->arguments as $argument) {
                if ($argument->isPromoted()) {
                    $properties[] = $argument;
                }
            }
        }
        foreach ($properties as $property) {
            if (!$property->type?->hasTypeHint) {
                return new SomeViolation("Property \${$property->name} must have a type, because {$model->getName()} is a readonly class");
            }
        }

        return new NoneViolation();
    }
}
