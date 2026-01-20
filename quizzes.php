<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HTML Quizzes | PageCraft</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #e9f7ef;
      font-family: "Poppins", sans-serif;
    }

    header {
      background-color: #0d1b2a;
      /* dark blue header */
      color: white;
      padding: 1.5rem;
      text-align: center;
    }

    .quiz-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 2rem;
      margin-bottom: 1.5rem;
      transition: transform 0.3s;
    }

    .quiz-card:hover {
      transform: translateY(-5px);
    }

    .quiz-nav {
      margin-bottom: 2rem;
    }

    .quiz-nav .btn {
      margin-right: 0.5rem;
      margin-bottom: 0.5rem;
      font-weight: 600;
    }

    .btn-home {
      background-color: #000;
      color: #fff;
    }

    .btn-home:hover {
      background-color: #5a6268;
    }

    .btn-back {
      background-color: #000;
      color: #fff;
    }

    .btn-back:hover {
      background-color: #5a6268;
    }

    .btn-start {
      background-color: #f57c00;
      color: #fff;
    }

    .btn-start:hover {
      background-color: #ef6c00;
    }

    .btn-download {
      background-color: #4caf50;
      color: #fff;
    }

    .btn-download:hover {
      background-color: #43a047;
    }

    footer {
      background-color: #0d1b2a;
      color: white;
      text-align: center;
      padding: 1.5rem 0;
      margin-top: 3rem;
    }
  </style>
</head>

<body>

  <header>
    <h1>Quizzes</h1>
  </header>

  <div class="container py-5">

    <!-- Navigation Buttons -->
    <div class="quiz-nav">
      <?php
      // Checks if the 'logged_in' session variable is set and true
      if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        echo '<a href="dashboard.php" class="btn btn-home">Dashboard</a>';
      }
      ?>
      <a href="index.php" class="btn btn-back">Home</a>
      <a href="lessons.php" class="btn btn-back">Lessons</a>
    </div>

    <!-- QUIZ CARDS -->
    <div class="quiz-card">
      <h3>Quiz 1: Introduction to HTML</h3>
      <p>Test your knowledge on the core concepts and structure introduced in Lesson 1. </p>
      <a href="quiz1.php" class="btn btn-start">Start Quiz</a>
      <a href="download.php?file=quiz1.php" class="btn btn-download">Download Quiz</a>
    </div>

    <div class="quiz-card">
      <h3>Quiz 2: Basic Structure of a Webpage</h3>
      <p>Test your understanding of the foundational elements and document architecture of an HTML page.</p>
      <a href="quiz2.php" class="btn btn-start">Start Quiz</a>
      <a href="download.php?file=quiz2.php" class="btn btn-download">Download Quiz</a>
    </div>

    <div class="quiz-card">
      <h3>Quiz 3: Common HTML Tags</h3>
      <p>Test your knowledge on common structural tags, links, images, and the use of required attributes from Lesson 3.</p>
      <a href="quiz3.php" class="btn btn-start">Start Quiz</a>
      <a href="download.php?file=quiz3.php" class="btn btn-download">Download Quiz</a>
    </div>

    <div class="quiz-card">
      <h3>Quiz 4: Lists, Tables & Forms</h3>
      <p>Test your knowledge on structuring data using lists, tables, and gathering user input via forms.</p>
      <a href="quiz4.php" class="btn btn-start">Start Quiz</a>
      <a href="download.php?file=quiz4.php" class="btn btn-download">Download Quiz</a>
    </div>

    <div class="quiz-card">
      <h3>Quiz 5: Links and Images</h3>
      <p>Test your understanding of file paths, link security, image attributes, and multimedia embedding from Lesson 5.</p>
      <a href="quiz5.php" class="btn btn-start">Start Quiz</a>
      <a href="download.php?file=quiz5.php" class="btn btn-download">Download Quiz</a>
    </div>

    <div class="quiz-card">
      <h3>Quiz 6: Block vs. Inline Elements: Links and Images</h3>
      <p>Test your understanding of the two fundamental categories that govern HTML layout.</p>
      <a href="quiz6.php" class="btn btn-start">Start Quiz</a>
      <a href="download.php?file=quiz6.php" class="btn btn-download">Download Quiz</a>
    </div>

    <div class="quiz-card">
      <h3>Quiz 7: Semantic HTMLs</h3>
      <p>Test your knowledge on using meaningful HTML tags to build accessible and SEO-friendly webpages.</p>
      <a href="quiz7.php" class="btn btn-start">Start Quiz</a>
      <a href="download.php?file=quiz7.php" class="btn btn-download">Download Quiz</a>
    </div>



  </div>


</body>

</html>