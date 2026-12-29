# Memio's Linter

A set of [Memio constraints](http://github.com/memio/validator) that check
[Memio models](http://github.com/memio/model) for syntax errors and the likes.

> **Note**: This package is part of [Memio](http://memio.github.io/memio), a highly opinionated PHP code generator.
> Have a look at [the main repository](http://github.com/memio/memio).

## Installation

Install it using [Composer](https://getcomposer.org/download):

```console
$ composer require memio/linter:^4.4
```

## Example

Usually we'd have to install [Memio](http://github.com/memio/memio) and use its
`Build::linter()` method to get a linter validator.

The alternative would be to build manually the validator as follow:

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Memio\Linter\AbstractMethodCannotHaveBody;
use Memio\Linter\CollectionCannotHaveNameDuplicates;
use Memio\Linter\ConcreteClassMethodsCannotBeAbstract;
use Memio\Linter\ConstantCannotBeBothFinalAndPrivate;
use Memio\Linter\EnumBackingTypeCanOnlyBeIntOrString;
use Memio\Linter\EnumCannotHaveReservedMethods;
use Memio\Linter\EnumCaseValuesMustMatchBackingType;
use Memio\Linter\EnumMethodsCannotBeAbstract;
use Memio\Linter\EnumMixinsCannotHaveProperties;
use Memio\Linter\GetOnlyVirtualPropertyCannotHaveSetVisibility;
use Memio\Linter\HookedPropertyCannotBeReadonly;
use Memio\Linter\HookedPropertyCannotBeStatic;
use Memio\Linter\InterfaceConstantsCanOnlyBePublic;
use Memio\Linter\InterfaceMethodsCanOnlyBePublic;
use Memio\Linter\InterfaceMethodsCannotBeFinal;
use Memio\Linter\InterfaceMethodsCannotBeStatic;
use Memio\Linter\InterfaceMethodsCannotHaveBody;
use Memio\Linter\InterfacePropertiesCanOnlyBePublic;
use Memio\Linter\InterfacePropertiesCannotBeFinal;
use Memio\Linter\InterfacePropertiesMustHaveHooks;
use Memio\Linter\InterfacePropertyHooksCannotHaveBody;
use Memio\Linter\IntersectionTypeCanOnlyHaveObjects;
use Memio\Linter\MethodCannotBeBothAbstractAndFinal;
use Memio\Linter\MethodCannotBeBothAbstractAndPrivate;
use Memio\Linter\MethodCannotBeBothAbstractAndStatic;
use Memio\Linter\MixinCannotBeUsedTwice;
use Memio\Linter\MixinCannotUseItself;
use Memio\Linter\ObjectArgumentCanOnlyDefaultToNull;
use Memio\Linter\OnlyArgumentsCanBeCallable;
use Memio\Linter\OnlyConstructorCanHavePromotedArguments;
use Memio\Linter\PropertyCanOnlyHaveOneGetAndOneSetHook;
use Memio\Linter\PropertyCannotBeBothFinalAndPrivate;
use Memio\Linter\PropertyWithSetVisibilityMustHaveType;
use Memio\Linter\ReadonlyArgumentMustHaveType;
use Memio\Linter\ReadonlyObjectCanOnlyExtendReadonlyObject;
use Memio\Linter\ReadonlyObjectMixinPropertiesMustBeReadonly;
use Memio\Linter\ReadonlyObjectPropertiesCannotBeStatic;
use Memio\Linter\ReadonlyObjectPropertiesCannotHaveDefaultValue;
use Memio\Linter\ReadonlyObjectPropertiesCannotHaveHooks;
use Memio\Linter\ReadonlyObjectPropertiesMustHaveType;
use Memio\Linter\ReadonlyPropertyCannotBeStatic;
use Memio\Linter\ReadonlyPropertyCannotHaveDefaultValue;
use Memio\Linter\ReadonlyPropertyMustHaveType;
use Memio\Linter\ReturnOnlyTypesCanOnlyBeUsedByMethods;
use Memio\Linter\SetVisibilityCannotBeWiderThanVisibility;
use Memio\Linter\StaticPropertyCannotHaveSetVisibility;
use Memio\Linter\TypeCannotBeRedundant;
use Memio\Linter\VirtualPropertyCannotHaveDefaultValue;
use Memio\Validator\ModelValidator\ArgumentValidator;
use Memio\Validator\ModelValidator\CollectionValidator;
use Memio\Validator\ModelValidator\ConstantValidator;
use Memio\Validator\ModelValidator\ContractValidator;
use Memio\Validator\ModelValidator\EnumValidator;
use Memio\Validator\ModelValidator\FileValidator;
use Memio\Validator\ModelValidator\MethodValidator;
use Memio\Validator\ModelValidator\MixinValidator;
use Memio\Validator\ModelValidator\ObjectValidator;
use Memio\Validator\ModelValidator\PropertyValidator;
use Memio\Validator\Validator;

$argumentValidator = new ArgumentValidator();
$argumentValidator->add(new IntersectionTypeCanOnlyHaveObjects());
$argumentValidator->add(new ObjectArgumentCanOnlyDefaultToNull());
$argumentValidator->add(new OnlyArgumentsCanBeCallable());
$argumentValidator->add(new PropertyWithSetVisibilityMustHaveType());
$argumentValidator->add(new ReadonlyArgumentMustHaveType());
$argumentValidator->add(new ReturnOnlyTypesCanOnlyBeUsedByMethods());
$argumentValidator->add(new SetVisibilityCannotBeWiderThanVisibility());
$argumentValidator->add(new TypeCannotBeRedundant());

$collectionValidator = new CollectionValidator();
$collectionValidator->add(new CollectionCannotHaveNameDuplicates());

$constantValidator = new ConstantValidator();
$constantValidator->add(new ConstantCannotBeBothFinalAndPrivate());
$constantValidator->add(new IntersectionTypeCanOnlyHaveObjects());
$constantValidator->add(new OnlyArgumentsCanBeCallable());
$constantValidator->add(new ReturnOnlyTypesCanOnlyBeUsedByMethods());
$constantValidator->add(new TypeCannotBeRedundant());

$propertyValidator = new PropertyValidator();
$propertyValidator->add(new GetOnlyVirtualPropertyCannotHaveSetVisibility());
$propertyValidator->add(new HookedPropertyCannotBeReadonly());
$propertyValidator->add(new HookedPropertyCannotBeStatic());
$propertyValidator->add(new IntersectionTypeCanOnlyHaveObjects());
$propertyValidator->add(new OnlyArgumentsCanBeCallable());
$propertyValidator->add(new PropertyCanOnlyHaveOneGetAndOneSetHook());
$propertyValidator->add(new PropertyCannotBeBothFinalAndPrivate());
$propertyValidator->add(new PropertyWithSetVisibilityMustHaveType());
$propertyValidator->add(new ReadonlyPropertyCannotBeStatic());
$propertyValidator->add(new ReadonlyPropertyCannotHaveDefaultValue());
$propertyValidator->add(new ReadonlyPropertyMustHaveType());
$propertyValidator->add(new ReturnOnlyTypesCanOnlyBeUsedByMethods());
$propertyValidator->add(new SetVisibilityCannotBeWiderThanVisibility());
$propertyValidator->add(new StaticPropertyCannotHaveSetVisibility());
$propertyValidator->add(new TypeCannotBeRedundant());
$propertyValidator->add(new VirtualPropertyCannotHaveDefaultValue());

$methodValidator = new MethodValidator($argumentValidator, $collectionValidator);
$methodValidator->add(new AbstractMethodCannotHaveBody());
$methodValidator->add(new MethodCannotBeBothAbstractAndFinal());
$methodValidator->add(new MethodCannotBeBothAbstractAndPrivate());
$methodValidator->add(new MethodCannotBeBothAbstractAndStatic());
$methodValidator->add(new OnlyConstructorCanHavePromotedArguments());

// Unlike the ones in classes, abstract methods in traits can be private or static
$mixinMethodValidator = new MethodValidator($argumentValidator, $collectionValidator);
$mixinMethodValidator->add(new AbstractMethodCannotHaveBody());
$mixinMethodValidator->add(new MethodCannotBeBothAbstractAndFinal());
$mixinMethodValidator->add(new OnlyConstructorCanHavePromotedArguments());

$contractValidator = new ContractValidator($collectionValidator, $methodValidator, $constantValidator, $propertyValidator);
$contractValidator->add(new InterfaceConstantsCanOnlyBePublic());
$contractValidator->add(new InterfaceMethodsCanOnlyBePublic());
$contractValidator->add(new InterfaceMethodsCannotBeFinal());
$contractValidator->add(new InterfaceMethodsCannotBeStatic());
$contractValidator->add(new InterfaceMethodsCannotHaveBody());
$contractValidator->add(new InterfacePropertiesCanOnlyBePublic());
$contractValidator->add(new InterfacePropertiesCannotBeFinal());
$contractValidator->add(new InterfacePropertiesMustHaveHooks());
$contractValidator->add(new InterfacePropertyHooksCannotHaveBody());

$objectValidator = new ObjectValidator($collectionValidator, $methodValidator, $constantValidator, $propertyValidator);
$objectValidator->add(new ConcreteClassMethodsCannotBeAbstract());
$objectValidator->add(new MixinCannotBeUsedTwice());
$objectValidator->add(new ReadonlyObjectCanOnlyExtendReadonlyObject());
$objectValidator->add(new ReadonlyObjectMixinPropertiesMustBeReadonly());
$objectValidator->add(new ReadonlyObjectPropertiesCannotBeStatic());
$objectValidator->add(new ReadonlyObjectPropertiesCannotHaveDefaultValue());
$objectValidator->add(new ReadonlyObjectPropertiesCannotHaveHooks());
$objectValidator->add(new ReadonlyObjectPropertiesMustHaveType());

$enumValidator = new EnumValidator($collectionValidator, $methodValidator, $constantValidator);
$enumValidator->add(new EnumBackingTypeCanOnlyBeIntOrString());
$enumValidator->add(new EnumCannotHaveReservedMethods());
$enumValidator->add(new EnumCaseValuesMustMatchBackingType());
$enumValidator->add(new EnumMethodsCannotBeAbstract());
$enumValidator->add(new EnumMixinsCannotHaveProperties());
$enumValidator->add(new MixinCannotBeUsedTwice());

$mixinValidator = new MixinValidator($collectionValidator, $mixinMethodValidator, $constantValidator, $propertyValidator);
$mixinValidator->add(new MixinCannotBeUsedTwice());
$mixinValidator->add(new MixinCannotUseItself());

$fileValidator = new FileValidator($contractValidator, $objectValidator, $enumValidator, $mixinValidator);

$linter = new Validator();
$linter->add($argumentValidator);
$linter->add($collectionValidator);
$linter->add($constantValidator);
$linter->add($propertyValidator);
$linter->add($methodValidator);
$linter->add($contractValidator);
$linter->add($objectValidator);
$linter->add($enumValidator);
$linter->add($mixinValidator);
$linter->add($fileValidator);

$linter->validate($anyModel);
```

Have a look at [the main respository](http://github.com/memio/memio) to discover the full power of Medio.

## Want to know more?

Memio uses [phpspec](http://phpspec.net/), which means the tests also provide the documentation.
Not convinced? Then clone this repository and run the following commands:

```console
make lib-init                        # Set up Docker environment
make phpspec arg='--format pretty'   # Run the specifications
```

> **Note**: Run `make` or `make help` to see all available commands.

You can see the current and past versions using one of the following:

* the `git tag` command
* the [releases page on Github](https://github.com/memio/memio/releases)
* the file listing the [changes between versions](CHANGELOG.md)

And finally some meta documentation:

* [copyright and MIT license](LICENSE)
* [versioning and branching models](VERSIONING.md)
* [contribution instructions](CONTRIBUTING.md)
