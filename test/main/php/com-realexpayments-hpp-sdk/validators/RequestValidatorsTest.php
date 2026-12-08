<?php

namespace com\realexpayments\hpp\sdk\validators;

use com\realexpayments\hpp\sdk\domain\Flag;
use com\realexpayments\hpp\sdk\domain\HppRequest;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validation;

final class RequestValidatorsTest extends TestCase
{
    /** @dataProvider cardOnlyAmounts */
    public function testCardOnlyAmount(string $cardOnly, string $amount, bool $expectedViolation): void
    {
        $request = (new HppRequest())->addValidateCardOnly($cardOnly)->addAmount($amount);

        $violations = Validation::createValidator()->validate($request, new OtbAmount());

        self::assertViolation(
            $violations,
            $expectedViolation,
            'amount',
            ValidationMessages::hppRequest_amount_otb
        );
    }

    public static function cardOnlyAmounts(): array
    {
        return [
            'standard payment' => [Flag::FALSE, '100', false],
            'card-only with zero amount' => [Flag::TRUE, '0', false],
            'card-only with positive amount' => [Flag::TRUE, '100', true],
        ];
    }

    /** @dataProvider supplementaryLengths */
    public function testSupplementaryDataLength(string $value, bool $expectedViolation): void
    {
        $request = (new HppRequest())->addSupplementaryData(['COMMENT' => $value]);

        $violations = Validation::createValidator()->validate($request, new SupplementaryDataLength());

        self::assertViolation(
            $violations,
            $expectedViolation,
            'supplementaryData',
            ValidationMessages::hppRequest_supplementary_data_size
        );
    }

    public static function supplementaryLengths(): array
    {
        return [
            '255 bytes' => [str_repeat('a', 255), false],
            '256 bytes' => [str_repeat('a', 256), true],
            '256 bytes of multibyte characters' => [str_repeat('é', 128), true],
        ];
    }

    /** @dataProvider supplementaryPatterns */
    public function testSupplementaryDataPattern(string $value, bool $expectedViolation): void
    {
        $request = (new HppRequest())->addSupplementaryData(['COMMENT' => $value]);

        $violations = Validation::createValidator()->validate($request, new SupplementaryDataPattern());

        self::assertViolation(
            $violations,
            $expectedViolation,
            'supplementaryData',
            ValidationMessages::hppRequest_supplementary_data_pattern
        );
    }

    public static function supplementaryPatterns(): array
    {
        return [
            'allowed characters' => ['Café 123 + £', false],
            'unsupported character' => ['Café ☃', true],
        ];
    }

    private static function assertViolation(
        ConstraintViolationListInterface $violations,
        bool $expectedViolation,
        string $path,
        string $message
    ): void {
        self::assertCount((int) $expectedViolation, $violations);
        if ($expectedViolation) {
            self::assertSame($path, $violations[0]->getPropertyPath());
            self::assertSame($message, $violations[0]->getMessage());
        }
    }
}
