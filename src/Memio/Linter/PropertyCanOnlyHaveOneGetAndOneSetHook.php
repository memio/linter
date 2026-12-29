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

class PropertyCanOnlyHaveOneGetAndOneSetHook implements Constraint
{
    public function validate($model): Violation
    {
        $names = [];
        foreach ($model->hooks as $hook) {
            $name = strtolower($hook->name);
            if (!in_array($name, ['get', 'set'], true)) {
                return new SomeViolation("Property \${$model->name} cannot have a hook named {$hook->name}, only get and set");
            }
            if (in_array($name, $names, true)) {
                return new SomeViolation("Property \${$model->name} cannot have more than one {$name} hook");
            }
            $names[] = $name;
        }

        return new NoneViolation();
    }
}
