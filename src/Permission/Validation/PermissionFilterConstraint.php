<?php

declare(strict_types=1);

namespace DemosEurope\DemosplanAddon\Permission\Validation;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute]
class PermissionFilterConstraint extends Constraint
{
    public function validatedBy(): string
    {
        return PermissionFilterConstraintValidator::class;
    }
}
