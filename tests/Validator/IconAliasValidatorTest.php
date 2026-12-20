<?php

declare(strict_types=1);

namespace App\Tests\Validator;

use App\Validator\IconAlias;
use App\Validator\IconAliasValidator;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\ConstraintValidatorInterface;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;

/**
 * @extends ConstraintValidatorTestCase<IconAliasValidator>
 */
final class IconAliasValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullIsValid(): void
    {
        $this->validator->validateInContext(null, new IconAlias(), $this->context);

        $this->assertNoViolation();
    }

    public function testEmptyStringIsValid(): void
    {
        $this->validator->validateInContext('', new IconAlias(), $this->context);

        $this->assertNoViolation();
    }

    public function testKnownAliasIsValid(): void
    {
        $this->validator->validateInContext('wifi', new IconAlias(), $this->context);

        $this->assertNoViolation();
    }

    public function testUnknownAliasIsInvalid(): void
    {
        $constraint = new IconAlias();
        $this->validator->validateInContext('unknown', $constraint, $this->context);

        $this->buildViolation($constraint->message)
            ->setParameter('{{ value }}', '"unknown"')
            ->assertRaised();
    }

    public function testFullIconNameIsInvalid(): void
    {
        $constraint = new IconAlias();
        $this->validator->validateInContext('fa7-solid:wifi', $constraint, $this->context);

        $this->buildViolation($constraint->message)
            ->setParameter('{{ value }}', '"fa7-solid:wifi"')
            ->assertRaised();
    }

    public function testNonStringValueThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);

        $this->validator->validateInContext(42, new IconAlias(), $this->context);
    }

    public function testUnexpectedConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);

        $this->validator->validateInContext('wifi', new NotBlank(), $this->context);
    }

    protected function createValidator(): ConstraintValidatorInterface
    {
        return new IconAliasValidator(['tv', 'wifi']);
    }
}
