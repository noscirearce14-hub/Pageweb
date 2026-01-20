<?php include('includes/header.php'); ?>

<section class="lesson-section py-5">
  <div class="container card-container bg-white rounded-3 shadow p-5">
    <h1>Lesson 5: Links & Images (Advanced)</h1>

    <p>
      In this lesson, you will master linking and image insertion by learning about file paths, crucial attributes, and adding other multimedia like video and audio.
    </p>

    <h3>1. Mastering File Paths</h3>
    <p>
      The browser needs to know exactly where your files are located. File paths tell the <code>src</code> (for images) or <code>href</code> (for links) attribute where to look.
    </p>
    <ul>
      <li><strong>Relative Path:</strong> Used for files within your own project.
        <ul>
          <li>Same Folder: <code>&lt;img src="image.jpg"&gt;</code></li>
          <li>Subfolder: <code>&lt;img src="images/photo.jpg"&gt;</code></li>
          <li>Parent Folder: <code>&lt;img src="../other-file.html"&gt;</code> (Moves one level up)</li>
        </ul>
      </li>
      <li><strong>Absolute Path:</strong> Used for external files, beginning with <code>http://</code> or <code>https://</code>.
        <p>Example: <code>&lt;a href="https://google.com"&gt;</code></p>
      </li>
    </ul>

    <h3>2. Advanced Link Attributes (<code>&lt;a&gt;</code>)</h3>
    <p>
      Beyond the basic <code>href</code>, these attributes add functionality and improve security.
    </p>
    <ul>
      <li><strong><code>target="_blank"</code>:</strong> Opens the linked document in a new browser tab.</li>
      <li><strong><code>rel="noopener noreferrer"</code>:</strong> Used with <code>target="_blank"</code> for security. It prevents the new tab from potentially controlling the original tab. **Always use this.**</li>
      <li><strong>Email Link:</strong> Starts a new email to a specified address.
        <p>Example: <code>&lt;a href="mailto:support@pagecraft.com"&gt;Email Us&lt;/a&gt;</code></p>
      </li>
    </ul>

    <h3>3. Image Optimization and Accessibility (<code>&lt;img&gt;</code>)</h3>
    <p>
      Attributes used to control image size and ensure your page is accessible to all users.
    </p>
    <ul>
      <li><strong><code>width</code> and <code>height</code>:</strong> Used to specify the size of the image in pixels. This helps the browser reserve space quickly.
        <p>Example: <code>&lt;img src="logo.png" width="100" height="100"&gt;</code></p>
      </li>
      <li><strong><code>alt</code> Attribute:</strong> Essential for accessibility. It describes the image for screen readers and search engines. **Never leave it empty** unless the image is purely decorative.</li>
    </ul>

    <h3>4. Embedding Multimedia</h3>
    <p>
      HTML5 introduced new tags that allow you to embed audio and video directly without relying on third-party plugins.
    </p>
    <ul>
      <li><strong>Video Tag (<code>&lt;video&gt;</code>):</strong> Embeds video content.
        <p>Example: <code>&lt;video src="movie.mp4" controls&gt;&lt;/video&gt;</code></p>
      </li>
      <li><strong>Audio Tag (<code>&lt;audio&gt;</code>):</strong> Embeds audio content.
        <p>Example: <code>&lt;audio src="song.mp3" controls&gt;&lt;/audio&gt;</code></p>
      </li>
      <li>The <strong><code>controls</code></strong> attribute is necessary to add play, pause, and volume controls to the media.</li>
    </ul>

    <h3>Example: Advanced Link and Multimedia Use</h3>
    <pre>
&lt;body&gt;
    &lt;h2&gt;Related Resource&lt;/h2&gt;
    &lt;a href="https://newsite.com" target="_blank" rel="noopener noreferrer"&gt;
        Visit the New Site (Opens in New Tab)
    &lt;/a&gt;

    &lt;h2&gt;Sample Video&lt;/h2&gt;
    &lt;video src="videos/demo.mp4" width="400" controls&gt;
        Your browser does not support the video tag.
    &lt;/video&gt;

    &lt;h2&gt;My Profile Image&lt;/h2&gt;
    &lt;img src="../user-images/profile.jpg" alt="User profile photo" width="150" height="150"&gt;

&lt;/body&gt;
    </pre>

    <hr>
    <h3>Output (What the Browser Shows)</h3>
    <div class="p-3 border border-dark rounded bg-light">
      
        <h2>Related Resource</h2>
        <a href="#" onclick="return false;" style="color: #007bff; text-decoration: underline;">
            Visit the New Site (Opens in New Tab)
        </a>

        <h2 class="mt-4">Sample Video</h2>
        <div style="border: 1px dashed #666; width: 400px; height: 225px; display: flex; align-items: center; justify-content: center; background-color: #eee;">
            [Video Player Placeholder: videos/demo.mp4 (400px wide)]
        </div>

        <h2 class="mt-4">My Profile Image</h2>
        <div style="border: 1px dashed #666; width: 150px; height: 150px; display: flex; align-items: center; justify-content: center; background-color: #eee;">
            [Image Placeholder: profile.jpg (150x150)]
        </div>
      
    </div>
    <hr>
    <div class="text-center mt-4">
      <a href="lesson4.php" class="btn btn-homepage btn-secondary me-2">Previous Lesson</a>
      <a href="lesson6.php" class="btn btn-next btn-primary me-2">Next Lesson</a>
      <a href="quiz5.php" class="btn btn-quiz btn-warning me-2">Go to Quiz</a>
      <a href="download.php?file=lesson5.php" class="btn btn-download btn-success">Download Lesson</a>
    </div>

  </div>
</section>

<?php include('includes/footer.php'); ?>