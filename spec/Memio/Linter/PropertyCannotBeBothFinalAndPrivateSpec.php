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

class PropertyCannotBeBothFinalAndPrivateSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_final_properties_that_are_not_private(): void
    {
        $this->validate(new Property('name')->makePublic()->makeFinal())->shouldHaveType(NoneViolation::class);
        $this->validate(new Property('name')->makePublic()->makePrivateSet()->makeFinal())->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_private_properties_that_are_not_final(): void
    {
        $this->validate(new Property('name'))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_private_final_properties(): void
    {
        $this->validate(new Property('name')->makeFinal())->shouldHaveType(SomeViolation::class);
    }
}
