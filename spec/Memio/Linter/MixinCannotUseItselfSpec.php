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
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class MixinCannotUseItselfSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_other_mixins(): void
    {
        $model = (new Mixin('Vendor\Project\HasIdentity'))->addMixin(new Mixin('Vendor\Project\HasName'));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_a_mixin_that_uses_itself(): void
    {
        $model = new Mixin('Vendor\Project\HasName');
        $model->addMixin($model);

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_mixins_that_use_each_other(): void
    {
        $model = new Mixin('Vendor\Project\HasName');
        $model->addMixin((new Mixin('Vendor\Project\HasIdentity'))->addMixin($model));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
