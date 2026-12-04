<?php
declare(strict_types=1);

const COURSES = ['Java Full Stack', 'Python', 'Web Development', 'Data Analytics'];

/**
 * OUTPUT escaping: turns < > " ' & into safe text.
 * Use it on EVERY value printed into HTML. This is what stops XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * INPUT cleaning: only accepts strings, trims spaces,
 * and (for single-line fields) collapses repeated spaces.
 */
function clean_text($value, bool $multiline = false): string
{
    if (!is_string($value)) {
        return '';
    }
    $value = trim($value);
    if (!$multiline) {
        $value = preg_replace('/\s+/u', ' ', $value) ?? '';
    }
    return $value;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Read a session value once, then delete it (a "flash" message). */
function flash_get(string $key)
{
    $value = $_SESSION[$key] ?? null;
    unset($_SESSION[$key]);
    return $value;
}

function verify_csrf($token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function grade_for(int $score): string
{
    if ($score >= 90) {
        return 'A (Excellent)';
    } elseif ($score >= 75) {
        return 'B (Good)';
    } elseif ($score >= 50) {
        return 'C (Pass)';
    }
    return 'D (Needs improvement)';
}

/**
 * Server-side validation.
 * Returns [cleanedData, errors]. Errors is an empty array when everything is valid.
 */
function validate_registration(array $input): array
{
    $clean = [
        'name'    => clean_text($input['name'] ?? ''),
        'email'   => clean_text($input['email'] ?? ''),
        'age'     => clean_text($input['age'] ?? ''),
        'course'  => clean_text($input['course'] ?? ''),
        'message' => clean_text($input['message'] ?? '', true),
    ];
    $errors = [];

    // Name
    if ($clean['name'] === '') {
        $errors['name'] = 'Name is required.';
    } elseif (strlen($clean['name']) < 2 || strlen($clean['name']) > 50) {
        $errors['name'] = 'Name must be 2 to 50 characters.';
    } elseif (!preg_match("/^[\p{L} .'-]+$/u", $clean['name'])) {
        $errors['name'] = 'Name can contain only letters, spaces, dots, apostrophes and hyphens.';
    }

    // Email
    if ($clean['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (filter_var($clean['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Age
    if ($clean['age'] === '') {
        $errors['age'] = 'Age is required.';
    } elseif (filter_var($clean['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 100]]) === false) {
        $errors['age'] = 'Age must be a whole number between 16 and 100.';
    }

    // Course (must be one of the allowed values)
    if (!in_array($clean['course'], COURSES, true)) {
        $errors['course'] = 'Please choose a course from the list.';
    }

    // Message (optional)
    if (strlen($clean['message']) > 300) {
        $errors['message'] = 'Message can be at most 300 characters.';
    }

    return [$clean, $errors];
}