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
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class OnlyConstructorCanHavePromotedArgumentsSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_constructor_with_promoted_args(): void
    {
        $method = (new Method('__construct'))
            ->addArgument(
                (new Argument('string', 'name'))->makePrivate(),
            )
        ;

        $this->validate($method)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_method_without_promoted_args(): void
    {
        $method = (new Method('render'))
            ->addArgument(new Argument('string', 'template'))
        ;

        $this->validate($method)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_non_constructor_with_promoted_args(): void
    {
        $method = (new Method('render'))
            ->addArgument(
                (new Argument('string', 'template'))->makePrivate(),
            )
        ;

        $this->validate($method)->shouldHaveType(SomeViolation::class);
    }

    function it_rejects_readonly_arguments_in_other_methods(): void
    {
        $method = (new Method('render'))
            ->addArgument((new Argument('string', 'template'))->makeReadonly())
        ;

        $this->validate($method)->shouldHaveType(SomeViolation::class);
    }
}
