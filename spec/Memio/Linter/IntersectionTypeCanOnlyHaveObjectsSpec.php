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

class IntersectionTypeCanOnlyHaveObjectsSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_intersections_of_objects(): void
    {
        $model = new Argument('Countable&Iterator', 'items');

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_other_types(): void
    {
        $model = new Argument('int', 'id');

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_untyped_properties(): void
    {
        $model = new Property('id');

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_intersections_with_non_objects(): void
    {
        $model = new Argument('Countable&int', 'items');

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_nullable_intersections(): void
    {
        $model = (new Property('items'))->setType('?Countable&Iterator');

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_accepts_intersections_of_objects_in_a_union(): void
    {
        $this->validate((new Property('items'))->setType('(Countable&Iterator)|null'))->shouldHaveType(NoneViolation::class);
        $this->validate((new Constant('ITEMS', 'null'))->setType('(Countable&Iterator)|null'))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_intersections_with_non_objects_in_a_union(): void
    {
        $this->validate((new Property('items'))->setType('(Countable&int)|null'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Constant('ITEMS', 'null'))->setType('Countable&int'))->shouldHaveType(SomeViolation::class);
    }
}
