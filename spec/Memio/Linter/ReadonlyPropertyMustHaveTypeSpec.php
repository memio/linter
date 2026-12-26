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

use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class ReadonlyPropertyMustHaveTypeSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_typed_readonly_properties(): void
    {
        $model = (new Property('id'))->makeReadonly()->setType('int');

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_untyped_properties(): void
    {
        $model = new Property('id');

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_untyped_readonly_properties(): void
    {
        $model = (new Property('id'))->makeReadonly();

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_readonly_properties_with_a_type_that_cannot_be_hinted(): void
    {
        $model = (new Property('stream'))->makeReadonly()->setType('resource');

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
