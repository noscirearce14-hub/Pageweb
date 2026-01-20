<?php include('includes/header.php'); ?>

<section class="lesson-section py-5">
  <div class="container card-container bg-white rounded-3 shadow p-5">
    <h1>Lesson 2: Basic Structure of a Webpage</h1>

    <p>
      Every HTML document must follow a standard structure, a "skeleton" made up of essential elements. This structure tells the browser exactly what kind of document it is loading, what information to keep private (metadata), and what content to display.
    </p>

    <h3>The Four Essential Tags</h3>
    <p>
      These tags are the foundation of every single webpage you build.
    </p>
    <ul>
      <li><code>&lt;!DOCTYPE html&gt;</code>: Defines the document type and version (HTML5).</li>
      <li><code>&lt;html&gt;</code>: The <strong>root element</strong> that wraps all other content.</li>
      <li><code>&lt;head&gt;</code>: Contains <strong>metadata</strong> (information about the page, not visible content).</li>
      <li><code>&lt;body&gt;</code>: Contains <strong>all the visible content</strong> of the webpage.</li>
    </ul>

    <h3>The &lt;head&gt; Section (Page Metadata)</h3>
    <p>
      The content inside the <code>&lt;head&gt;</code> is the page **brain**. Users cannot see this content directly, but it is critical for browsers and search engines.
    </p>
    <ul>
      <li><code>&lt;title&gt;</code>: The text that appears on the browser tab or window title.</li>
      <li><code>&lt;meta&gt;</code>: Used for various settings, such as <code>charset="UTF-8"</code> (to support most characters) and <code>name="viewport"</code> (for responsive design).</li>
      <li><code>&lt;link&gt;</code>: Used to link to external files, most commonly CSS stylesheets.</li>
    </ul>

    <h3>The &lt;body&gt; Section (Visible Content)</h3>
    <p>
      This is the **body** of the page. Everything placed within the <code>&lt;body&gt;</code> tags is what the user actually sees.
    </p>
    <ul>
      <li>This is where you place all your text, images, links, tables, and other visual elements.</li>
      <li>The content here is structured using tags like <code>&lt;h1&gt;</code>, <code>&lt;p&gt;</code>, <code>&lt;img&gt;</code>, etc.</li>
    </ul>

    <h3>Example: The Basic Webpage Structure</h3>
    <p>
      This template should be the starting point for every HTML file you create.
    </p>
    <pre>
&lt;!DOCTYPE html&gt;
&lt;html lang="en"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;meta name="viewport" content="width=device-width, initial-scale=1.0"&gt;
    &lt;title&gt;My First HTML Page&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;!-- Your visible content goes here --&gt;
    &lt;h1&gt;Welcome to PageCraft!&lt;/h1&gt;
    &lt;p&gt;This content is now visible.&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;
    </pre>

    <hr>
    <h3>Output (What the Browser Shows)</h3>
    <div class="p-3 border border-dark rounded bg-light">
      
      <h1>Welcome to PageCraft!</h1>
      <p>This content is now visible.</p>
      
    </div>
    <hr>
    <h3>Key Reminders</h3>
    <ul>
      <li>Always include the <code>&lt;!DOCTYPE html&gt;</code> declaration at the very top.</li>
      <li>The <code>&lt;head&gt;</code> and <code>&lt;body&gt;</code> must be direct children of the <code>&lt;html&gt;</code> tag.</li>
      <li>Use the <code>lang="en"</code> attribute on the <code>&lt;html&gt;</code> tag for best practices.</li>
    </ul>

    <div class="text-center mt-4">
      <a href="lesson1.php" class="btn btn-homepage btn-secondary me-2">Previous Lesson</a>
      <a href="lesson3.php" class="btn btn-next btn-primary me-2">Next Lesson</a>
      <a href="quiz2.php" class="btn btn-quiz btn-warning me-2">Go to Quiz</a>
      <a href="download.php?file=lesson2.php" class="btn btn-download btn-success">Download Lesson</a>
    </div>

  </div>
</section>

<?php include('includes/footer.php'); ?>