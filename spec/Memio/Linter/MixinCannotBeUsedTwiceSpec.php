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

namespace spec\Memio\Linter;

use Memio\Model\Mixin;
use Memio\Model\Objekt;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class MixinCannotBeUsedTwiceSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_different_mixins(): void
    {
        $model = (new Objekt('Vendor\Project\User'))
            ->addMixin(new Mixin('Vendor\Project\HasName'))
            ->addMixin(new Mixin('Vendor\Project\HasEmail'))
        ;

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_the_same_mixin_twice(): void
    {
        $model = (new Objekt('Vendor\Project\User'))
            ->addMixin(new Mixin('Vendor\Project\HasName'))
            ->addMixin(new Mixin('Vendor\Project\HasName'))
        ;

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
