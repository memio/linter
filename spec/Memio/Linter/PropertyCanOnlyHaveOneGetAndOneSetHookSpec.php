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

class PropertyCanOnlyHaveOneGetAndOneSetHookSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_no_hooks(): void
    {
        $this->validate(new Property('name')->makePublic()->setType('string'))->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_get_and_set_hooks(): void
    {
        $this->validate(new Property('name')->makePublic()->setType('string')->addHook(new Hook('get')))->shouldHaveType(NoneViolation::class);
        $this->validate(new Property('name')->makePublic()->setType('string')->addHook(new Hook('get'))->addHook(new Hook('set')))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_other_hooks(): void
    {
        $this->validate(new Property('name')->makePublic()->setType('string')->addHook(new Hook('unset')))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_duplicated_hooks(): void
    {
        $this->validate(new Property('name')->makePublic()->setType('string')->addHook(new Hook('get'))->addHook(new Hook('GET')))->shouldHaveType(SomeViolation::class);
    }
}
