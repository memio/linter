# CHANGELOG

## 4.4.0: PHP 8.4 requirement, constraints for property hooks, set visibility and final properties

Dropped support for PHP <8.4

* added GetOnlyVirtualPropertyCannotHaveSetVisibility constraint
* added HookedPropertyCannotBeReadonly constraint
* added HookedPropertyCannotBeStatic constraint
* added InterfacePropertiesCanOnlyBePublic constraint
* added InterfacePropertiesCannotBeFinal constraint
* added InterfacePropertiesMustHaveHooks constraint
* added InterfacePropertyHooksCannotHaveBody constraint
* added PropertyCanOnlyHaveOneGetAndOneSetHook constraint
* added PropertyCannotBeBothFinalAndPrivate constraint
* added PropertyWithSetVisibilityMustHaveType constraint
* added ReadonlyObjectPropertiesCannotHaveHooks constraint
* added SetVisibilityCannotBeWiderThanVisibility constraint
* added StaticPropertyCannotHaveSetVisibility constraint
* added VirtualPropertyCannotHaveDefaultValue constraint
* upgraded dev tooling to PHP 8.4 rules

## 4.3.0: PHP 8.3 requirement, trait constraints

Dropped support for PHP <8.3

* added EnumMixinsCannotHaveProperties constraint
* added MixinCannotBeUsedTwice constraint
* added MixinCannotUseItself constraint
* added ReadonlyObjectMixinPropertiesMustBeReadonly constraint
* added ReadonlyObjectPropertiesCannotHaveDefaultValue constraint
* added ReadonlyPropertyCannotHaveDefaultValue constraint
* upgraded dev tooling to PHP 8.3 rules

## 4.2.0: PHP 8.2 requirement, readonly class and type constraints

Dropped support for PHP <8.2

* added ReadonlyObjectCanOnlyExtendReadonlyObject constraint
* added ReadonlyObjectPropertiesCannotBeStatic constraint
* added ReadonlyObjectPropertiesMustHaveType constraint
* added OnlyArgumentsCanBeCallable constraint
* added TypeCannotBeRedundant constraint
* changed IntersectionTypeCanOnlyHaveObjects to also check constants, and intersections in unions
* changed ReturnOnlyTypesCanOnlyBeUsedByMethods to also check constants, and unions
* upgraded dev tooling to PHP 8.2 rules, phpspec 8

## 4.1.0: PHP 8.1 requirement, readonly and enum constraints

Dropped support for PHP <8.1

* added ReadonlyPropertyMustHaveType constraint
* added ReadonlyPropertyCannotBeStatic constraint
* added ReadonlyArgumentMustHaveType constraint
* added ConstantCannotBeBothFinalAndPrivate constraint
* added InterfaceConstantsCanOnlyBePublic constraint
* added EnumBackingTypeCanOnlyBeIntOrString constraint
* added EnumCaseValuesMustMatchBackingType constraint
* added EnumCannotHaveReservedMethods constraint
* added EnumMethodsCannotBeAbstract constraint
* added IntersectionTypeCanOnlyHaveObjects constraint
* added ReturnOnlyTypesCanOnlyBeUsedByMethods constraint
* changed ObjectArgumentCanOnlyDefaultToNull to also accept new objects, enum cases and constants
* changed OnlyConstructorCanHavePromotedArguments to also reject readonly arguments
* upgraded dev tooling to PHP 8.1 rules, and allowed phpspec 8

## 4.0.0: PHP 8.0 requirement, constructor promotion constraint

Dropped support for PHP <8.0

* upgraded memio/model (from ^3.0 to ^4.0)
* upgraded memio/validator (from ^3.0 to ^4.0)
* added OnlyConstructorCanHavePromotedArguments constraint
* upgraded dev tooling (PHP CS Fixer 3, PHPStan 2, Rector 2)

## 3.0.1: Dockerised dev environment

* setup Github Actions
* changed tooling from scripts to Makefile
* installed phpstan as a dev depdendency
* installed swiss-knife as a dev depdendency
* installed rector as a dev depdendency
* upgraded PHP CS fixer to v2.19.3
* dockerized for local development

## 3.0.0: PHP 7.2 requirement, PHP 8 and phpspec 7 support

* dropped support for PHP <7.2
* added support for PHP 8
* added support for phpspec 7

## 2.0.0-alpha1, 2.0.0-alpha2: PHP 7

* dropped support for PHP < 7

## 1.0.2: Updated dependencies

* added support for PHP 7

## 1.0.1: Fixed Insight badge

* fixed Insight badge

## 1.0.0: Import

* imported constraints from [memio/validator](http://github.com/memio/validator) v1.0.0-rc1
