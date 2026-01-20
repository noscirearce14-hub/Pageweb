<?php include('includes/header.php'); ?>

<section class="lesson-section">
  <div class="container card-container">
    <h1>Lesson 1: Introduction to HTML</h1>

    <p>
      HTML (HyperText Markup Language) is the standard markup language for creating web pages. 
      It structures content such as headings, paragraphs, links, images, lists, tables, and more. 
      HTML works together with CSS and JavaScript to build fully functional websites.
    </p>

    <h3>History of HTML</h3>
    <p>
      HTML was first developed by Tim Berners-Lee in 1991 to create and link documents on the World Wide Web. 
      Over time, HTML has evolved to include modern features with HTML5.
    </p>

    <h3>Purpose of HTML</h3>
    <ul>
      <li>Structure content on web pages</li>
      <li>Provide semantic meaning for elements</li>
      <li>Enable CSS and JavaScript functionality</li>
    </ul>

    <h3>Key Concepts</h3>
    <ul>
      <li><strong>Elements:</strong> Building blocks like <code>&lt;h1&gt;</code>, <code>&lt;p&gt;</code></li>
      <li><strong>Tags:</strong> Start and end markers for elements</li>
      <li><strong>Attributes:</strong> Extra info like <code>&lt;a href="url"&gt;Link&lt;/a&gt;</code></li>
      <li><strong>Document Structure:</strong> <code>&lt;!DOCTYPE html&gt;</code>, <code>&lt;html&gt;</code>, <code>&lt;head&gt;</code>, <code>&lt;body&gt;</code></li>
    </ul>

    <h3>Example: Simple Webpage</h3>
    <pre>
      &lt;!DOCTYPE html&gt;
      &lt;html&gt;
      &lt;head&gt;
      &lt;title&gt;My First Page&lt;/title&gt;
      &lt;/head&gt;
      &lt;body&gt;
      &lt;h1&gt;Hello World&lt;/h1&gt;
      &lt;p&gt;This is my first HTML page.&lt;/p&gt;
      &lt;/body&gt;
      &lt;/html&gt;
    </pre>

    <hr>
    <h3>Output (What the Browser Shows)</h3>
    <div class="p-3 border border-dark rounded bg-light">
      
      <h1>Hello World</h1>
      <p>This is my first HTML page.</p>
      
    </div>
    <hr>
    <h3>Tips for Beginners</h3>
    <ul>
      <li>Always close your tags.</li>
      <li>Indent your code for readability.</li>
      <li>Test your pages in a browser frequently.</li>
      <li>Use references like <a href="https://www.w3schools.com/html/" target="_blank">W3Schools</a>.</li>
    </ul>

    <div class="text-center mt-4">
      <a href="index.php" class="btn btn-homepage">Homepage</a>
      <a href="lesson2.php" class="btn btn-next">Next Lesson</a>
      <a href="quiz1.php" class="btn btn-quiz">Go to Quiz</a>
      <a href="download.php?file=lesson1.php" class="btn btn-download">Download Lesson</a>
    </div>

  </div>
</section>

<?php include('includes/footer.php'); ?>