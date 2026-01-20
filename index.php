<?php
// 1. Keep the session_start() (critical for login status)
session_start();

// 2. Include the header
include('includes/header.php');
?>

<section class="hero-section text-center py-5 bg-image d-flex align-items-center"
  style="background-image: url('assets/hero-bg-code.jpg');
         background-size: cover;
         background-position: center;
         min-height: 70vh;
         position: relative;
         overflow: hidden;">

  <div class="hero-container container my-5">
    <div class="hero-background-animation"></div>

    <div class="bg-dark bg-opacity-75 rounded-4 shadow-lg p-5 mx-auto lift-and-shadow-on-hover"
      style="max-width: 900px; position: relative; z-index: 5;">
      <h1 class="fw-bolder text-white display-4 mb-3">
        Master the Web: Welcome to PageCraft 🚀
      </h1>
      <p class="lead mt-3 text-light fs-5">
        Unlock the power of Basic HTML with interactive lessons, hands-on examples, and fun quizzes designed to turn you into a web creator!
      </p>

      <?php if (isset($_SESSION['username'])): ?>
        <a href="dashboard.php" class="btn btn-success btn-lg mt-4 fw-semibold shadow-sm">
          Continue Learning
        </a>
      <?php else: ?>
        <a href="register.php" class="btn btn-warning btn-lg mt-4 fw-semibold shadow-sm">
          Join PageCraft Today!
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>


---

<section class="py-5" style="background-color: #e9f7ef;">
  <div class="container">
    <h2 class="text-center fw-bold mb-5" style="color: #0d1b2a;">Why PageCraft is Your Best Choice</h2>
    <div class="row text-center">

      <div class="col-md-4 mb-4">
        <div class="card p-4 h-100 shadow-sm border-0 lift-and-shadow-on-hover">
          <i class="bi bi-book-half display-4 mb-3 text-primary">📚</i>
          <h3 class="h5 fw-bold">Step-by-Step Lessons</h3>
          <p class="text-muted">Our structured curriculum breaks down complex HTML concepts into easy, digestible steps for beginners.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card p-4 h-100 shadow-sm border-0 lift-and-shadow-on-hover">
          <i class="bi bi-patch-check-fill display-4 mb-3 text-success">✅</i>
          <h3 class="h5 fw-bold">Test Your Knowledge</h3>
          <p class="text-muted">Reinforce your learning with engaging quizzes at the end of every module to ensure mastery.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card p-4 h-100 shadow-sm border-0 lift-and-shadow-on-hover">
          <i class="bi bi-code-slash display-4 mb-3 text-danger">💻</i>
          <h3 class="h5 fw-bold">Code from Day One</h3>
          <p class="text-muted">Apply what you learn immediately by working on simple, practical examples and projects.</p>
        </div>
      </div>

    </div>
  </div>
</section>

---

<section class="py-5" style="background-color: #e9f7ef;">
  <div class="container text-center">
    <div class="bg-white rounded-4 shadow p-5 mx-auto" style="max-width: 900px;">
      <h2 class="fw-bold mb-3">Why HTML is Essential</h2>
      <p class="lead">
        **HTML (HyperText Markup Language)** is the universal foundation of every website you see. Learning it is the crucial first step to understanding how the web works and building your own digital presence.
      </p>
      <a href="lessons.php" class="btn btn-outline-dark btn-lg mt-3 fw-semibold">Explore All Lessons</a>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>