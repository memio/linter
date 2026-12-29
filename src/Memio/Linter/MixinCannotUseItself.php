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

class MixinCannotUseItself implements Constraint
{
    public function validate($model): Violation
    {
        $fullyQualifiedName = $model->getFullyQualifiedName()->fullyQualifiedName;
        foreach (NestedMixins::of($model) as $mixin) {
            if ($mixin->getFullyQualifiedName()->fullyQualifiedName === $fullyQualifiedName) {
                return new SomeViolation("Trait {$model->getName()} cannot use itself, directly or through another trait");
            }
        }

        return new NoneViolation();
    }
}
