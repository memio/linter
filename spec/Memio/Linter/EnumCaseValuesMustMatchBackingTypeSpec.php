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
use Memio\Model\EnumCase;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class EnumCaseValuesMustMatchBackingTypeSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_cases_without_value_in_enums_without_backing_type(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->addCase(new EnumCase('Draft'));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_cases_with_value_in_backed_enums(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->setBackingType('int')->addCase(new EnumCase('Draft', '0'));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_cases_with_value_in_enums_without_backing_type(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->addCase(new EnumCase('Draft', '0'));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_cases_without_value_in_backed_enums(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->setBackingType('int')->addCase(new EnumCase('Draft'));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
