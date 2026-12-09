<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

date_default_timezone_set('Asia/Kolkata');

function clean_input(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$fullName      = clean_input($_POST['fullName'] ?? '');
$email         = clean_input($_POST['email'] ?? '');
$phone         = clean_input($_POST['phone'] ?? '');
$dob           = clean_input($_POST['dob'] ?? '');
$gender        = clean_input($_POST['gender'] ?? '');
$course        = clean_input($_POST['course'] ?? '');
$qualification = clean_input($_POST['qualification'] ?? '');
$score         = clean_input($_POST['score'] ?? '');
$mode          = clean_input($_POST['mode'] ?? 'Hybrid');
$address       = clean_input($_POST['address'] ?? '');
$statement     = clean_input($_POST['statement'] ?? '');
$declaration   = clean_input($_POST['declaration'] ?? '');

$rawSkills = $_POST['skills'] ?? [];
$skills = [];
if (is_array($rawSkills)) {
    foreach ($rawSkills as $skill) {
        $cleaned = clean_input((string)$skill);
        if ($cleaned !== '') {
            $skills[] = $cleaned;
        }
    }
}

$errors = [];
if (mb_strlen($fullName) < 3) {
    $errors[] = 'Full Name must be at least 3 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid Email Address is required.';
}
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    $errors[] = 'A valid 10-digit Mobile Number is required.';
}
if ($dob === '') {
    $errors[] = 'Date of Birth is required.';
}
if ($gender === '') {
    $errors[] = 'Gender selection is required.';
}
if ($course === '') {
    $errors[] = 'Program / Track selection is required.';
}
if ($qualification === '') {
    $errors[] = 'Highest Qualification is required.';
}
if ($score === '' || !is_numeric($score) || (float)$score < 0 || (float)$score > 100) {
    $errors[] = 'CGPA / Percentage must be between 0 and 100.';
}
if (empty($skills)) {
    $errors[] = 'Please select at least one technical skill.';
}
if (mb_strlen($address) < 8) {
    $errors[] = 'Complete Residential Address is required.';
}
if ($declaration !== 'Agreed') {
    $errors[] = 'You must accept the declaration before submitting.';
}

$applicationId = 'APP-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
$submittedAt   = date('d M Y, h:i A T');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= empty($errors) ? 'Application Confirmed — ' . $applicationId : 'Submission Error' ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="page-wrap">
    <div class="split-shell">
      <aside class="side-panel">
        <div>
          <a href="index.php" class="back-link">&larr; Back to Form</a>
          <span class="panel-eyebrow">PHP Output</span>
          <h1><?= empty($errors) ? 'Confirmation Slip' : 'Review Errors' ?></h1>
          <p class="panel-desc">
            <?= empty($errors)
              ? 'Your application data has been validated by PHP and formatted for your records.'
              : 'Some submitted fields require correction before your slip can be generated.' ?>
          </p>
        </div>

        <?php if (empty($errors)): ?>
          <div class="ref-card">
            <div>
              <span>Reference ID</span>
              <strong><?= $applicationId ?></strong>
            </div>
            <div>
              <span>Submitted On</span>
              <strong><?= $submittedAt ?></strong>
            </div>
            <div>
              <span>Application Status</span>
              <strong>Confirmed</strong>
            </div>
          </div>
        <?php endif; ?>
      </aside>

      <main class="main-panel">
        <?php if (!empty($errors)): ?>
          <div class="status-banner status-error" role="alert">
            <span class="status-icon">!</span>
            <div>
              <strong>Application could not be processed:</strong>
              <ul style="margin-top: 0.45rem; padding-left: 1.2rem;">
                <?php foreach ($errors as $err): ?>
                  <li><?= $err ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>

          <div class="form-actions">
            <a href="index.php" class="btn btn-primary">Return to Form</a>
          </div>
        <?php else: ?>
          <div class="status-banner status-success" role="status">
            <span class="status-icon">&#10003;</span>
            <div>
              <strong>Application Submitted Successfully!</strong>
              <p style="font-size: 0.91rem; margin-top: 0.15rem;">
                Thank you, <strong><?= $fullName ?></strong>. Your registration for <strong><?= $course ?></strong> is formatted below.
              </p>
            </div>
          </div>

          <div class="summary-grid" aria-label="Submitted Application Summary">
            <div class="summary-item">
              <span class="s-label">Full Name</span>
              <div class="s-value"><?= $fullName ?></div>
            </div>

            <div class="summary-item">
              <span class="s-label">Email Address</span>
              <div class="s-value"><?= $email ?></div>
            </div>

            <div class="summary-item">
              <span class="s-label">Mobile Number</span>
              <div class="s-value"><?= $phone ?></div>
            </div>

            <div class="summary-item">
              <span class="s-label">Date of Birth</span>
              <div class="s-value"><?= $dob ?></div>
            </div>

            <div class="summary-item">
              <span class="s-label">Gender</span>
              <div class="s-value"><?= $gender ?></div>
            </div>

            <div class="summary-item">
              <span class="s-label">Program Applied For</span>
              <div class="s-value"><strong><?= $course ?></strong> (<?= $mode ?>)</div>
            </div>

            <div class="summary-item">
              <span class="s-label">Highest Qualification</span>
              <div class="s-value"><?= $qualification ?></div>
            </div>

            <div class="summary-item">
              <span class="s-label">CGPA / Percentage</span>
              <div class="s-value"><?= $score ?></div>
            </div>

            <div class="summary-item full-span">
              <span class="s-label">Technical Skills</span>
              <div class="tag-list">
                <?php foreach ($skills as $skill): ?>
                  <span class="skill-tag"><?= $skill ?></span>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="summary-item full-span">
              <span class="s-label">Residential Address</span>
              <div class="s-value"><?= nl2br($address) ?></div>
            </div>

            <div class="summary-item full-span">
              <span class="s-label">Statement of Purpose</span>
              <div class="s-value">
                <?= $statement !== '' ? nl2br($statement) : '<span style="color:#6e5a4c;">Not provided</span>' ?>
              </div>
            </div>
          </div>

          <div class="form-actions">
            <a href="../index.html" class="btn btn-secondary">Assignment Portal</a>
            <div class="btn-group">
              <a href="index.php" class="btn btn-secondary">New Application</a>
              <button type="button" class="btn btn-primary" id="printSlipBtn">Print Confirmation</button>
            </div>
          </div>
        <?php endif; ?>
      </main>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/form.js"></script>
</body>
</html>
