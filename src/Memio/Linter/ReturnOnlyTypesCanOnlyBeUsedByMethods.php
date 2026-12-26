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

use Memio\Model\Constant;
use Memio\Validator\Constraint;
use Memio\Validator\Violation;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;

class ReturnOnlyTypesCanOnlyBeUsedByMethods implements Constraint
{
    public function validate($model): Violation
    {
        if (null === $model->type) {
            return new NoneViolation();
        }
        $isConstant = $model instanceof Constant;
        // PHP allows constants to be `static`, but not properties and arguments
        $returnOnlyTypes = $isConstant ? ['never', 'void'] : ['never', 'static', 'void'];
        foreach ($model->type->types ?: [$model->type] as $type) {
            if (in_array($type->name, $returnOnlyTypes, true)) {
                $name = $isConstant ? $model->name : "\${$model->name}";

                return new SomeViolation("{$name} cannot be of type {$type->name}, because it can only be a return type");
            }
        }

        return new NoneViolation();
    }
}
