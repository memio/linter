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

use Memio\Model\Enum;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class EnumBackingTypeCanOnlyBeIntOrStringSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_enums_without_backing_type(): void
    {
        $model = new Enum('Vendor\Project\Status');

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_int_enums(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->setBackingType('int');

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_string_enums(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->setBackingType('string');

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_float_enums(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->setBackingType('float');

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_union_enums(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->setBackingType('int|string');

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_nullable_enums(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->setBackingType('?int');

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
