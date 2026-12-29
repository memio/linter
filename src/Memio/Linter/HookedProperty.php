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

use Memio\Model\Hook;
use Memio\Model\Property;

/**
 * @internal
 */
final class HookedProperty
{
    /**
     * PHP doesn't store a value for properties with hooks that never use it: those are "virtual".
     */
    public static function isVirtual(Property $property): bool
    {
        if ([] === $property->hooks) {
            return false;
        }
        $pattern = '/\$this\??->'.preg_quote($property->name, '/').'\b/';

        return array_all($property->hooks, fn (Hook $hook): bool => 1 !== preg_match($pattern, $hook->body));
    }
}
