<?php include('includes/header.php'); ?>

<section class="lesson-section py-5">
  <div class="container card-container bg-white rounded-3 shadow p-5">

    <h1>Quiz 1: Introduction to HTML</h1>

    
    <hr>
    
    <form id="quiz1-form">
      
      <div class="mb-4 quiz-question">
        <p><strong>1. What does the acronym HTML stand for?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q1" id="q1a" value="a">
          <label class="form-check-label" for="q1a">HyperTool Markup Language</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q1" id="q1b" value="b">
          <label class="form-check-label" for="q1b">HyperText Markup Language</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q1" id="q1c" value="c">
          <label class="form-check-label" for="q1c">High-Level Text Management</label>
        </div>
      </div>

      <div class="mb-4 quiz-question">
        <p><strong>2. Which tag is the *root element* that wraps all other HTML content?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q2" id="q2a" value="a">
          <label class="form-check-label" for="q2a"><code>&lt;body&gt;</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q2" id="q2b" value="b">
          <label class="form-check-label" for="q2b"><code>&lt;head&gt;</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q2" id="q2c" value="c">
          <label class="form-check-label" for="q2c"><code>&lt;html&gt;</code></label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>3. The content inside which tag is typically *not* visible to the user but contains metadata?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q3" id="q3a" value="a">
          <label class="form-check-label" for="q3a"><code>&lt;body&gt;</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q3" id="q3b" value="b">
          <label class="form-check-label" for="q3b"><code>&lt;head&gt;</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q3" id="q3c" value="c">
          <label class="form-check-label" for="q3c"><code>&lt;p&gt;</code></label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>4. Which description best defines a complete HTML *Element*?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q4" id="q4a" value="a">
          <label class="form-check-label" for="q4a">The opening tag, like <code>&lt;h1&gt;</code> only.</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q4" id="q4b" value="b">
          <label class="form-check-label" for="q4b">The opening tag, the closing tag, and the content between them.</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q4" id="q4c" value="c">
          <label class="form-check-label" for="q4c">The <code>&lt;!DOCTYPE html&gt;</code> declaration.</label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>5. What is the correct way to add an *attribute* to an HTML tag?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q5" id="q5a" value="a">
          <label class="form-check-label" for="q5a"><code>&lt;a "url"&gt;</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q5" id="q5b" value="b">
          <label class="form-check-label" for="q5b"><code>&lt;a href="url"&gt;</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q5" id="q5c" value="c">
          <label class="form-check-label" for="q5c"><code>&lt;a = href "url"&gt;</code></label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>6. The <code>&lt;!DOCTYPE html&gt;</code> declaration primarily serves to tell the browser what?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q6" id="q6a" value="a">
          <label class="form-check-label" for="q6a">That the document is written in the HTML5 standard.</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q6" id="q6b" value="b">
          <label class="form-check-label" for="q6b">The background color of the page.</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q6" id="q6c" value="c">
          <label class="form-check-label" for="q6c">The title of the page.</label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>7. HTML works together with which two other technologies to build fully functional client-side websites?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q7" id="q7a" value="a">
          <label class="form-check-label" for="q7a">PHP and Python</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q7" id="q7b" value="b">
          <label class="form-check-label" for="q7b">CSS and JavaScript</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q7" id="q7c" value="c">
          <label class="form-check-label" for="q7c">SQL and MySQL</label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>8. Which element is used to define the visible content of the page (headings, paragraphs, images, etc.)?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q8" id="q8a" value="a">
          <label class="form-check-label" for="q8a"><code>&lt;head&gt;</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q8" id="q8b" value="b">
          <label class="form-check-label" for="q8b"><code>&lt;html&gt;</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q8" id="q8c" value="c">
          <label class="form-check-label" for="q8c"><code>&lt;body&gt;</code></label>
        </div>
      </div>
      
      <button type="submit" class="btn btn-primary mt-3">Submit Answers</button>
      <div id="results1" class="mt-4 text-center"></div>
    </form>

    <hr class="mt-5">

    <div class="text-center mt-4">
      <a href="lesson1.php" class="btn btn-secondary me-2">Back to Lesson 1</a>
      <a href="quiz2.php" class="btn btn-next btn-primary me-2">Go to Quiz 2</a>
      <a href="download.php?file=quiz1.php" class="btn btn-download btn-success">Download Quiz</a>
    </div>

  </div>
</section>

<script>
    document.getElementById('quiz1-form').addEventListener('submit', function(e) {
        e.preventDefault();
        // Correct answers based *only* on the new 8 questions: b, c, b, b, b, a, b, c
        const answers = { q1: 'b', q2: 'c', q3: 'b', q4: 'b', q5: 'b', q6: 'a', q7: 'b', q8: 'c' };
        let score = 0;
        const form = e.target;
        const totalQuestions = Object.keys(answers).length;
        
        for (const q in answers) {
            const selected = form.elements[q].value;
            if (selected === answers[q]) {
                score++;
            }
        }

        const resultsDiv = document.getElementById('results1');
        const percentage = (score / totalQuestions) * 100;
        let message;

        if (score === totalQuestions) {
            message = `<h3 class="text-success">Perfect Score! (${score}/${totalQuestions}) 🎉</h3><p>You have mastered the basics!</p>`;
        } else if (score >= totalQuestions * 0.7) {
            message = `<h3 class="text-warning">Great Job! (${score}/${totalQuestions}) 👍</h3><p>You have a strong understanding of HTML fundamentals.</p>`;
        } else {
            message = `<h3 class="text-danger">Keep Practicing! (${score}/${totalQuestions}) ✍️</h3><p>Review Lesson 1 to strengthen your knowledge.</p>`;
        }

        resultsDiv.innerHTML = message;
    });
</script>

<?php include('includes/footer.php'); ?>