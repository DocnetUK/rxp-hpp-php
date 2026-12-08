<?php


namespace com\realexpayments\hpp\sdk\validators;


use Attribute;
use Symfony\Component\Validator\Constraint;

/**
 * Supplementary data cannot be longer than 255
 *
 * @author vicpada
 */
#[Attribute(Attribute::TARGET_CLASS)]
class SupplementaryDataLength  extends Constraint{
	public $message = ValidationMessages::hppRequest_supplementary_data_size;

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
