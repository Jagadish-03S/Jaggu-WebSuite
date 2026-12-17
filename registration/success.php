<?php
session_start();

if (empty($_SESSION['reg_success'])) {
    header('Location: index.php');
    exit;
}

$result = $_SESSION['reg_success'];
$data = $result['data'];
$regNumber = $result['reg_number'];
$submittedAt = $result['submitted_at'];

function esc(string $val): string {
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Confirmed | Jaggu WebSuite</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <header class="navbar">
    <div class="container nav-container">
      <a href="../index.html" class="nav-brand">
        <span class="brand-mark">JW</span>
        <span>Jaggu WebSuite</span>
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
        <span></span><span></span><span></span>
      </button>
      <nav class="nav-links" id="navLinks">
        <a href="../index.html">Home</a>
        <a href="../about.html">About</a>
        <a href="../education.html">Education</a>
        <a href="../skills.html">Skills</a>
        <a href="../projects.html">Projects</a>
        <a href="../achievements.html">Achievements</a>
        <a href="../resume.html">Resume</a>
        <a href="../contact.html">Contact</a>
        <a href="index.php" class="nav-cta active">Register Online</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-header">
      <div class="container">
        <span class="page-eyebrow">Confirmation Slip</span>
        <h1>Registration Successful</h1>
        <p>Your application has been validated and saved to Supabase PostgreSQL. Registration Number: <strong><?php echo esc($regNumber); ?></strong></p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="alert alert-success no-print">
          <strong>Success!</strong> Your registration details have been submitted, verified, and stored securely in Supabase PostgreSQL.
        </div>

        <div class="form-card">
          <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
            <div>
              <h2>Submitted Registration Details</h2>
              <p style="color: var(--text-muted); font-size: 0.9rem;">Submitted on <?php echo esc($submittedAt); ?> &bull; Reg No: <?php echo esc($regNumber); ?></p>
            </div>
            <button type="button" onclick="window.print()" class="btn btn-primary btn-sm no-print">Print Confirmation</button>
          </div>

          <table class="summary-table">
            <tbody>
              <tr><th>Registration Number</th><td><strong><?php echo esc($regNumber); ?></strong></td></tr>
              <tr><th>Full Name</th><td><?php echo esc($data['full_name']); ?></td></tr>
              <tr><th>Date of Birth</th><td><?php echo esc($data['dob']); ?></td></tr>
              <tr><th>Gender</th><td><?php echo esc($data['gender']); ?></td></tr>
              <tr><th>Email Address</th><td><?php echo esc($data['email']); ?></td></tr>
              <tr><th>Mobile Number</th><td><?php echo esc($data['mobile']); ?></td></tr>
              <tr><th>Residential Address</th><td><?php echo nl2br(esc($data['address'])); ?></td></tr>
              <tr><th>State</th><td><?php echo esc($data['state']); ?></td></tr>
              <tr><th>District</th><td><?php echo esc($data['district']); ?></td></tr>
              <tr><th>PIN Code</th><td><?php echo esc($data['pin_code']); ?></td></tr>
              <tr><th>Qualification</th><td><?php echo esc($data['qualification']); ?></td></tr>
              <tr><th>College Name</th><td><?php echo esc($data['college_name']); ?></td></tr>
              <tr><th>Course</th><td><?php echo esc($data['course']); ?></td></tr>
              <tr><th>Branch</th><td><?php echo esc($data['branch']); ?></td></tr>
              <tr><th>Semester</th><td><?php echo esc($data['semester']); ?></td></tr>
              <tr><th>Admission Year</th><td><?php echo esc($data['admission_year']); ?></td></tr>
              <tr><th>Registration Date</th><td><?php echo esc($data['registration_date']); ?></td></tr>
            </tbody>
          </table>

          <div class="form-actions no-print">
            <a href="index.php" class="btn btn-primary">New Registration</a>
            <a href="../index.html" class="btn btn-secondary">Back to Home</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <p>&copy; 2026 Jaggu WebSuite &bull; Online Registration Module.</p>
      <div class="footer-links">
        <a href="../index.html">Home</a>
        <a href="../resume.html">Resume</a>
        <a href="index.php">Register</a>
      </div>
    </div>
  </footer>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="../assets/js/main.js"></script>
</body>
</html>
