
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Determine if the user is logged in (using user_id is correct)
$is_logged_in = isset($_SESSION['user_id']);

// Check for the variable passed from dashboard.php (NEW SIMPLER CHECK)
$is_dashboard_page = isset($is_dashboard) && $is_dashboard === true;
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PageCraft</title>
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<header>
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0d1b2a;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">PageCraft</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto d-flex align-items-center">
            <?php 
            // 🎯 MAIN LOGIC: Display navigation links ONLY IF we are NOT on the Dashboard page
            if (!$is_dashboard_page): 
            ?>
                <li class="nav-item"><a class="nav-link" href="lessons.php">Lessons</a></li>
                <li class="nav-item"><span class="nav-separator">|</span></li>
                <li class="nav-item"><a class="nav-link" href="quizzes.php">Quizzes</a></li>
                <li class="nav-item"><span class="nav-separator">|</span></li>
            
                <?php if ($is_logged_in): ?>
                    
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><span class="nav-separator">|</span></li>
                    <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Logout</a></li>

                <?php else: ?>
                    
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><span class="nav-separator">|</span></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>

                <?php endif; ?>
            
            <?php 
            // END MAIN LOGIC: This closes the 'if (!$is_dashboard_page)' block
            endif; 
            ?>

             <?php if ($is_logged_in): ?>

          <?php if (isset($_SESSION['profile_image'])): ?>
            <img src="<?php echo htmlspecialchars($_SESSION['profile_image']); ?>"
               alt="Profile"
               class="rounded-circle ms-3 border border-light"
               style="width:40px; height:40px; object-fit:cover;">          
            <?php else: ?>
            <img src="assets/default-avatar.png"
              alt="Default"
              class="rounded-circle ms-3 border border-light"
              style="width:40px; height:40px; object-fit:cover;">
              
            <?php endif; ?>

        <?php endif; // End of logged-in check ?>

       </ul>
      </div>
      
    </div>
  </nav>
</header>