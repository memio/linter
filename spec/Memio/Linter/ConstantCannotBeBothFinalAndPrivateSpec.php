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

use Memio\Model\Constant;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class ConstantCannotBeBothFinalAndPrivateSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_final_constants(): void
    {
        $model = (new Constant('LIMIT', '10'))->makeFinal();

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_private_constants(): void
    {
        $model = (new Constant('LIMIT', '10'))->makePrivate();

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_final_private_constants(): void
    {
        $model = (new Constant('LIMIT', '10'))->makeFinal()->makePrivate();

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
