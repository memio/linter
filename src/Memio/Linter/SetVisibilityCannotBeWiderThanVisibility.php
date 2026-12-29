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

class SetVisibilityCannotBeWiderThanVisibility implements Constraint
{
    private const array WIDTHS = ['private' => 0, 'protected' => 1, 'public' => 2];

    public function validate($model): Violation
    {
        if ('' === $model->setVisibility) {
            return new NoneViolation();
        }
        // PHP uses public when a property has no visibility
        $visibility = '' === $model->visibility ? 'public' : $model->visibility;
        if (self::WIDTHS[$model->setVisibility] > self::WIDTHS[$visibility]) {
            return new SomeViolation("Property \${$model->name} is {$visibility}, so its set visibility cannot be {$model->setVisibility}");
        }

        return new NoneViolation();
    }
}
