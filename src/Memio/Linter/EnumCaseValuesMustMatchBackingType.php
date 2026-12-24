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

class EnumCaseValuesMustMatchBackingType implements Constraint
{
    public function validate($model): Violation
    {
        $isBacked = null !== $model->backingType;
        $messages = [];
        foreach ($model->cases as $case) {
            if ($isBacked && null === $case->value) {
                $messages[] = "Case {$model->getName()}::{$case->name} must have a value, because its enum has a backing type";
            }
            if (!$isBacked && null !== $case->value) {
                $messages[] = "Case {$model->getName()}::{$case->name} cannot have a value, because its enum has no backing type";
            }
        }

        return [] === $messages
            ? new NoneViolation()
            : new SomeViolation(implode("\n", $messages));
    }
}
