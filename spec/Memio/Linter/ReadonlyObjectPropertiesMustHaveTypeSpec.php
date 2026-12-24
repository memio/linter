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
use Memio\Model\Method;
use Memio\Model\Objekt;
use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class ReadonlyObjectPropertiesMustHaveTypeSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_typed_properties(): void
    {
        $this->validate((new Objekt('Vendor\Project\MyClass'))->makeReadonly()->addProperty((new Property('id'))->setType('int')))->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_untyped_properties_when_the_class_is_not_readonly(): void
    {
        $this->validate((new Objekt('Vendor\Project\MyClass'))->addProperty(new Property('id')))->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_untyped_arguments_that_are_not_promoted(): void
    {
        $this->validate((new Objekt('Vendor\Project\MyClass'))->makeReadonly()->addMethod((new Method('__construct'))->addArgument(new Argument('resource', 'stream'))))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_untyped_properties(): void
    {
        $this->validate((new Objekt('Vendor\Project\MyClass'))->makeReadonly()->addProperty(new Property('id')))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_untyped_promoted_arguments(): void
    {
        $this->validate((new Objekt('Vendor\Project\MyClass'))->makeReadonly()->addMethod((new Method('__construct'))->addArgument((new Argument('resource', 'stream'))->makePrivate())))->shouldHaveType(SomeViolation::class);
    }
}
