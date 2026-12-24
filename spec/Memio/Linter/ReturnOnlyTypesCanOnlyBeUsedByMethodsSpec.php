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

class ReturnOnlyTypesCanOnlyBeUsedByMethodsSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_arguments_of_other_types(): void
    {
        $model = new Argument('self', 'other');

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_untyped_properties(): void
    {
        $model = new Property('id');

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_never_arguments(): void
    {
        $model = new Argument('never', 'id');

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_void_arguments(): void
    {
        $model = new Argument('void', 'id');

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_static_properties_types(): void
    {
        $model = (new Property('id'))->setType('static');

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_accepts_static_constants(): void
    {
        $this->validate((new Constant('ITEMS', 'null'))->setType('static'))->shouldHaveType(NoneViolation::class);
        $this->validate(new Constant('ITEMS', 'null'))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_return_only_types_for_constants(): void
    {
        $this->validate((new Constant('ITEMS', 'null'))->setType('void'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Constant('ITEMS', 'null'))->setType('never'))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_return_only_types_in_a_union(): void
    {
        $this->validate((new Property('items'))->setType('static|int'))->shouldHaveType(SomeViolation::class);
    }
}
