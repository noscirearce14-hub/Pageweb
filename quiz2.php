<?php
// Ensure session_start() is at the top of any page where you need to check login status
session_start();
include('includes/header.php');
?>

<section class="lesson-section py-5">
    <div class="container card-container bg-white rounded-3 shadow p-5">

        <h1>Quiz 2: Basic Structure of a Webpage</h1>
        <hr>

        <form id="quiz2-form">

            <!-- Question 1 -->
            <div class="mb-4 quiz-question">
                <p><strong>1. Which declaration *must* be included at the very top of every HTML document?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1a" value="a">
                    <label class="form-check-label" for="q1a">&lt;html&gt;</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1b" value="b">
                    <label class="form-check-label" for="q1b">&lt;!DOCTYPE html&gt;</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1c" value="c">
                    <label class="form-check-label" for="q1c">&lt;header&gt;</label>
                </div>
            </div>

            <!-- Question 2 -->
            <div class="mb-4 quiz-question">
                <p><strong>2. Which tag is considered the *root element* that wraps all other content?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2a" value="a">
                    <label class="form-check-label" for="q2a">&lt;body&gt;</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2b" value="b">
                    <label class="form-check-label" for="q2b">&lt;head&gt;</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2c" value="c">
                    <label class="form-check-label" for="q2c">&lt;html&gt;</label>
                </div>
            </div>

            <!-- Question 3 -->
            <div class="mb-4 quiz-question">
                <p><strong>3. The content inside the &lt;head&gt; tag is primarily referred to as:</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3a" value="a">
                    <label class="form-check-label" for="q3a">Visible Content</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3b" value="b">
                    <label class="form-check-label" for="q3b">Structural Output</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3c" value="c">
                    <label class="form-check-label" for="q3c">Metadata</label>
                </div>
            </div>

            <!-- Question 4 -->
            <div class="mb-4 quiz-question">
                <p><strong>4. Where must all the visible content of the webpage be placed?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4a" value="a">
                    <label class="form-check-label" for="q4a">Inside the &lt;head&gt; tag.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4b" value="b">
                    <label class="form-check-label" for="q4b">Inside the &lt;body&gt; tag.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4c" value="c">
                    <label class="form-check-label" for="q4c">Anywhere after the &lt;html&gt; tag.</label>
                </div>
            </div>

            <!-- Question 5 -->
            <div class="mb-4 quiz-question">
                <p><strong>5. Which element contains the text that appears on the browser tab or window title?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5a" value="a">
                    <label class="form-check-label" for="q5a">&lt;meta&gt;</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5b" value="b">
                    <label class="form-check-label" for="q5b">&lt;h1&gt;</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5c" value="c">
                    <label class="form-check-label" for="q5c">&lt;title&gt;</label>
                </div>
            </div>

            <!-- Question 6 -->
            <div class="mb-4 quiz-question">
                <p><strong>6. Which tag is most commonly used inside the &lt;head&gt; to link an external CSS stylesheet?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6a" value="a">
                    <label class="form-check-label" for="q6a">&lt;meta&gt;</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6b" value="b">
                    <label class="form-check-label" for="q6b">&lt;link&gt;</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6c" value="c">
                    <label class="form-check-label" for="q6c">&lt;style&gt;</label>
                </div>
            </div>

            <!-- Question 7 -->
            <div class="mb-4 quiz-question">
                <p><strong>7. The &lt;head&gt; and &lt;body&gt; tags must be direct children of which tag?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7a" value="a">
                    <label class="form-check-label" for="q7a">&lt;!DOCTYPE html&gt;</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7b" value="b">
                    <label class="form-check-label" for="q7b">&lt;html&gt;</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7c" value="c">
                    <label class="form-check-label" for="q7c">&lt;title&gt;</label>
                </div>
            </div>

            <!-- Question 8 -->
            <div class="mb-4 quiz-question">
                <p><strong>8. The &lt;meta&gt; tag with charset="UTF-8" is used primarily to:</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8a" value="a">
                    <label class="form-check-label" for="q8a">Set the page title.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8b" value="b">
                    <label class="form-check-label" for="q8b">Link a JavaScript file.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8c" value="c">
                    <label class="form-check-label" for="q8c">Support a wide range of characters.</label>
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

        // Correct answers for Quiz 2: b, c, c, b, c, b, b, c
        const answers = {
            q1: 'b',
            q2: 'c',
            q3: 'c',
            q4: 'b',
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

        const resultsDiv = document.getElementById('results2');
        const percentage = (score / totalQuestions) * 100;
        let message;

        if (score === totalQuestions) {
            message = `<h3 class="text-success">Perfect Score! (${score}/${totalQuestions}) 🎉</h3>
                   <p>You have mastered Lesson 2!</p>`;
        } else if (score >= totalQuestions * 0.7) {
            message = `<h3 class="text-warning">Great Job! (${score}/${totalQuestions}) 👍</h3>
                   <p>You have a strong understanding of the topic.</p>`;
        } else {
            message = `<h3 class="text-danger">Keep Practicing! (${score}/${totalQuestions}) ✍️</h3>
                   <p>Review Lesson 2: Basic Structure of a Webpage.</p>`;
        }

        resultsDiv.innerHTML = message;
    });
</script>

<?php include('includes/footer.php'); ?>