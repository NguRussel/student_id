<?php
/**
 * src/Validator.php
 *
 * Pure validation functions with no side effects (no DB, no session,
 * no output). Previously this logic was scattered inline inside
 * signup.php/connect.php mixed with DB calls and header redirects,
 * which made it impossible to unit test. Pulling it out into its own
 * class is a first step toward a proper layered architecture:
 * Presentation (HTML forms) -> Controller (signup.php etc.)
 * -> Validation/Business rules (this file) -> Data access (config.php).
 */

class Validator
{
    /**
     * Returns an array of field => error message for any signup field
     * that fails validation. Empty array means the input is valid.
     */
    public static function validateSignup(array $input): array
    {
        $errors = [];

        foreach (['username', 'matricule', 'password', 'sex', 'email', 'phone', 'level'] as $field) {
            if (trim($input[$field] ?? '') === '') {
                $errors[$field] = ucfirst($field) . ' is required.';
            }
        }

        if (!empty($input['email']) && !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email address is not valid.';
        }

        if (!empty($input['password']) && strlen($input['password']) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }

        if (!empty($input['matricule']) && !preg_match('/^[A-Za-z0-9\-\/]+$/', $input['matricule'])) {
            $errors['matricule'] = 'Matricule contains invalid characters.';
        }

        if (!empty($input['phone']) && !preg_match('/^[0-9+\s\-]{6,20}$/', $input['phone'])) {
            $errors['phone'] = 'Phone number is not valid.';
        }

        return $errors;
    }

    public static function isValidMatricule(string $matricule): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9\-\/]+$/', $matricule);
    }

    public static function isValidEmail(string $email): bool
    {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}
