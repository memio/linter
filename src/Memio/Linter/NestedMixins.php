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

use Memio\Model\Enum;
use Memio\Model\Mixin;
use Memio\Model\Objekt;

/**
 * Finds the mixins a model uses, and the ones those use themselves.
 *
 * @internal
 */
final class NestedMixins
{
    /**
     * @return Mixin[]
     */
    public static function of(Enum|Mixin|Objekt $model): array
    {
        $found = [];
        $remaining = $model->mixins;
        while ([] !== $remaining) {
            $mixin = array_shift($remaining);
            // Mixins can use each other, so each one is only visited once
            if (in_array($mixin, $found, true)) {
                continue;
            }
            $found[] = $mixin;
            $remaining = [...$remaining, ...$mixin->mixins];
        }

        return $found;
    }
}
