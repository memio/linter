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
use Memio\Model\Enum;
use Memio\Model\Method;
use Memio\Model\Mixin;
use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class EnumMixinsCannotHavePropertiesSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_mixins_without_properties(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->addMixin((new Mixin('Vendor\Project\HasLabel'))->addMethod(new Method('label')));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_mixins_with_properties(): void
    {
        $model = (new Enum('Vendor\Project\Status'))->addMixin((new Mixin('Vendor\Project\HasLabel'))->addProperty(new Property('label')));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_mixins_with_promoted_arguments(): void
    {
        $constructor = (new Method('__construct'))->addArgument((new Argument('string', 'label'))->makePrivate());
        $model = (new Enum('Vendor\Project\Status'))->addMixin((new Mixin('Vendor\Project\HasLabel'))->addMethod($constructor));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_mixins_that_use_mixins_with_properties(): void
    {
        $hasLabel = (new Mixin('Vendor\Project\HasLabel'))->addProperty(new Property('label'));
        $model = (new Enum('Vendor\Project\Status'))->addMixin((new Mixin('Vendor\Project\HasDescription'))->addMixin($hasLabel));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
