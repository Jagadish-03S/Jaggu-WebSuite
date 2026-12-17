<?php
session_start();
require_once __DIR__ . '/config/supabase.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// 1. CSRF Protection
$submittedToken = $_POST['csrf_token'] ?? '';
$sessionToken = $_SESSION['csrf_token'] ?? '';
if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
    $_SESSION['reg_errors'] = ['Invalid or expired security token. Please refresh the page and try again.'];
    header('Location: index.php');
    exit;
}

// 2. Basic Rate Limiting (5-second cooldown between submissions)
$now = time();
if (isset($_SESSION['last_reg_submit']) && ($now - (int)$_SESSION['last_reg_submit']) < 5) {
    $_SESSION['reg_errors'] = ['Too many requests. Please wait a few seconds before submitting again.'];
    header('Location: index.php');
    exit;
}

// 3. Collect & Sanitize Input
$fields = [
    'full_name', 'dob', 'gender', 'email', 'mobile', 'address',
    'state', 'district', 'pin_code', 'qualification',
    'college_name', 'course', 'branch', 'semester', 'admission_year', 'registration_date'
];

$data = [];
foreach ($fields as $field) {
    $data[$field] = trim((string)($_POST[$field] ?? ''));
}

// 4. Server-Side Validation
$errors = [];

if (strlen($data['full_name']) < 3 || !preg_match('/^[a-zA-Z\s.]+$/', $data['full_name'])) {
    $errors[] = 'Full Name must be at least 3 characters and contain only letters, spaces, or dots.';
}

if (empty($data['dob']) || strtotime($data['dob']) === false || strtotime($data['dob']) >= time()) {
    $errors[] = 'Please provide a valid Date of Birth in the past.';
}

if (!in_array($data['gender'], ['Male', 'Female', 'Other'], true)) {
    $errors[] = 'Please select a valid Gender.';
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid Email Address.';
}

if (!preg_match('/^[6-9]\d{9}$/', $data['mobile'])) {
    $errors[] = 'Mobile Number must be a valid 10-digit Indian mobile number.';
}

if (strlen($data['address']) < 5) {
    $errors[] = 'Residential Address must be at least 5 characters.';
}

if (empty($data['state'])) {
    $errors[] = 'Please select a State.';
}

if (strlen($data['district']) < 2) {
    $errors[] = 'Please enter a valid District.';
}

if (!preg_match('/^\d{6}$/', $data['pin_code'])) {
    $errors[] = 'PIN Code must be a valid 6-digit number.';
}

if (empty($data['qualification'])) {
    $errors[] = 'Please select a Qualification.';
}

if (strlen($data['college_name']) < 3) {
    $errors[] = 'Please enter a valid College Name.';
}

if (strlen($data['course']) < 2) {
    $errors[] = 'Please enter a valid Course.';
}

if (strlen($data['branch']) < 2) {
    $errors[] = 'Please enter a valid Branch.';
}

if (empty($data['semester'])) {
    $errors[] = 'Please select a Semester.';
}

if (!preg_match('/^\d{4}$/', $data['admission_year']) || (int)$data['admission_year'] < 2000 || (int)$data['admission_year'] > 2035) {
    $errors[] = 'Please enter a valid 4-digit Admission Year.';
}

if (empty($data['registration_date']) || strtotime($data['registration_date']) === false) {
    $errors[] = 'Please provide a valid Registration Date.';
}

if (!empty($errors)) {
    $_SESSION['reg_errors'] = $errors;
    $_SESSION['reg_old'] = $data;
    header('Location: index.php');
    exit;
}

// 5. Prepare Supabase Payload
$registrationNumber = 'JW-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));

$payload = [
    'registration_number' => $registrationNumber,
    'full_name'           => $data['full_name'],
    'date_of_birth'       => $data['dob'],
    'gender'              => $data['gender'],
    'email'               => $data['email'],
    'mobile'              => $data['mobile'],
    'address'             => $data['address'],
    'state'               => $data['state'],
    'district'            => $data['district'],
    'pin_code'            => $data['pin_code'],
    'qualification'       => $data['qualification'],
    'college_name'        => $data['college_name'],
    'course'              => $data['course'],
    'branch'              => $data['branch'],
    'semester'            => $data['semester'],
    'admission_year'      => (int)$data['admission_year'],
    'registration_date'   => $data['registration_date'],
];

$result = supabase_insert_registration($payload);

if (!$result['ok']) {
    $_SESSION['reg_errors'] = [$result['error']];
    $_SESSION['reg_old'] = $data;
    header('Location: index.php');
    exit;
}

$_SESSION['last_reg_submit'] = $now;
$_SESSION['reg_success'] = [
    'data'         => $data,
    'reg_number'   => $registrationNumber,
    'submitted_at' => date('Y-m-d H:i:s'),
];

header('Location: success.php');
exit;
