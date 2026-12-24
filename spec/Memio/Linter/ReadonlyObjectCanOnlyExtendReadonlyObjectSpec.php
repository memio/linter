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

use Memio\Model\Objekt;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class ReadonlyObjectCanOnlyExtendReadonlyObjectSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_classes_without_parent(): void
    {
        $this->validate((new Objekt('Vendor\Project\MyClass'))->makeReadonly())->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_readonly_classes_with_a_readonly_parent(): void
    {
        $this->validate((new Objekt('Vendor\Project\MyClass'))->makeReadonly()->extend((new Objekt('Vendor\Project\MyParent'))->makeReadonly()))->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_classes_and_parents_that_are_not_readonly(): void
    {
        $this->validate((new Objekt('Vendor\Project\MyClass'))->extend(new Objekt('Vendor\Project\MyParent')))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_readonly_classes_with_a_parent_that_is_not_readonly(): void
    {
        $this->validate((new Objekt('Vendor\Project\MyClass'))->makeReadonly()->extend(new Objekt('Vendor\Project\MyParent')))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_classes_that_are_not_readonly_with_a_readonly_parent(): void
    {
        $this->validate((new Objekt('Vendor\Project\MyClass'))->extend((new Objekt('Vendor\Project\MyParent'))->makeReadonly()))->shouldHaveType(SomeViolation::class);
    }
}
