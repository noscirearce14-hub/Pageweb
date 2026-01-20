<?php include('includes/header.php'); ?>

<section class="lesson-section py-5">
  <div class="container card-container bg-white rounded-3 shadow p-5">
    <h1>Lesson 6: Block vs. Inline Elements</h1>

    <p>
      Every HTML element falls into one of two categories: **block-level** or **inline-level**. Understanding this difference is key to controlling the layout of your webpage, even without CSS.
    </p>

    <h3>1. Block-Level Elements</h3>
    <p>
      Block elements always start on a new line and take up the full available width, stacking vertically down the page.
    </p>
    <ul>
      <li><strong>Behavior:</strong> They create a "block" of content, pushing everything after them to the next line.</li>
      <li><strong>Examples:</strong> <code>&lt;h1&gt;</code>, <code>&lt;p&gt;</code>, <code>&lt;div&gt;</code>, <code>&lt;ul&gt;</code>, and <code>&lt;table&gt;</code>.</li>
      <li><strong>The Generic Block:</strong> The <code>&lt;div&gt;</code> tag is the most common block element and is often used as a container when no other semantic element fits.</li>
    </ul>

    <h3>2. Inline-Level Elements</h3>
    <p>
      Inline elements do not start on a new line and only take up as much width as necessary. They flow horizontally with the surrounding content.
    </p>
    <ul>
      <li><strong>Behavior:</strong> They sit in line with other elements, respecting the space immediately before and after them.</li>
      <li><strong>Examples:</strong> <code>&lt;a&gt;</code>, <code>&lt;img&gt;</code>, <code>&lt;strong&gt;</code>, <code>&lt;em&gt;</code>, and <code>&lt;span&gt;</code>.</li>
      <li><strong>The Generic Inline:</strong> The <code>&lt;span&gt;</code> tag is the most common inline element and is used to style small pieces of text within a larger element.</li>
    </ul>

    <h3>3. Example: Comparing Behavior</h3>
    <p>
      Watch how the block elements stack and the inline elements flow together.
    </p>
    <pre>
&lt;body&gt;
    &lt;div style="border: 1px solid red;"&gt;First Block&lt;/div&gt;
    &lt;div style="border: 1px solid red;"&gt;Second Block&lt;/div&gt;
    
    &lt;span style="border: 1px solid blue;"&gt;First Inline&lt;/span&gt;
    &lt;span style="border: 1px solid blue;"&gt;Second Inline&lt;/span&gt;
    &lt;a href="#"&gt;A Link&lt;/a&gt;
&lt;/body&gt;
    </pre>

    <hr>
    <h3>Output (What the Browser Shows)</h3>
    <div class="p-3 border border-dark rounded bg-light">
      
      <h4>Block Elements (Stack Vertically)</h4>
      <div style="border: 1px solid red; padding: 5px; margin-bottom: 5px;">First Block</div>
      <div style="border: 1px solid red; padding: 5px;">Second Block</div>
      
      <h4 class="mt-4">Inline Elements (Flow Horizontally)</h4>
      <span style="border: 1px solid blue; padding: 2px;">First Inline</span>
      <span style="border: 1px solid blue; padding: 2px;">Second Inline</span>
      <a href="#" onclick="return false;" style="color: green; padding: 2px;">A Link</a>
      
    </div>
    <hr>
    <h3>Key Reminders</h3>
    <ul>
      <li>Block elements always create a break before and after them.</li>
      <li>Inline elements only occupy the space needed for their content.</li>
      <li>The <code>&lt;div&gt;</code> and <code>&lt;span&gt;</code> tags are generic and are used heavily with CSS classes for styling.</li>
    </ul>

    <div class="text-center mt-4">
      <a href="lesson5.php" class="btn btn-homepage btn-secondary me-2">Previous Lesson</a>
      <a href="lesson7.php" class="btn btn-next btn-primary me-2">Next Lesson</a>
      <a href="quiz6.php" class="btn btn-quiz btn-warning me-2">Go to Quiz</a>
      <a href="download.php?file=lesson6.php" class="btn btn-download">Download Lesson</a>
    </div>

  </div>
</section>

<?php include('includes/footer.php'); ?>