<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../src/Validator.php';

final class ValidatorTest extends TestCase
{
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'username'  => 'jdoe',
            'matricule' => 'ICTU-2024-001',
            'password'  => 'secret123',
            'sex'       => 'M',
            'email'     => 'jdoe@example.com',
            'phone'     => '+237 670000000',
            'level'     => '300',
        ], $overrides);
    }

    public function testValidSignupHasNoErrors(): void
    {
        $errors = Validator::validateSignup($this->validPayload());
        $this->assertSame([], $errors);
    }

    public function testMissingRequiredFieldsAreReported(): void
    {
        $errors = Validator::validateSignup([]);
        foreach (['username', 'matricule', 'password', 'sex', 'email', 'phone', 'level'] as $field) {
            $this->assertArrayHasKey($field, $errors);
        }
    }

    public function testInvalidEmailIsRejected(): void
    {
        $errors = Validator::validateSignup($this->validPayload(['email' => 'not-an-email']));
        $this->assertArrayHasKey('email', $errors);
    }

    public function testShortPasswordIsRejected(): void
    {
        $errors = Validator::validateSignup($this->validPayload(['password' => '123']));
        $this->assertArrayHasKey('password', $errors);
    }

    public function testMatriculeWithInvalidCharactersIsRejected(): void
    {
        $errors = Validator::validateSignup($this->validPayload(['matricule' => 'ICTU 2024 #001']));
        $this->assertArrayHasKey('matricule', $errors);
    }

    public function testMalformedPhoneIsRejected(): void
    {
        $errors = Validator::validateSignup($this->validPayload(['phone' => 'call-me-maybe']));
        $this->assertArrayHasKey('phone', $errors);
    }

    public function testIsValidMatriculeHelper(): void
    {
        $this->assertTrue(Validator::isValidMatricule('ICTU-2024-001'));
        $this->assertFalse(Validator::isValidMatricule('ICTU 2024 #001'));
    }

    public function testIsValidEmailHelper(): void
    {
        $this->assertTrue(Validator::isValidEmail('a@b.com'));
        $this->assertFalse(Validator::isValidEmail('nope'));
    }
}
