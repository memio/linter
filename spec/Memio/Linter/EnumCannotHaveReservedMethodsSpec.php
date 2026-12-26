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
use Memio\Model\Method;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class EnumCannotHaveReservedMethodsSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_other_methods(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->addMethod(new Method('label'));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_invokable_enums(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->addMethod(new Method('__invoke'));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_from_method_in_enums_without_backing_type(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->addMethod(new Method('from'));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_constructors(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->addMethod(new Method('__construct'));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_to_string_methods(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->addMethod(new Method('__toString'));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_cases_method(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->addMethod(new Method('cases'));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_from_method_in_backed_enums(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->setBackingType('int')->addMethod(new Method('from'));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
