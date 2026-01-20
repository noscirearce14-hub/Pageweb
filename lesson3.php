<?php include('includes/header.php'); ?>

<section class="lesson-section py-5">
  <div class="container card-container bg-white rounded-3 shadow p-5">
    <h1>Lesson 3: Common HTML Tags</h1>

    <p>
      Now that you know the basic webpage structure, you are ready to add content! This lesson covers the essential tags used to organize text, create links, and display media.
    </p>

    <h3>1. Headings and Paragraphs</h3>
    <p>
      These tags define the primary text elements on your page.
    </p>
    <ul>
      <li><strong>Headings (<code>&lt;h1&gt;</code> to <code>&lt;h6&gt;</code>):</strong> Used to define titles and section headings. <code>&lt;h1&gt;</code> is the most important (usually used once per page), and <code>&lt;h6&gt;</code> is the least.</li>
      <li><strong>Paragraphs (<code>&lt;p&gt;</code>):</strong> Used for standard blocks of text. The browser automatically adds a space above and below paragraph text.</li>
      <li><strong>Line Break (<code>&lt;br&gt;</code>):</strong> A single tag (no closing tag) used to force a line break within a paragraph or other text block.</li>
    </ul>

    <h3>2. Links (Hyperlinks)</h3>
    <p>
      The link tag is one of the most powerful tools in HTML, connecting your page to others.
    </p>
    <ul>
      <li><strong>Anchor Tag (<code>&lt;a&gt;</code>):</strong> Used to create a hyperlink. It requires the <code>href</code> attribute.</li>
      <li><strong>The <code>href</code> Attribute:</strong> Specifies the destination URL (address) the link goes to.</li>
      <li><strong>The <code>target</code> Attribute:</strong> Tells the browser where to open the link. Use <code>target="_blank"</code> to open the link in a new browser tab.</li>
    </ul>
    <p><strong>Example:</strong> <code>&lt;a href="https://pagecraft.com" target="_blank"&gt;Visit PageCraft&lt;/a&gt;</code></p>

    <h3>3. Images and Media</h3>
    <p>
      Images add visual appeal to your webpage.
    </p>
    <ul>
      <li><strong>Image Tag (<code>&lt;img&gt;</code>):</strong> Used to embed an image. It is a self-closing tag (it does not require a closing <code>&lt;/img&gt;</code> tag).</li>
      <li><strong>The <code>src</code> Attribute:</strong> Specifies the path or URL to the image file. This is required.</li>
      <li><strong>The <code>alt</code> Attribute:</strong> Provides **Alternative Text** for the image. This text is important for accessibility and is displayed if the image cannot load. This is required for valid HTML.</li>
    </ul>
    <p><strong>Example:</strong> <code>&lt;img src="assets/html-logo.png" alt="HTML5 Logo"&gt;</code></p>
    
    <h3>Example: Combining Common Tags</h3>
    <p>
      Here is how these tags look when put together in the body of a webpage:
    </p>
    <pre>
&lt;body&gt;
    &lt;h1&gt;My HTML Project Page&lt;/h1&gt;
    
    &lt;p&gt;
        This is my first paragraph about my project. 
        I am using the &lt;p&gt; tag to structure this text.&lt;br&gt;
        I can break the line here using &lt;br&gt;.
    &lt;/p&gt;

    &lt;h2&gt;Related Links&lt;/h2&gt;
    &lt;p&gt;
        Check out my favorite learning site: 
        &lt;a href="https://example.com" target="_blank"&gt;Click Here&lt;/a&gt;.
    &lt;/p&gt;

    &lt;img src="images/sunset.jpg" alt="A beautiful sunset" width="300"&gt;

&lt;/body&gt;
    </pre>

    <hr>
    <h3>Output (What the Browser Shows)</h3>
    <div class="p-3 border border-dark rounded bg-light">
        <h1>My HTML Project Page</h1>
        
        <p>
            This is my first paragraph about my project. 
            I am using the &lt;p&gt; tag to structure this text.<br>
            I can break the line here using &lt;br&gt;.
        </p>

        <h2>Related Links</h2>
        <p>
            Check out my favorite learning site: 
            <a href="#" onclick="return false;" style="color: #007bff; text-decoration: underline;">Click Here</a>.
            </p>

        <p>
           
        </p>
        
        <p class="text-muted small">
            Note: The image above is simulated as it cannot be loaded live, but this shows its position and size.
        </p>
    </div>
    <hr>
    <h3>Key Reminders</h3>
    <ul>
      <li>Headings should be used hierarchically (<code>&lt;h1&gt;</code>, then <code>&lt;h2&gt;</code>, not skipping levels).</li>
      <li>Links (<code>&lt;a&gt;</code>) require the destination attribute <code>href</code>.</li>
      <li>Images (<code>&lt;img&gt;</code>) require both <code>src</code> and <code>alt</code> attributes.</li>
    </ul>

    <div class="text-center mt-4">
      <a href="lesson2.php" class="btn btn-homepage btn-secondary me-2">Previous Lesson</a>
      <a href="lesson4.php" class="btn btn-next btn-primary me-2">Next Lesson</a>
      <a href="quiz3.php" class="btn btn-quiz btn-warning me-2">Go to Quiz</a>
      <a href="download.php?file=lesson3.php" class="btn btn-download">Download Lesson</a>
    </div>

  </div>
</section>

<?php include('includes/footer.php'); ?>