<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$errors = $_SESSION['reg_errors'] ?? [];
$old = $_SESSION['reg_old'] ?? [];
unset($_SESSION['reg_errors'], $_SESSION['reg_old']);

function old_val(array $old, string $key, string $default = ''): string {
    return htmlspecialchars($old[$key] ?? $default, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Registration | Jaggu WebSuite</title>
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
        <span class="page-eyebrow">Assignment 02 &bull; PHP &amp; jQuery</span>
        <h1>Online Registration Application</h1>
        <p>Complete the student registration form below. All fields are validated on both client (JavaScript/jQuery) and server (PHP).</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="form-card">
          <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
              <strong>Please correct the following errors:</strong>
              <ul style="list-style: disc; padding-left: 1.25rem; margin-top: 0.5rem;">
                <?php foreach ($errors as $err): ?>
                  <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <div id="clientErrorBanner" class="alert alert-error" style="display: none;"></div>

          <form id="registrationForm" action="process.php" method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
            <div class="form-grid">
              <div class="form-group">
                <label for="full_name">Full Name <span class="required-star">*</span></label>
                <input type="text" id="full_name" name="full_name" class="form-control" placeholder="e.g. Jagadish S" value="<?php echo old_val($old, 'full_name'); ?>" required>
                <span class="error-text" id="err_full_name"></span>
              </div>

              <div class="form-group">
                <label for="dob">Date of Birth <span class="required-star">*</span></label>
                <input type="date" id="dob" name="dob" class="form-control" value="<?php echo old_val($old, 'dob'); ?>" required>
                <span class="error-text" id="err_dob"></span>
              </div>

              <div class="form-group">
                <label>Gender <span class="required-star">*</span></label>
                <div class="radio-group">
                  <?php $g = $old['gender'] ?? ''; ?>
                  <label class="radio-label"><input type="radio" name="gender" value="Male" <?php echo $g === 'Male' ? 'checked' : ''; ?>> Male</label>
                  <label class="radio-label"><input type="radio" name="gender" value="Female" <?php echo $g === 'Female' ? 'checked' : ''; ?>> Female</label>
                  <label class="radio-label"><input type="radio" name="gender" value="Other" <?php echo $g === 'Other' ? 'checked' : ''; ?>> Other</label>
                </div>
                <span class="error-text" id="err_gender"></span>
              </div>

              <div class="form-group">
                <label for="email">Email Address <span class="required-star">*</span></label>
                <input type="email" id="email" name="email" class="form-control" placeholder="student@example.com" value="<?php echo old_val($old, 'email'); ?>" required>
                <span class="error-text" id="err_email"></span>
              </div>

              <div class="form-group">
                <label for="mobile">Mobile Number <span class="required-star">*</span></label>
                <input type="tel" id="mobile" name="mobile" class="form-control" placeholder="10-digit mobile number" maxlength="10" value="<?php echo old_val($old, 'mobile'); ?>" required>
                <span class="error-text" id="err_mobile"></span>
              </div>

              <div class="form-group">
                <label for="pin_code">PIN Code <span class="required-star">*</span></label>
                <input type="text" id="pin_code" name="pin_code" class="form-control" placeholder="6-digit PIN code" maxlength="6" value="<?php echo old_val($old, 'pin_code'); ?>" required>
                <span class="error-text" id="err_pin_code"></span>
              </div>

              <div class="form-group full-width">
                <label for="address">Residential Address <span class="required-star">*</span></label>
                <textarea id="address" name="address" class="form-control" placeholder="House No., Street, Area" required><?php echo old_val($old, 'address'); ?></textarea>
                <span class="error-text" id="err_address"></span>
              </div>

              <div class="form-group">
                <label for="state">State <span class="required-star">*</span></label>
                <select id="state" name="state" class="form-control" required>
                  <option value="">-- Select State --</option>
                  <?php
                  $states = ['Karnataka', 'Maharashtra', 'Tamil Nadu', 'Kerala', 'Andhra Pradesh', 'Telangana', 'Other'];
                  $selState = $old['state'] ?? '';
                  foreach ($states as $st) {
                      $selected = ($selState === $st) ? 'selected' : '';
                      echo "<option value=\"$st\" $selected>$st</option>";
                  }
                  ?>
                </select>
                <span class="error-text" id="err_state"></span>
              </div>

              <div class="form-group">
                <label for="district">District <span class="required-star">*</span></label>
                <input type="text" id="district" name="district" class="form-control" placeholder="e.g. Davangere" value="<?php echo old_val($old, 'district'); ?>" required>
                <span class="error-text" id="err_district"></span>
              </div>

              <div class="form-group">
                <label for="qualification">Qualification <span class="required-star">*</span></label>
                <select id="qualification" name="qualification" class="form-control" required>
                  <option value="">-- Select Qualification --</option>
                  <?php
                  $quals = ['SSLC / 10th', 'PUC / 12th', 'Diploma', 'B.E. / B.Tech', 'BCA / B.Sc', 'MCA / M.Tech'];
                  $selQual = $old['qualification'] ?? '';
                  foreach ($quals as $q) {
                      $selected = ($selQual === $q) ? 'selected' : '';
                      echo "<option value=\"$q\" $selected>$q</option>";
                  }
                  ?>
                </select>
                <span class="error-text" id="err_qualification"></span>
              </div>

              <div class="form-group">
                <label for="college_name">College Name <span class="required-star">*</span></label>
                <input type="text" id="college_name" name="college_name" class="form-control" placeholder="e.g. Jain Institute of Technology, Davangere" value="<?php echo old_val($old, 'college_name'); ?>" required>
                <span class="error-text" id="err_college_name"></span>
              </div>

              <div class="form-group">
                <label for="course">Course <span class="required-star">*</span></label>
                <input type="text" id="course" name="course" class="form-control" placeholder="e.g. B.E." value="<?php echo old_val($old, 'course'); ?>" required>
                <span class="error-text" id="err_course"></span>
              </div>

              <div class="form-group">
                <label for="branch">Branch <span class="required-star">*</span></label>
                <input type="text" id="branch" name="branch" class="form-control" placeholder="e.g. Computer Science &amp; Engineering" value="<?php echo old_val($old, 'branch'); ?>" required>
                <span class="error-text" id="err_branch"></span>
              </div>

              <div class="form-group">
                <label for="semester">Semester <span class="required-star">*</span></label>
                <select id="semester" name="semester" class="form-control" required>
                  <option value="">-- Select Semester --</option>
                  <?php
                  $sems = ['1st Semester', '2nd Semester', '3rd Semester', '4th Semester', '5th Semester', '6th Semester', '7th Semester', '8th Semester'];
                  $selSem = $old['semester'] ?? '';
                  foreach ($sems as $sm) {
                      $selected = ($selSem === $sm) ? 'selected' : '';
                      echo "<option value=\"$sm\" $selected>$sm</option>";
                  }
                  ?>
                </select>
                <span class="error-text" id="err_semester"></span>
              </div>

              <div class="form-group">
                <label for="admission_year">Admission Year <span class="required-star">*</span></label>
                <input type="number" id="admission_year" name="admission_year" class="form-control" placeholder="e.g. 2024" min="2000" max="2035" value="<?php echo old_val($old, 'admission_year'); ?>" required>
                <span class="error-text" id="err_admission_year"></span>
              </div>

              <div class="form-group">
                <label for="registration_date">Registration Date <span class="required-star">*</span></label>
                <input type="date" id="registration_date" name="registration_date" class="form-control" value="<?php echo old_val($old, 'registration_date'); ?>" required>
                <span class="error-text" id="err_registration_date"></span>
              </div>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn btn-primary">Submit Registration</button>
              <button type="reset" class="btn btn-secondary">Reset Form</button>
              <a href="../index.html" class="btn btn-outline-cyan">Back to Home</a>
            </div>
          </form>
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
        <a href="../contact.html">Contact</a>
      </div>
    </div>
  </footer>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/registration.js"></script>
</body>
</html>
