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

use Memio\Model\Hook;
use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class GetOnlyVirtualPropertyCannotHaveSetVisibilitySpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_properties_that_can_be_written(): void
    {
        $this->validate(new Property('name')->makePublic()->setType('string')->makePrivateSet())->shouldHaveType(NoneViolation::class);
        $this->validate(new Property('name')->makePublic()->setType('string')->makePrivateSet()->addHook(new Hook('get')->setBody('            return $this->name;')))->shouldHaveType(NoneViolation::class);
        $this->validate(new Property('name')->makePublic()->setType('string')->makePrivateSet()->addHook(new Hook('get')->setBody('            return $this->nameWithTitle;'))->addHook(new Hook('set')))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_properties_that_can_only_be_read(): void
    {
        $this->validate(new Property('name')->makePublic()->setType('string')->makePrivateSet()->addHook(new Hook('get')->setBody('            return $this->nameWithTitle;')))->shouldHaveType(SomeViolation::class);
    }
}
