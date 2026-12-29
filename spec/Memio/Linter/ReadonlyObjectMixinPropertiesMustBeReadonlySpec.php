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

use Memio\Model\Argument;
use Memio\Model\Method;
use Memio\Model\Mixin;
use Memio\Model\Objekt;
use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class ReadonlyObjectMixinPropertiesMustBeReadonlySpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_any_mixins_in_other_classes(): void
    {
        $model = (new Objekt('Vendor\Project\User'))->addMixin((new Mixin('Vendor\Project\HasName'))->addProperty((new Property('name'))->setType('string')));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_mixins_with_readonly_properties(): void
    {
        $model = (new Objekt('Vendor\Project\User'))->makeReadonly()->addMixin((new Mixin('Vendor\Project\HasName'))->addProperty((new Property('name'))->setType('string')->makeReadonly()));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_mixins_with_other_properties(): void
    {
        $model = (new Objekt('Vendor\Project\User'))->makeReadonly()->addMixin((new Mixin('Vendor\Project\HasName'))->addProperty((new Property('name'))->setType('string')));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_mixins_with_promoted_arguments_that_are_not_readonly(): void
    {
        $constructor = (new Method('__construct'))->addArgument((new Argument('string', 'name'))->makePrivate());
        $model = (new Objekt('Vendor\Project\User'))->makeReadonly()->addMixin((new Mixin('Vendor\Project\HasName'))->addMethod($constructor));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_mixins_that_use_mixins_with_other_properties(): void
    {
        $hasName = (new Mixin('Vendor\Project\HasName'))->addProperty((new Property('name'))->setType('string'));
        $model = (new Objekt('Vendor\Project\User'))->makeReadonly()->addMixin((new Mixin('Vendor\Project\HasIdentity'))->addMixin($hasName));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
