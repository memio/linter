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
use Memio\Model\Constant;
use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class OnlyArgumentsCanBeCallableSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_callable_arguments(): void
    {
        $this->validate(new Argument('callable', 'items'))->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_untyped_properties_and_constants(): void
    {
        $this->validate(new Property('items'))->shouldHaveType(NoneViolation::class);
        $this->validate(new Constant('ITEMS', 'null'))->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_other_types(): void
    {
        $this->validate((new Property('items'))->setType('Closure'))->shouldHaveType(NoneViolation::class);
        $this->validate((new Constant('ITEMS', 'null'))->setType('string'))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_callable_properties(): void
    {
        $this->validate((new Property('items'))->setType('callable'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('?callable'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('callable|int'))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_callable_constants(): void
    {
        $this->validate((new Constant('ITEMS', 'null'))->setType('callable'))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_callable_promoted_arguments(): void
    {
        $this->validate((new Argument('callable', 'items'))->makePrivate())->shouldHaveType(SomeViolation::class);
        $this->validate((new Argument('callable', 'items'))->makeReadonly())->shouldHaveType(SomeViolation::class);
    }
}
