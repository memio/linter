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

use Memio\Model\Argument;
use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class SetVisibilityCannotBeWiderThanVisibilitySpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_properties_without_set_visibility(): void
    {
        $this->validate(new Property('name'))->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_a_narrower_or_equal_set_visibility(): void
    {
        $this->validate(new Property('name')->makePublic()->makePrivateSet())->shouldHaveType(NoneViolation::class);
        $this->validate(new Property('name')->makePrivateSet())->shouldHaveType(NoneViolation::class);
        $this->validate(new Argument('string', 'name')->makePublicSet())->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_a_wider_set_visibility(): void
    {
        $this->validate(new Property('name')->makeProtectedSet())->shouldHaveType(SomeViolation::class);
        $this->validate(new Argument('string', 'name')->makeProtected()->makePublicSet())->shouldHaveType(SomeViolation::class);
    }
}
