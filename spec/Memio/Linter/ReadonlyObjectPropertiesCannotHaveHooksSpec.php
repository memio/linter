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
use Memio\Model\Objekt;
use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class ReadonlyObjectPropertiesCannotHaveHooksSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_hooks_in_other_classes(): void
    {
        $this->validate(new Objekt('Vendor\Project\User')->addProperty(new Property('name')->makePublic()->setType('string')->addHook(new Hook('get'))))->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_properties_without_hooks(): void
    {
        $this->validate(new Objekt('Vendor\Project\User')->makeReadonly()->addProperty(new Property('name')->makePublic()->setType('string')))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_hooks_in_readonly_classes(): void
    {
        $this->validate(new Objekt('Vendor\Project\User')->makeReadonly()->addProperty(new Property('name')->makePublic()->setType('string')->addHook(new Hook('get'))))->shouldHaveType(SomeViolation::class);
    }
}
