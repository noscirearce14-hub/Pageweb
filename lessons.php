<?php
// Ensure session is started at the beginning of the file to check login status
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HTML Lessons | PageCraft</title>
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
      padding: 1.2rem;
      text-align: center;
    }

    .lesson-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 2rem;
      margin-bottom: 1.5rem;
      transition: transform 0.3s;
    }

    .lesson-card:hover {
      transform: translateY(-5px);
    }

    /* Navigation Buttons */
    .lesson-nav {
      margin-bottom: 2rem;
    }

    .lesson-nav .btn {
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
      background-color: #6c757d;
      color: #fff;
    }

    .btn-back:hover {
      background-color: #5a6268;
    }

    .btn-lesson {
      background-color: #1565c0;
      color: #fff;
    }

    .btn-lesson:hover {
      background-color: #0d47a1;
    }

    .btn-quiz {
      background-color: #000;
      color: #fff;
    }

    .btn-quiz:hover {
      background-color: #5a6268;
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
    <h1>Lessons</h1>
  </header>

  <div class="container py-5">

    <div class="lesson-nav">

      <?php
      // Assuming 'logged_in' is set to true upon successful login
      if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        echo '<a href="dashboard.php" class="btn btn-home">Dashboard</a>';
      }
      ?>
      <a href="index.php" class="btn btn-quiz">Home</a>
      <a href="quizzes.php" class="btn btn-quiz">Quizzes</a>

    </div>


    <div class="lesson-card">
      <h3>Lesson 1: Introduction to HTML</h3>
      <p>Learn what HTML is, how it works, and why it’s the foundation of every webpage.</p>
      <a href="lesson1.php" class="btn btn-lesson">Start Lesson</a>
      <a href="download.php?file=lesson1.php" class="btn btn-download">Download Lesson</a>
    </div>

    <div class="lesson-card">
      <h3>Lesson 2: Basic Structure of a Webpage</h3>
      <p>Understand how HTML elements work together to form a complete webpage layout.</p>
      <a href="lesson2.php" class="btn btn-lesson">Start Lesson</a>
      <a href="download.php?file=lesson2.php" class="btn btn-download">Download Lesson</a>
    </div>

    <div class="lesson-card">
      <h3>Lesson 3: Common HTML Tags</h3>
      <p>Discover how to use tags like headings, paragraphs, links, and images effectively.</p>
      <a href="lesson3.php" class="btn btn-lesson">Start Lesson</a>
      <a href="download.php?file=lesson3.php" class="btn btn-download">Download Lesson</a>
    </div>

    <div class="lesson-card">
      <h3>Lesson 4: Lists, Tables & Forms</h3>
      <p>Learn how to create ordered/unordered lists, tables, and forms in HTML.</p>
      <a href="lesson4.php" class="btn btn-lesson">Start Lesson</a>
      <a href="download.php?file=lesson4.php" class="btn btn-download">Download Lesson</a>
    </div>

    <div class="lesson-card">
      <h3>Lesson 5: Links and Images</h3>
      <p>Understand how to insert links, images, and multimedia content to make web pages interactive.</p>
      <a href="lesson5.php" class="btn btn-lesson">Start Lesson</a>
      <a href="download.php?file=lesson5.php" class="btn btn-download">Download Lesson</a>
    </div>

    <div class="lesson-card">
      <h3>Lesson 6: Block vs. Inline Elements: Links and Images</h3>
      <p>This lesson covers the crucial concept of how HTML elements behave on the page, which directly impacts layout.</p>
      <a href="lesson6.php" class="btn btn-lesson">Start Lesson</a>
      <a href="download.php?file=lesson6.php" class="btn btn-download">Download Lesson</a>
    </div>

    <div class="lesson-card">
      <h3>Lesson 7: Semantic HTML</h3>
      <p>This lesson introduces the modern, meaningful HTML5 structural tags, which are essential for accessibility and search engine optimization (SEO).</p>
      <a href="lesson7.php" class="btn btn-lesson">Start Lesson</a>
      <a href="download.php?file=lesson7.php" class="btn btn-download">Download Lesson</a>
    </div>

  </div>

</body>

</html>