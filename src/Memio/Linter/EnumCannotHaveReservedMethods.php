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

class EnumCannotHaveReservedMethods implements Constraint
{
    private const array RESERVED_METHODS = [
        'cases',
        '__clone',
        '__construct',
        '__debuginfo',
        '__destruct',
        '__get',
        '__isset',
        '__serialize',
        '__set',
        '__set_state',
        '__sleep',
        '__tostring',
        '__unserialize',
        '__unset',
        '__wakeup',
    ];
    private const array RESERVED_BACKED_METHODS = ['from', 'tryfrom'];

    public function validate($model): Violation
    {
        $reservedMethods = null === $model->backingType
            ? self::RESERVED_METHODS
            : [...self::RESERVED_METHODS, ...self::RESERVED_BACKED_METHODS];
        $messages = [];
        foreach ($model->methods as $method) {
            if (in_array(strtolower($method->name), $reservedMethods, true)) {
                $messages[] = "Enum {$model->getName()} cannot have method {$method->name}(), because PHP reserves it";
            }
        }

        return [] === $messages
            ? new NoneViolation()
            : new SomeViolation(implode("\n", $messages));
    }
}
