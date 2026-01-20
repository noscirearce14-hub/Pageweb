<?php
// Ensure session_start() is at the top of any page where you need to check login status
session_start();
include('includes/header.php');
?>

<section class="lesson-section py-5">
    <div class="container card-container bg-white rounded-3 shadow p-5">

        <h1>Quiz 3: Common HTML Tags and Attributes</h1>
        
        <hr>

        <form id="quiz3-form">

            <div class="mb-4 quiz-question">
                <p><strong>1. Which heading tag should be used for the <em>main</em> title of the page, indicating the highest level of importance?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1a" value="a">
                    <label class="form-check-label" for="q1a"><code>&lt;h6&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1b" value="b">
                    <label class="form-check-label" for="q1b"><code>&lt;h1&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1c" value="c">
                    <label class="form-check-label" for="q1c"><code>&lt;header&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>2. Which tag creates a line break <em>within</em> a block of text (like a paragraph) and does not require a closing tag?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2a" value="a">
                    <label class="form-check-label" for="q2a"><code>&lt;p&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2b" value="b">
                    <label class="form-check-label" for="q2b"><code>&lt;line&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2c" value="c">
                    <label class="form-check-label" for="q2c"><code>&lt;br&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>3. Which attribute is <em>required</em> inside the anchor tag (<code>&lt;a&gt;</code>) to specify the link's destination?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3a" value="a">
                    <label class="form-check-label" for="q3a"><code>src</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3b" value="b">
                    <label class="form-check-label" for="q3b"><code>alt</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3c" value="c">
                    <label class="form-check-label" for="q3c"><code>href</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>4. To force a hyperlink to open the destination page in a <strong>new browser tab</strong>, which attribute should be used?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4a" value="a">
                    <label class="form-check-label" for="q4a"><code>target="_self"</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4b" value="b">
                    <label class="form-check-label" for="q4b"><code>target="_new"</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4c" value="c">
                    <label class="form-check-label" for="q4c"><code>target="_blank"</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>5. Which HTML tag is used to embed an image into a webpage?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5a" value="a">
                    <label class="form-check-label" for="q5a"><code>&lt;media&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5b" value="b">
                    <label class="form-check-label" for="q5b"><code>&lt;image&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5c" value="c">
                    <label class="form-check-label" for="q5c"><code>&lt;img&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>6. For an image tag (<code>&lt;img&gt;</code>) to be valid and accessible, which two attributes are <em>required</em>?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6a" value="a">
                    <label class="form-check-label" for="q6a"><code>width</code> and <code>height</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6b" value="b">
                    <label class="form-check-label" for="q6b"><code>src</code> and <code>alt</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6c" value="c">
                    <label class="form-check-label" for="q6c"><code>href</code> and <code>title</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>7. What is the purpose of the <code>alt</code> attribute on an <code>&lt;img&gt;</code> tag?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7a" value="a">
                    <label class="form-check-label" for="q7a">It specifies the image's dimensions.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7b" value="b">
                    <label class="form-check-label" for="q7b">It acts as alternative text for accessibility or when the image fails to load.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7c" value="c">
                    <label class="form-check-label" for="q7c">It sets the copyright information for the image.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>8. In the example <code>&lt;a href="page.html"&gt;Go&lt;/a&gt;</code>, the text "Go" represents the:</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8a" value="a">
                    <label class="form-check-label" for="q8a">The destination file.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8b" value="b">
                    <label class="form-check-label" for="q8b">The link's attribute.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8c" value="c">
                    <label class="form-check-label" for="q8c">The visible link text.</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Submit Answers</button>
            <div id="results3" class="mt-4 text-center"></div>
        </form>

        <hr class="mt-5">

        <div class="text-center mt-4">
            <a href="lesson3.php" class="btn btn-secondary me-2">Back to Lesson 3</a>
            <a href="quiz4.php" class="btn btn-next btn-primary me-2">Go to Quiz 4</a>
            <a href="download.php?file=quiz3.php" class="btn btn-download btn-success">Download Quiz</a>
        </div>

    </div>
</section>

<script>
    document.getElementById('quiz3-form').addEventListener('submit', function(e) {
        e.preventDefault();

        // Correct answers for Quiz 3: b, c, c, c, c, b, b, c
        const answers = {
            q1: 'b',
            q2: 'c',
            q3: 'c',
            q4: 'c',
            q5: 'c',
            q6: 'b',
            q7: 'b',
            q8: 'c'
        };
        let score = 0;
        const form = e.target;
        const totalQuestions = Object.keys(answers).length;

        for (const q in answers) {
            const selected = form.elements[q].value;
            if (selected === answers[q]) {
                score++;
            }
        }

        const resultsDiv = document.getElementById('results3');
        const percentage = (score / totalQuestions) * 100;
        let message;

        if (score === totalQuestions) {
            message = `<h3 class="text-success">Perfect Score! (${score}/${totalQuestions}) 🎉</h3><p>You have mastered Lesson 3!</p>`;
        } else if (score >= totalQuestions * 0.7) {
            message = `<h3 class="text-warning">Great Job! (${score}/${totalQuestions}) 👍</h3><p>You understand common tags, links, and images well.</p>`;
        } else {
            message = `<h3 class="text-danger">Keep Practicing! (${score}/${totalQuestions}) ✍️</h3><p>Review Lesson 3: Common HTML Tags.</p>`;
        }

        resultsDiv.innerHTML = message;
    });
</script>

<?php include('includes/footer.php'); ?>