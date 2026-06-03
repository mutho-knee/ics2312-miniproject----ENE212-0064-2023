<?php

declare(strict_types=1);

namespace App;

use BadMethodCallException;

class FormValidator
{
    /**
     * Validate a student's name according to the project rules.
     *
     * A valid name should contain at least 2 visible characters after trimming and should
     * contain alphabetic characters, spaces, apostrophes, or hyphens only. Return null
     * when the value is valid, otherwise return a human-readable error message.
     *
     * @param string $name Raw name input from the form.
     *
     * @return string|null Null when valid, otherwise an error message.
     */
    public function validateName(string $name): ?string
    {
        $trimmed = trim($name);

        if (mb_strlen($trimmed) < 2) {
            return 'Name must contain at least 2 characters.';
        }

        // Allow letters (unicode), spaces, apostrophes and hyphens only
        if (!preg_match("/^[\p{L} '\\-]+$/u", $trimmed)) {
            return 'Name contains invalid characters.';
        }

        return null;
    }

    /**
     * Validate an email address using server-side rules.
     *
     * The implementation should reject malformed email addresses and return a clear error
     * message. Return null for a valid email address.
     *
     * @param string $email Raw email input from the form.
     *
     * @return string|null Null when valid, otherwise an error message.
     */
    public function validateEmail(string $email): ?string
    {
        $trimmed = trim($email);

        if ($trimmed === '') {
            return 'Email is required.';
        }

        if (!filter_var($trimmed, FILTER_VALIDATE_EMAIL)) {
            return 'Email address is malformed.';
        }

        return null;
    }

    /**
     * Validate an age value against the project range requirements.
     *
     * A valid age must be between 18 and 100 inclusive. Return null when the value is
     * accepted, otherwise return a human-readable error message.
     *
     * @param int $age Student age from the form submission.
     *
     * @return string|null Null when valid, otherwise an error message.
     */
    public function validateAge(int $age): ?string
    {
        if ($age < 18) {
            return 'Age must be at least 18.';
        }

        if ($age > 100) {
            return 'Age must be 100 or less.';
        }

        return null;
    }

    /**
     * Validate all required form fields and return an associative error list.
     *
     * The implementation should validate at least the `name`, `email`, and `age` fields.
     * Return an empty array when all fields are valid. When one or more fields fail
     * validation, return an associative array where the keys are field names and the
     * values are the related error messages.
     *
     * @param array<string, mixed> $input Submitted form data.
     *
     * @return array<string, string> Associative array of validation errors.
     */
    public function validateAll(array $input): array
    {
        $errors = [];

        $name = isset($input['name']) ? (string)$input['name'] : '';
        $email = isset($input['email']) ? (string)$input['email'] : '';

        // Age may be provided as string or int; ensure we handle both.
        $ageVal = $input['age'] ?? null;

        if ($name === '') {
            $errors['name'] = 'Name is required.';
        } else {
            $nameErr = $this->validateName($name);
            if ($nameErr !== null) {
                $errors['name'] = $nameErr;
            }
        }

        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } else {
            $emailErr = $this->validateEmail($email);
            if ($emailErr !== null) {
                $errors['email'] = $emailErr;
            }
        }

        if ($ageVal === null || $ageVal === '') {
            $errors['age'] = 'Age is required.';
        } else {
            // If numeric-ish, cast to int; otherwise produce an error.
            if (is_numeric($ageVal)) {
                $ageErr = $this->validateAge((int)$ageVal);
                if ($ageErr !== null) {
                    $errors['age'] = $ageErr;
                }
            } else {
                $errors['age'] = 'Age must be a number.';
            }
        }

        return $errors;
    }
}
