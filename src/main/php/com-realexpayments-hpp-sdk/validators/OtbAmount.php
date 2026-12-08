<?php

namespace com\realexpayments\hpp\sdk\validators;


use Attribute;
use Symfony\Component\Validator\Constraint;

/**
 * OTB amount validator. Amount must be set to 0 for OTB transactions.
 * For OTB transactions the validate card only flag is set to 1.
 *
 * @author vicpada
 */
#[Attribute(Attribute::TARGET_CLASS)]
class OtbAmount extends Constraint
{
    public $message = ValidationMessages::hppRequest_amount_otb;


    /**
     * @inheritdoc
     */
    public function validatedBy(): string
    {
        return get_class($this) . 'Validator';
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }


}
