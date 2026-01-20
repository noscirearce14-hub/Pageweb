<?php
// Ensure session_start() is at the top of any page where you need to check login status
session_start();
include('includes/header.php');
?>

<section class="lesson-section py-5">
    <div class="container card-container bg-white rounded-3 shadow p-5">

        <h1>Quiz 7: Semantic HTML (Meaningful Structure)</h1>

        <hr>

        <form id="quiz7-form">

            <div class="mb-4 quiz-question">
                <p><strong>1. According to Lesson 7, which of the following is NOT one of the three main benefits of using Semantic HTML?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1a" value="a">
                    <label class="form-check-label" for="q1a">Accessibility for screen readers.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1b" value="b">
                    <label class="form-check-label" for="q1b">Readability for other developers.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1c" value="c">
                    <label class="form-check-label" for="q1c">Automatically applying advanced CSS styles without a class.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>2. Which semantic tag must contain the unique, primary content of the document and should appear only once per page?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2a" value="a">
                    <label class="form-check-label" for="q2a"><code>&lt;main&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2b" value="b">
                    <label class="form-check-label" for="q2b"><code>&lt;article&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2c" value="c">
                    <label class="form-check-label" for="q2c"><code>&lt;section&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>3. The semantic tag specifically designed to define major navigation links (menus) is:</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3a" value="a">
                    <label class="form-check-label" for="q3a"><code>&lt;menu&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3b" value="b">
                    <label class="form-check-label" for="q3b"><code>&lt;nav&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3c" value="c">
                    <label class="form-check-label" for="q3c"><code>&lt;header&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>4. If you were creating an independent, self-contained blog post that could be syndicated elsewhere, which tag would be most appropriate?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4a" value="a">
                    <label class="form-check-label" for="q4a"><code>&lt;div&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4b" value="b">
                    <label class="form-check-label" for="q4b"><code>&lt;section&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4c" value="c">
                    <label class="form-check-label" for="q4c"><code>&lt;article&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>5. Which tag is correctly used to contain copyright information, contact details, and secondary links at the bottom of the page?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5a" value="a">
                    <label class="form-check-label" for="q5a"><code>&lt;footer&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5b" value="b">
                    <label class="form-check-label" for="q5b"><code>&lt;bottom&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5c" value="c">
                    <label class="form-check-label" for="q5c"><code>&lt;aside&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>6. The <code>&lt;section&gt;</code> tag is best used to:</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6a" value="a">
                    <label class="form-check-label" for="q6a">Define a completely independent, self-contained piece of content.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6b" value="b">
                    <label class="form-check-label" for="q6b">Group related content within a document, usually with its own heading.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6c" value="c">
                    <label class="form-check-label" for="q6c">Contain site-wide navigation links.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>7. When structuring a web page, which tag is recommended for the area containing introductory content, the site logo, and possibly the main navigation?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7a" value="a">
                    <label class="form-check-label" for="q7a"><code>&lt;header&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7b" value="b">
                    <label class="form-check-label" for="q7b"><code>&lt;top&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7c" value="c">
                    <label class="form-check-label" for="q7c"><code>&lt;head&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>8. Why is using <code>&lt;nav&gt;</code> for a menu better than using a generic <code>&lt;div&gt;</code> with an ID of `menu`?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8a" value="a">
                    <label class="form-check-label" for="q8a">The <code>&lt;nav&gt;</code> tag is inherently responsive.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8b" value="b">
                    <label class="form-check-label" for="q8b">Search engines and screen readers immediately understand its purpose as navigation.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8c" value="c">
                    <label class="form-check-label" for="q8c">It has unique styling that cannot be overridden by CSS.</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Submit Answers</button>
            <div id="results7" class="mt-4 text-center"></div>
        </form>

        <hr class="mt-5">

        <div class="text-center mt-4">
            <a href="lesson7.php" class="btn btn-secondary me-2">Back to Lesson 7</a>
            <a href="quiz8.php" class="btn btn-next btn-primary me-2">Go to Quiz 8</a>
            <a href="download.php?file=quiz7.php" class="btn btn-download btn-success">Download Quiz</a>
        </div>

    </div>
</section>

<script>
    document.getElementById('quiz7-form').addEventListener('submit', function(e) {
        e.preventDefault();
        // Correct answers for Quiz 7: c, a, b, c, a, b, a, b
        const answers = {
            q1: 'c',
            q2: 'a',
            q3: 'b',
            q4: 'c',
            q5: 'a',
            q6: 'b',
            q7: 'a',
            q8: 'b'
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

        const resultsDiv = document.getElementById('results7');
        const percentage = (score / totalQuestions) * 100;
        let message;

        if (score === totalQuestions) {
            message = `<h3 class="text-success">Perfect Score! (${score}/${totalQuestions}) 🎉</h3><p>You are a master of Semantic HTML!</p>`;
        } else if (score >= totalQuestions * 0.7) {
            message = `<h3 class="text-warning">Great Job! (${score}/${totalQuestions}) 👍</h3><p>You have a strong grasp of meaningful page structure.</p>`;
        } else {
            message = `<h3 class="text-danger">Keep Practicing! (${score}/${totalQuestions}) ✍️</h3><p>Review Lesson 7: Semantic HTML (Meaningful Structure).</p>`;
        }

        resultsDiv.innerHTML = message;
    });
</script>

<?php include('includes/footer.php'); ?>