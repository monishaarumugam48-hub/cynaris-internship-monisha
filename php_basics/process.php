<?php
require_once __DIR__ . '/includes/init.php';

// 1. Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed. Please submit the form from form.php.');
}

// 2. Check the CSRF token
if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid form token. Go back, refresh the form and try again.');
}

// 3. Clean and validate on the server
[$clean, $errors] = validate_registration($_POST);

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $clean;
    redirect('form.php');
}

// 4. Save the valid entry in the session
$_SESSION['submissions'][] = [
    'name'    => $clean['name'],
    'email'   => $clean['email'],
    'age'     => (int) $clean['age'],
    'course'  => $clean['course'],
    'message' => $clean['message'],
    'time'    => date('d M Y, h:i A'),
];

// 5. Redirect after POST, so a refresh doesn't submit the form again
redirect('results.php?status=saved');