<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fields = [
    'full_name', 'dob', 'gender', 'email', 'mobile', 'address',
    'state', 'district', 'pin_code', 'qualification',
    'college_name', 'course', 'semester', 'registration_date'
];

$data = [];
foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
}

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

if (empty($data['semester'])) {
    $errors[] = 'Please select a Semester.';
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

// Optional MySQL persistence (XAMPP default: localhost, root, empty password)
$dbSaved = false;
$dbHost = '127.0.0.1';
$dbName = 'jaggu_websuite';
$dbUser = 'root';
$dbPass = '';

try {
    $dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $stmt = $pdo->prepare(
        'INSERT INTO registrations (
            full_name, dob, gender, email, mobile, address, state, district,
            pin_code, qualification, college_name, course, semester, registration_date
        ) VALUES (
            :full_name, :dob, :gender, :email, :mobile, :address, :state, :district,
            :pin_code, :qualification, :college_name, :course, :semester, :registration_date
        )'
    );

    $stmt->execute([
        ':full_name' => $data['full_name'],
        ':dob' => $data['dob'],
        ':gender' => $data['gender'],
        ':email' => $data['email'],
        ':mobile' => $data['mobile'],
        ':address' => $data['address'],
        ':state' => $data['state'],
        ':district' => $data['district'],
        ':pin_code' => $data['pin_code'],
        ':qualification' => $data['qualification'],
        ':college_name' => $data['college_name'],
        ':course' => $data['course'],
        ':semester' => $data['semester'],
        ':registration_date' => $data['registration_date'],
    ]);

    $dbSaved = true;
} catch (PDOException $e) {
    // Gracefully continue if database is not yet configured
    $dbSaved = false;
}

$_SESSION['reg_success'] = [
    'data' => $data,
    'db_saved' => $dbSaved,
    'submitted_at' => date('Y-m-d H:i:s'),
    'ref_id' => 'JW-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 8)),
];

header('Location: success.php');
exit;
