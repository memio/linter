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

class MixinCannotBeUsedTwice implements Constraint
{
    public function validate($model): Violation
    {
        $nameCount = [];
        foreach ($model->mixins as $mixin) {
            // The short name is the one used in the generated code
            $nameCount[$mixin->getName()] ??= 0;
            ++$nameCount[$mixin->getName()];
        }
        $messages = [];
        foreach ($nameCount as $name => $count) {
            if ($count > 1) {
                $messages[] = "{$model->getName()} cannot use trait {$name} more than once ({$count} occurrences)";
            }
        }

        return [] === $messages
            ? new NoneViolation()
            : new SomeViolation(implode("\n", $messages));
    }
}
