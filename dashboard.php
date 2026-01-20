<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}


// 1. CRITICAL STEP: Set the variable that tells the header to hide navigation
$is_dashboard = true;


// Safely get username
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
include('includes/header.php');
?>

<style>
  /* Dashboard Card Consistency */
  .dash-card {
    height: 100%;
    /* Ensures all cards in the row are the same height */
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .dash-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
  }
</style>

<section class="dashboard-section py-5" style="background-color: #e9f7ef ;">
  <div class="container">

    <div class="text-center mb-5">
      <h1 class="fw-bold">Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
      <p class="lead">Choose a card below to start learning, take a quiz, or manage your profile.</p>
    </div>

    <div class="row g-4">

      <div class="col-md-3">
        <a href="lessons.php" class="card dash-card text-center text-decoration-none h-100">
          <img src="assets/lessons.png" class="card-img-top mx-auto mt-3" alt="Lessons" style="width:120px; height:120px;">
          <div class="card-body">
            <h3 class="card-title">Lessons</h3>
            <p class="card-text">Access all HTML lessons and tutorials with interactive examples.</p>
          </div>
        </a>
      </div>

      <div class="col-md-3">
        <a href="quizzes.php" class="card dash-card text-center text-decoration-none h-100">
          <img src="assets/quiz.png" class="card-img-top mx-auto mt-3" alt="Quizzes" style="width:120px; height:120px;">
          <div class="card-body">
            <h3 class="card-title">Quizzes</h3>
            <p class="card-text">Test your knowledge after each lesson with fun quizzes.</p>
          </div>
        </a>
      </div>

      <div class="col-md-3">
        <a href="profile.php" class="card dash-card text-center text-decoration-none h-100">
          <img src="assets/profile.png" class="card-img-top mx-auto mt-3" alt="Profile" style="width:120px; height:120px;">
          <div class="card-body">
            <h3 class="card-title">Profile</h3>
            <p class="card-text">View and update your account information and preferences.</p>
          </div>
        </a>
      </div>

      <div class="col-md-3">
        <a href="code_playground.php" class="card dash-card text-center text-decoration-none h-100">
          <img src="assets/code.jpg" class="card-img-top mx-auto mt-3" alt="Code" style="width:155px; height:120px;">
          <div class="card-body">
            <h3 class="card-title">Code Playground</h3>
            <p class="card-text">Instantly practice basic HTML tags and see the live result.</p>
          </div>
        </a>
      </div>

    </div>

    <div class="text-center mt-5">
      <a href="logout.php" class="btn btn-danger btn-lg">Logout</a>
    </div>

  </div>
</section>

<?php include('includes/footer.php'); ?>