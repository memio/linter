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

class VirtualPropertyCannotHaveDefaultValueSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_a_default_value_without_hooks(): void
    {
        $this->validate(new Property('name')->makePublic()->setType('string')->setDefaultValue("''"))->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_a_default_value_when_a_hook_uses_the_property(): void
    {
        $this->validate(new Property('name')->makePublic()->setType('string')->setDefaultValue("''")->addHook(new Hook('get')->setBody('            return $this->name;')))->shouldHaveType(NoneViolation::class);
        $this->validate(new Property('name')->makePublic()->setType('string')->setDefaultValue("''")->addHook(new Hook('get')->setBody('            return $this?->name;')))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_a_default_value_when_no_hook_uses_the_property(): void
    {
        $this->validate(new Property('name')->makePublic()->setType('string')->setDefaultValue("''")->addHook(new Hook('get')->setBody('            return $this->nameWithTitle;')))->shouldHaveType(SomeViolation::class);
    }
}
