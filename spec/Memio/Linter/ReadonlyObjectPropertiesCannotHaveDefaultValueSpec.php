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
use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class ReadonlyObjectPropertiesCannotHaveDefaultValueSpec extends ObjectBehavior
{
    function it_is_a_constraint(): void
    {
        $this->shouldImplement(Constraint::class);
    }

    function it_accepts_properties_without_default_value(): void
    {
        $model = (new Objekt('Vendor\Project\MyClass'))->makeReadonly()->addProperty((new Property('limit'))->setType('int'));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_accepts_default_values_in_other_classes(): void
    {
        $model = (new Objekt('Vendor\Project\MyClass'))->addProperty((new Property('limit'))->setType('int')->setDefaultValue('10'));

        $this->validate($model)->shouldHaveType(NoneViolation::class);
    }

    function it_rejects_default_values_in_readonly_classes(): void
    {
        $model = (new Objekt('Vendor\Project\MyClass'))->makeReadonly()->addProperty((new Property('limit'))->setType('int')->setDefaultValue('10'));

        $this->validate($model)->shouldHaveType(SomeViolation::class);
    }
}
