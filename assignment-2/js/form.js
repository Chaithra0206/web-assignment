$(function () {
  const $form = $("#registrationForm");
  if (!$form.length) {
    $("#printSlipBtn").on("click", function () {
      window.print();
    });
    return;
  }

  const requiredSelectors = [
    "#fullName",
    "#email",
    "#phone",
    "#dob",
    "#course",
    "#qualification",
    "#score",
    "#address",
  ];

  // 1. Live Character Counter
  $("#statement").on("input", function () {
    $("#charCount").text($(this).val().length + " / 500 characters");
  });

  // 2. Real-time Validation, Progress Bar & Step Checklist
  $form.on("input change", "input, select, textarea", function () {
    const name = $(this).attr("name");
    if (name === "gender") {
      validateGender();
    } else if (name === "skills[]") {
      validateSkills();
    } else if (name === "declaration") {
      validateDeclaration();
    } else {
      validateField($(this));
    }
    updateProgress();
  });

  // 3. Fill Sample Data Helper
  $("#fillSampleBtn").on("click", function () {
    $("#fullName").val("Chaithra S");
    $("#email").val("chaithras@canaraengineering.in");
    $("#phone").val("9876543210");
    $("#dob").val("2005-06-02");
    $('input[name="gender"][value="Female"]').prop("checked", true);
    $("#course").val("Full-Stack Web Development");
    $("#qualification").val("B.E. / B.Tech (Pursuing)");
    $("#score").val("9.10");
    $("#address").val("Mangaluru, Dakshina Kannada, Karnataka - 575001");
    $('input[name="skills[]"]').prop("checked", false);
    $('input[name="skills[]"][value="HTML5 / CSS3"]').prop("checked", true);
    $('input[name="skills[]"][value="JavaScript / jQuery"]').prop("checked", true);
    $('input[name="skills[]"][value="PHP"]').prop("checked", true);
    $("#statement").val("Interested in building clean, accessible, and responsive web applications.").trigger("input");
    $("#declaration").prop("checked", true);

    requiredSelectors.forEach(function (sel) {
      validateField($(sel));
    });
    validateGender();
    validateSkills();
    validateDeclaration();
    updateProgress();
  });

  // 4. Reset Handler
  $("#resetBtn").on("click", function () {
    setTimeout(function () {
      $form.find(".is-valid, .is-invalid").removeClass("is-valid is-invalid");
      $form.find(".error-msg").text("");
      $("#charCount").text("0 / 500 characters");
      updateProgress();
    }, 10);
  });

  // 5. Submit Validation
  $form.on("submit", function (e) {
    let isValid = true;

    requiredSelectors.forEach(function (sel) {
      if (!validateField($(sel))) {
        isValid = false;
      }
    });

    if (!validateGender()) isValid = false;
    if (!validateSkills()) isValid = false;
    if (!validateDeclaration()) isValid = false;

    if (!isValid) {
      e.preventDefault();
      const $firstError = $form.find(".is-invalid").first();
      if ($firstError.length) {
        $("html, body").animate({ scrollTop: $firstError.offset().top - 90 }, 300);
        $firstError.focus();
      }
    }
  });

  function validateField($el) {
    const id = $el.attr("id");
    if (!id || requiredSelectors.indexOf("#" + id) === -1) {
      return true;
    }

    const val = $.trim($el.val());
    let error = "";

    if (!val) {
      error = "This field is required.";
    } else if (id === "fullName" && val.length < 3) {
      error = "Please enter at least 3 characters.";
    } else if (id === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
      error = "Please enter a valid email address.";
    } else if (id === "phone" && !/^[0-9]{10}$/.test(val)) {
      error = "Enter a valid 10-digit mobile number.";
    } else if (id === "dob") {
      const dobDate = new Date(val);
      const today = new Date();
      if (dobDate >= today) {
        error = "Date of birth must be in the past.";
      }
    } else if (id === "score") {
      const num = parseFloat(val);
      if (isNaN(num) || num < 0 || num > 100) {
        error = "Enter a valid CGPA (0-10) or Percentage (0-100).";
      }
    } else if (id === "address" && val.length < 8) {
      error = "Please enter a complete address.";
    }

    const $err = $("#" + id + "Error");
    if (error) {
      $el.removeClass("is-valid").addClass("is-invalid");
      $err.text(error);
      return false;
    }

    $el.removeClass("is-invalid").addClass("is-valid");
    $err.text("");
    return true;
  }

  function validateGender() {
    const checked = $('input[name="gender"]:checked').length > 0;
    $("#genderError").text(checked ? "" : "Please select a gender.");
    return checked;
  }

  function validateSkills() {
    const count = $('input[name="skills[]"]:checked').length;
    $("#skillsError").text(count > 0 ? "" : "Select at least one skill.");
    return count > 0;
  }

  function validateDeclaration() {
    const checked = $("#declaration").is(":checked");
    $("#declarationError").text(checked ? "" : "You must accept the declaration to submit.");
    return checked;
  }

  function updateProgress() {
    let completed = 0;
    const total = requiredSelectors.length + 3;

    requiredSelectors.forEach(function (sel) {
      if ($.trim($(sel).val()) !== "") {
        completed++;
      }
    });

    const hasGender = $('input[name="gender"]:checked').length > 0;
    const hasSkills = $('input[name="skills[]"]:checked').length > 0;
    const hasDecl = $("#declaration").is(":checked");

    if (hasGender) completed++;
    if (hasSkills) completed++;
    if (hasDecl) completed++;

    const percent = Math.round((completed / total) * 100);
    $("#progressPercent").text(percent + "%");
    $("#progressFill").css("width", percent + "%");

    // Update left-panel step indicators
    const step1Done =
      $.trim($("#fullName").val()) !== "" &&
      $.trim($("#email").val()) !== "" &&
      $.trim($("#phone").val()) !== "" &&
      $.trim($("#dob").val()) !== "" &&
      hasGender;
    const step2Done =
      $.trim($("#course").val()) !== "" &&
      $.trim($("#qualification").val()) !== "" &&
      $.trim($("#score").val()) !== "" &&
      hasSkills;
    const step3Done = $.trim($("#address").val()) !== "" && hasDecl;

    $("#step1").toggleClass("done", step1Done);
    $("#step2").toggleClass("done", step2Done);
    $("#step3").toggleClass("done", step3Done);
  }
});
