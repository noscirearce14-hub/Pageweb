<?php include('includes/header.php'); ?>

<section class="lesson-section py-5">
  <div class="container card-container bg-white rounded-3 shadow p-5">

    <h1>Quiz 2: HTML Tags, Elements, and Attributes</h1>

    
    <hr>
    
    <form id="quiz2-form">
      
      <div class="mb-4 quiz-question">
        <p><strong>1. What is the fundamental structure that defines an HTML *Element*?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q1" id="q1a" value="a">
          <label class="form-check-label" for="q1a">The content only.</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q1" id="q1b" value="b">
          <label class="form-check-label" for="q1b">Opening tag, content, and closing tag.</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q1" id="q1c" value="c">
          <label class="form-check-label" for="q1c">The closing tag only.</label>
        </div>
      </div>

      <div class="mb-4 quiz-question">
        <p><strong>2. In the code <code>&lt;a href="contact.html"&gt;Contact&lt;/a&gt;</code>, what is <code>href</code>?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q2" id="q2a" value="a">
          <label class="form-check-label" for="q2a">A Value</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q2" id="q2b" value="b">
          <label class="form-check-label" for="q2b">A Tag</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q2" id="q2c" value="c">
          <label class="form-check-label" for="q2c">An Attribute</label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>3. Which type of HTML element does *not* require a closing tag?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q3" id="q3a" value="a">
          <label class="form-check-label" for="q3a">Container element</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q3" id="q3b" value="b">
          <label class="form-check-label" for="q3b">Structural element</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q3" id="q3c" value="c">
          <label class="form-check-label" for="q3c">Empty element</label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>4. Which of these tags is an example of an empty (self-closing) element?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q4" id="q4a" value="a">
          <label class="form-check-label" for="q4a"><code>&lt;p&gt;</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q4" id="q4b" value="b">
          <label class="form-check-label" for="q4b"><code>&lt;br&gt;</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q4" id="q4c" value="c">
          <label class="form-check-label" for="q4c"><code>&lt;div&gt;</code></label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>5. What purpose does an HTML *attribute* serve?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q5" id="q5a" value="a">
          <label class="form-check-label" for="q5a">It defines the content between the tags.</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q5" id="q5b" value="b">
          <label class="form-check-label" for="q5b">It provides extra information about an element.</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q5" id="q5c" value="c">
          <label class="form-check-label" for="q5c">It closes the HTML tag.</label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>6. What is the attribute used to specify the destination URL for a hyperlink?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q6" id="q6a" value="a">
          <label class="form-check-label" for="q6a"><code>src</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q6" id="q6b" value="b">
          <label class="form-check-label" for="q6b"><code>link</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q6" id="q6c" value="c">
          <label class="form-check-label" for="q6c"><code>href</code></label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>7. Which attribute is typically required for the <code>&lt;img&gt;</code> tag to display an image?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q7" id="q7a" value="a">
          <label class="form-check-label" for="q7a"><code>id</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q7" id="q7b" value="b">
          <label class="form-check-label" for="q7b"><code>src</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q7" id="q7c" value="c">
          <label class="form-check-label" for="q7c"><code>data</code></label>
        </div>
      </div>
      
      <div class="mb-4 quiz-question">
        <p><strong>8. What is the value in the attribute definition: <code>class="header-main"</code>?</strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q8" id="q8a" value="a">
          <label class="form-check-label" for="q8a"><code>class</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q8" id="q8b" value="b">
          <label class="form-check-label" for="q8b"><code>header-main</code></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="q8" id="q8c" value="c">
          <label class="form-check-label" for="q8c"><code>="header-main"</code></label>
        </div>
      </div>
      
      <button type="submit" class="btn btn-primary mt-3">Submit Answers</button>
      <div id="results2" class="mt-4 text-center"></div>
    </form>

    <hr class="mt-5">

    <div class="text-center mt-4">
      <a href="lesson2.php" class="btn btn-secondary me-2">Back to Lesson 2</a>
      <a href="quiz3.php" class="btn btn-next btn-primary me-2">Go to Quiz 3</a>
      <a href="download.php?file=quiz2.php" class="btn btn-download btn-success">Download Quiz</a>
    </div>

  </div>
</section>

<script>
    document.getElementById('quiz2-form').addEventListener('submit', function(e) {
        e.preventDefault();
        // Correct answers for Quiz 2: b, c, c, b, b, c, b, b
        const answers = { q1: 'b', q2: 'c', q3: 'c', q4: 'b', q5: 'b', q6: 'c', q7: 'b', q8: 'b' };
        let score = 0;
        const form = e.target;
        const totalQuestions = Object.keys(answers).length;
        
        for (const q in answers) {
            const selected = form.elements[q].value;
            if (selected === answers[q]) {
                score++;
            }
        }

        const resultsDiv = document.getElementById('results2'); // CHANGED ID to results2
        const percentage = (score / totalQuestions) * 100;
        let message;

        if (score === totalQuestions) {
            message = `<h3 class="text-success">Perfect Score! (${score}/${totalQuestions}) 🎉</h3><p>You have mastered Lesson 2!</p>`;
        } else if (score >= totalQuestions * 0.7) {
            message = `<h3 class="text-warning">Great Job! (${score}/${totalQuestions}) 👍</h3><p>You have a strong understanding of the topic.</p>`;
        } else {
            message = `<h3 class="text-danger">Keep Practicing! (${score}/${totalQuestions}) ✍️</h3><p>Review Lesson 2: HTML Tags, Elements, and Attributes.</p>`;
        }

        resultsDiv.innerHTML = message;
    });
</script>

<?php include('includes/footer.php'); ?>