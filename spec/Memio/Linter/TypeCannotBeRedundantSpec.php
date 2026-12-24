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

class TypeCannotBeRedundantSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_single_types(): void
    {
        $this->validate(new Argument('null', 'items'))->shouldHaveType(NoneViolation::class);
        $this->validate((new Property('items'))->setType('?true'))->shouldHaveType(NoneViolation::class);
        $this->validate((new Constant('ITEMS', 'null'))->setType('?string'))->shouldHaveType(NoneViolation::class);
        $this->validate(new Property('items'))->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_unions_of_different_types(): void
    {
        $this->validate((new Property('items'))->setType('null|true'))->shouldHaveType(NoneViolation::class);
        $this->validate((new Property('items'))->setType('int|string|null'))->shouldHaveType(NoneViolation::class);
        $this->validate((new Property('items'))->setType('(Countable&Iterator)|null'))->shouldHaveType(NoneViolation::class);
        $this->validate((new Property('items'))->setType('(Countable&Iterator)|(Countable&ArrayAccess)'))->shouldHaveType(NoneViolation::class);
        $this->validate((new Property('items'))->setType('iterable|object'))->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_types_made_nullable_when_they_already_are(): void
    {
        $this->validate((new Property('items'))->setType('?null'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Constant('ITEMS', 'null'))->setType('?mixed'))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_nullable_unions_with_a_question_mark(): void
    {
        $this->validate((new Property('items'))->setType('?int|string'))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_mixed_in_a_union(): void
    {
        $this->validate((new Property('items'))->setType('mixed|int'))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_true_and_false_together(): void
    {
        $this->validate((new Property('items'))->setType('true|false'))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_duplicated_types(): void
    {
        $this->validate((new Property('items'))->setType('Countable&Countable'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('(Countable&Countable)|null'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('int|int'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('Vendor\Project\Foo|vendor\project\foo'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('(Countable&Iterator)|(Iterator&Countable)'))->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_types_included_in_another(): void
    {
        $this->validate((new Property('items'))->setType('bool|true'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('false|bool'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('iterable|array'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('Traversable|iterable'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('object|self'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('object|DateTime'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('object|(Countable&Iterator)'))->shouldHaveType(SomeViolation::class);
        $this->validate((new Property('items'))->setType('(Countable&Iterator)|Countable'))->shouldHaveType(SomeViolation::class);
    }
}
