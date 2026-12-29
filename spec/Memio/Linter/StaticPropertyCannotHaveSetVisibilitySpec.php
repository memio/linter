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

namespace spec\Memio\Linter;

use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class StaticPropertyCannotHaveSetVisibilitySpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_static_properties_without_set_visibility(): void
    {
        $model = new Property('total')->makePublic()->setType('int')->makeStatic();

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_other_properties_with_set_visibility(): void
    {
        $model = new Property('total')->makePublic()->setType('int')->makePrivateSet();

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_static_properties_with_set_visibility(): void
    {
        $model = new Property('total')->makePublic()->setType('int')->makeStatic()->makePrivateSet();

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
