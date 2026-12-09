<?php
// Assignment 2: Online Application / Registration Form
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Application &amp; Registration Form</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="page-wrap">
    <div class="split-shell">
      <aside class="side-panel">
        <div>
          <a href="../index.html" class="back-link">&larr; Assignment Portal</a>
          <span class="panel-eyebrow">Assignment 2 &middot; PHP</span>
          <h1>Online Registration</h1>
          <p class="panel-desc">
            Fill in your personal, academic, and address details. Upon clicking Submit, PHP renders your formatted confirmation slip.
          </p>

          <ul class="step-list" aria-label="Form Sections">
            <li class="step-item" id="step1">
              <span class="step-num">1</span>
              <span>Personal Information</span>
            </li>
            <li class="step-item" id="step2">
              <span class="step-num">2</span>
              <span>Academic &amp; Skills</span>
            </li>
            <li class="step-item" id="step3">
              <span class="step-num">3</span>
              <span>Address &amp; Declaration</span>
            </li>
          </ul>
        </div>

        <div class="progress-card" aria-label="Form Completion Progress">
          <div class="progress-label">
            <span>Completion</span>
            <span id="progressPercent">0%</span>
          </div>
          <div class="progress-track">
            <div class="progress-fill" id="progressFill"></div>
          </div>
        </div>
      </aside>

      <main class="main-panel">
        <form id="registrationForm" action="register.php" method="POST" novalidate>
          <h2 class="form-section-title">1. Personal Information</h2>
          <div class="form-grid">
            <div class="form-group">
              <label for="fullName">Full Name <span class="req">*</span></label>
              <input type="text" id="fullName" name="fullName" placeholder="e.g., Chaithra S" required>
              <span class="error-msg" id="fullNameError"></span>
            </div>

            <div class="form-group">
              <label for="email">Email Address <span class="req">*</span></label>
              <input type="email" id="email" name="email" placeholder="e.g., name@example.com" required>
              <span class="error-msg" id="emailError"></span>
            </div>

            <div class="form-group">
              <label for="phone">Mobile Number (10 digits) <span class="req">*</span></label>
              <input type="tel" id="phone" name="phone" placeholder="e.g., 9876543210" maxlength="10" required>
              <span class="error-msg" id="phoneError"></span>
            </div>

            <div class="form-group">
              <label for="dob">Date of Birth <span class="req">*</span></label>
              <input type="date" id="dob" name="dob" required>
              <span class="error-msg" id="dobError"></span>
            </div>

            <div class="form-group full-width">
              <label>Gender <span class="req">*</span></label>
              <div class="inline-options">
                <label class="option-label">
                  <input type="radio" name="gender" value="Female"> Female
                </label>
                <label class="option-label">
                  <input type="radio" name="gender" value="Male"> Male
                </label>
                <label class="option-label">
                  <input type="radio" name="gender" value="Other"> Other
                </label>
              </div>
              <span class="error-msg" id="genderError"></span>
            </div>
          </div>

          <h2 class="form-section-title">2. Academic &amp; Program Details</h2>
          <div class="form-grid">
            <div class="form-group">
              <label for="course">Program / Track Applied For <span class="req">*</span></label>
              <select id="course" name="course" required>
                <option value="">-- Select Program --</option>
                <option value="Full-Stack Web Development">Full-Stack Web Development</option>
                <option value="Cloud Computing & DevOps">Cloud Computing &amp; DevOps</option>
                <option value="Data Science & Machine Learning">Data Science &amp; Machine Learning</option>
                <option value="Cybersecurity Fundamentals">Cybersecurity Fundamentals</option>
              </select>
              <span class="error-msg" id="courseError"></span>
            </div>

            <div class="form-group">
              <label for="qualification">Highest Qualification <span class="req">*</span></label>
              <select id="qualification" name="qualification" required>
                <option value="">-- Select Qualification --</option>
                <option value="B.E. / B.Tech (Pursuing)">B.E. / B.Tech (Pursuing)</option>
                <option value="B.E. / B.Tech (Completed)">B.E. / B.Tech (Completed)</option>
                <option value="BCA / B.Sc (CS)">BCA / B.Sc (CS)</option>
                <option value="MCA / M.Tech">MCA / M.Tech</option>
                <option value="Diploma in CS">Diploma in CS</option>
              </select>
              <span class="error-msg" id="qualificationError"></span>
            </div>

            <div class="form-group">
              <label for="score">CGPA / Percentage <span class="req">*</span></label>
              <input type="number" id="score" name="score" step="0.01" min="0" max="100" placeholder="e.g., 8.95 or 85.5" required>
              <span class="error-msg" id="scoreError"></span>
            </div>

            <div class="form-group">
              <label for="mode">Preferred Learning Mode</label>
              <select id="mode" name="mode">
                <option value="Hybrid">Hybrid</option>
                <option value="Online Live">Online Live</option>
                <option value="On-Campus">On-Campus</option>
              </select>
              <span class="error-msg"></span>
            </div>

            <div class="form-group full-width">
              <label>Technical Skills <span class="req">*</span></label>
              <div class="inline-options">
                <label class="option-label">
                  <input type="checkbox" name="skills[]" value="HTML5 / CSS3"> HTML5 / CSS3
                </label>
                <label class="option-label">
                  <input type="checkbox" name="skills[]" value="JavaScript / jQuery"> JavaScript / jQuery
                </label>
                <label class="option-label">
                  <input type="checkbox" name="skills[]" value="PHP"> PHP
                </label>
                <label class="option-label">
                  <input type="checkbox" name="skills[]" value="SQL / Databases"> SQL / Databases
                </label>
                <label class="option-label">
                  <input type="checkbox" name="skills[]" value="Python / Java"> Python / Java
                </label>
              </div>
              <span class="error-msg" id="skillsError"></span>
            </div>
          </div>

          <h2 class="form-section-title">3. Address &amp; Statement</h2>
          <div class="form-grid">
            <div class="form-group full-width">
              <label for="address">Residential Address <span class="req">*</span></label>
              <textarea id="address" name="address" rows="2" placeholder="Enter your full residential address with PIN code" required></textarea>
              <span class="error-msg" id="addressError"></span>
            </div>

            <div class="form-group full-width">
              <label for="statement">Statement of Purpose / Notes (Optional)</label>
              <textarea id="statement" name="statement" rows="3" maxlength="500" placeholder="Briefly describe your motivation or goals..."></textarea>
              <div class="hint-row">
                <span>Displayed on your formatted application slip</span>
                <span id="charCount">0 / 500 characters</span>
              </div>
            </div>
          </div>

          <div class="declaration-box">
            <label class="declaration-check">
              <input type="checkbox" id="declaration" name="declaration" value="Agreed">
              <span>I confirm that the details entered above are accurate and complete. <span class="req">*</span></span>
            </label>
            <div class="error-msg" id="declarationError" style="margin-top: 0.35rem;"></div>
          </div>

          <div class="form-actions">
            <button type="button" class="btn btn-secondary" id="fillSampleBtn">Fill Sample Data</button>
            <div class="btn-group">
              <button type="reset" class="btn btn-secondary" id="resetBtn">Reset</button>
              <button type="submit" class="btn btn-primary" id="submitBtn">Submit Application</button>
            </div>
          </div>
        </form>
      </main>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/form.js"></script>
</body>
</html>
