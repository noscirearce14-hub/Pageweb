<?php include('includes/header.php'); ?>

<section class="lesson-section py-5">
  <div class="container card-container bg-white rounded-3 shadow p-5">
    <h1>Lesson 7: Semantic HTML (Meaningful Structure)</h1>

    <p>
      **Semantic HTML** means using tags that clearly describe their content to the browser and search engines. It replaces using only generic <code>&lt;div&gt;</code> tags for major page sections.
    </p>

    <h3>1. Why Use Semantic Tags?</h3>
    <p>
      Using meaningful tags improves the web in three ways:
    </p>
    <ul>
      <li>**Accessibility:** Screen readers can easily interpret the page structure for users with disabilities.</li>
      <li>**SEO (Search Engine Optimization):** Search engines understand the role of your content, which helps your site rank better.</li>
      <li>**Readability:** Code is much easier for developers to read and maintain.</li>
    </ul>

    <h3>2. Core Semantic Layout Tags</h3>
    <p>
      These tags define the main areas of almost every modern webpage.
    </p>
    <ul>
      <li><strong><code>&lt;header&gt;</code>:</strong> Contains introductory content, site logo, and sometimes the main navigation.</li>
      <li><strong><code>&lt;nav&gt;</code>:</strong> Specifically for major navigation links (menus).</li>
      <li><strong><code>&lt;main&gt;</code>:</strong> Contains the unique, main content of the document. Should only appear once per page.</li>
      <li><strong><code>&lt;section&gt;</code>:</strong> Used to group related content, usually with its own heading.</li>
      <li><strong><code>&lt;article&gt;</code>:</strong> Used for independent, self-contained content (e.g., a blog post, news story, or comment).</li>
      <li><strong><code>&lt;footer&gt;</code>:</strong> Contains copyright info, contact details, and secondary links at the bottom of a section or page.</li>
    </ul>

    <h3>3. Structural Example</h3>
    <p>
      This example shows how the semantic tags fit together to build a typical web page structure.
    </p>
    <pre>
&lt;body&gt;
    &lt;header&gt;
        &lt;h1&gt;Site Title&lt;/h1&gt;
        &lt;nav&gt;...menu links...&lt;/nav&gt;
    &lt;/header&gt;

    &lt;main&gt;
        &lt;article&gt;
            &lt;h2&gt;Blog Post Title&lt;/h2&gt;
            &lt;p&gt;This is the main article content.&lt;/p&gt;
        &lt;/article&gt;
        
        &lt;section&gt;
            &lt;h2&gt;About the Author&lt;/h2&gt;
            &lt;p&gt;Summary about the writer.&lt;/p&gt;
        &lt;/section&gt;
    &lt;/main&gt;

    &lt;footer&gt;
        &lt;p&gt;&amp;copy; 2024 ProjectName&lt;/p&gt;
    &lt;/footer&gt;
&lt;/body&gt;
    </pre>

    <hr>
    <h3>Live Output (Conceptual Structure)</h3>
    <div class="p-3 border border-dark rounded bg-light">
      
      <div style="border: 1px dashed #007bff; padding: 5px; margin-bottom: 5px; background-color: #e9f7ff;">
        **HEADER** (Site Title and Menu)
      </div>

      <div style="border: 1px dashed #28a745; padding: 5px; margin-bottom: 5px; background-color: #d4edda;">
        **MAIN**
        <div style="border: 1px solid #fd7e14; padding: 5px; margin: 5px 0;">
            **ARTICLE** (Blog Post Title and Content)
        </div>
        <div style="border: 1px solid #6c757d; padding: 5px; margin: 5px 0;">
            **SECTION** (About the Author)
        </div>
      </div>

      <div style="border: 1px dashed #007bff; padding: 5px; text-align: center; background-color: #e9f7ff;">
        **FOOTER** (Copyright Info)
      </div>
      
    </div>
    <hr>
    <h3>Key Reminders</h3>
    <ul>
      <li>Avoid using <code>&lt;div&gt;</code> for major layout containers like navigation or footers.</li>
      <li>Every page should have one <code>&lt;header&gt;</code>, one <code>&lt;main&gt;</code>, and one <code>&lt;footer&gt;</code> element.</li>
      <li>Semantic tags are often styled using CSS to achieve the final visual layout.</li>
    </ul>

    <div class="text-center mt-4">
      <a href="lesson6.php" class="btn btn-homepage btn-secondary me-2">Previous Lesson</a>
      <a href="lesson8.php" class="btn btn-next btn-primary me-2">Next Lesson</a>
      <a href="quiz7.php" class="btn btn-quiz btn-warning me-2">Go to Quiz</a>
      <a href="download.php?file=lesson7.php" class="btn btn-download btn-success">Download Lesson</a>
    </div>

  </div>
</section>

<?php include('includes/footer.php'); ?>