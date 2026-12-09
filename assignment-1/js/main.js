$(function () {
  // 1. Dynamic Footer Year
  $("#currentYear").text(new Date().getFullYear());

  // 2. Theme Persistence (Warm Cream / Espresso Mode)
  const savedTheme = localStorage.getItem("portfolio_theme") || "light";
  $("html").attr("data-theme", savedTheme);
  updateThemeButton(savedTheme);

  $("#themeToggle").on("click", function () {
    const current = $("html").attr("data-theme");
    const next = current === "dark" ? "light" : "dark";
    $("html").attr("data-theme", next);
    localStorage.setItem("portfolio_theme", next);
    updateThemeButton(next);
  });

  function updateThemeButton(theme) {
    $("#themeToggle").text(theme === "dark" ? "Cream Mode" : "Espresso Mode");
  }

  // 3. Mobile Menu Toggle
  $("#menuToggle").on("click", function () {
    $("#sidebarNav").toggleClass("open");
  });

  // 4. Animate Skill Progress Bars on Resume Page
  $(".skill-fill").each(function () {
    const level = $(this).data("level");
    $(this).css("width", level + "%");
  });

  // 5. Skill Category Filtering (jQuery)
  $(".pill-btn").on("click", function () {
    const category = $(this).data("filter");
    $(".pill-btn").removeClass("active");
    $(this).addClass("active");

    if (category === "all") {
      $(".skill-item").fadeIn(200);
    } else {
      $(".skill-item").hide();
      $('.skill-item[data-category="' + category + '"]').fadeIn(200);
    }
  });

  // 6. Collapsible Project Cards (jQuery slideToggle)
  $(".project-head").on("click", function () {
    const $card = $(this).closest(".project-card");
    const $details = $card.find(".project-details");
    const $label = $(this).find(".project-toggle");

    $details.slideToggle(220, function () {
      $label.text($details.is(":visible") ? "Hide Details" : "Show Details");
    });
  });

  // 7. Print / Export PDF Button
  $("#printDocBtn").on("click", function () {
    window.print();
  });

  // 8. Copy Email Helper with Toast Feedback
  $("#copyEmailBtn").on("click", function () {
    const email = $(this).data("email");
    if (navigator.clipboard && email) {
      navigator.clipboard.writeText(email).then(function () {
        showToast("Copied email: " + email);
      });
    } else {
      showToast("Email: " + email);
    }
  });

  // 9. Highlight Core Rows on Bio-data Page
  $("#highlightBtn").on("click", function () {
    const $targets = $("[data-key='important']");
    $targets.toggleClass("highlight-row");
    const active = $targets.filter(".highlight-row").length > 0;
    $(this).text(active ? "Clear Highlights" : "Highlight Key Info");
  });

  function showToast(message) {
    const $toast = $("#toast");
    $toast.text(message).fadeIn(200);
    setTimeout(function () {
      $toast.fadeOut(300);
    }, 2400);
  }
});
