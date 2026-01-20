<?php
// Ensure session_start() is at the top of any page where you need to check login status
session_start();
include('includes/header.php');
?>

<section class="lesson-section py-5">
    <div class="container card-container bg-white rounded-3 shadow p-5">

        <h1>Quiz 6: Block vs. Inline Elements</h1>

        <hr>

        <form id="quiz6-form">

            <div class="mb-4 quiz-question">
                <p><strong>1. What is the defining behavior of a **block-level** element regarding vertical placement?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1a" value="a">
                    <label class="form-check-label" for="q1a">It only starts a new line if the previous element was inline.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1b" value="b">
                    <label class="form-check-label" for="q1b">It always starts on a new line and pushes subsequent content down.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1c" value="c">
                    <label class="form-check-label" for="q1c">It flows horizontally with the elements next to it.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>2. How much horizontal space does a **block-level** element typically occupy?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2a" value="a">
                    <label class="form-check-label" for="q2a">Only the width needed for its content.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2b" value="b">
                    <label class="form-check-label" for="q2b">The full available width of its parent container.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2c" value="c">
                    <label class="form-check-label" for="q2c">A fixed width of 100 pixels.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>3. Which of the following is a classic example of a **block-level** element used for major content grouping?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3a" value="a">
                    <label class="form-check-label" for="q3a"><code>&lt;a&gt;</code> (Link)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3b" value="b">
                    <label class="form-check-label" for="q3b"><code>&lt;p&gt;</code> (Paragraph)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3c" value="c">
                    <label class="form-check-label" for="q3c"><code>&lt;strong&gt;</code> (Strong Importance)</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>4. **Inline-level** elements do not start on a new line. What describes their flow?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4a" value="a">
                    <label class="form-check-label" for="q4a">They stack vertically only.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4b" value="b">
                    <label class="form-check-label" for="q4b">They float over other elements.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4c" value="c">
                    <label class="form-check-label" for="q4c">They flow horizontally with the surrounding content.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>5. The <code>&lt;div&gt;</code> tag is the most common example of a **generic block** element. What is its main non-semantic purpose?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5a" value="a">
                    <label class="form-check-label" for="q5a">To define a new image source.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5b" value="b">
                    <label class="form-check-label" for="q5b">To create a generic container for styling and layout.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5c" value="c">
                    <label class="form-check-label" for="q5c">To bold text without CSS.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>6. Which of these tags is classified as an **inline-level** element?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6a" value="a">
                    <label class="form-check-label" for="q6a"><code>&lt;h1&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6b" value="b">
                    <label class="form-check-label" for="q6b"><code>&lt;ul&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6c" value="c">
                    <label class="form-check-label" for="q6c"><code>&lt;img&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>7. The <code>&lt;span&gt;</code> tag is the generic element primarily used for what purpose?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7a" value="a">
                    <label class="form-check-label" for="q7a">Defining a separate section of a webpage.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7b" value="b">
                    <label class="form-check-label" for="q7b">Applying CSS styling to small pieces of text within a larger element.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7c" value="c">
                    <label class="form-check-label" for="q7c">Creating a new paragraph.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>8. In the provided example, why do the `&lt;span&gt;` elements appear on the same line?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8a" value="a">
                    <label class="form-check-label" for="q8a">The browser automatically groups all elements with border styles.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8b" value="b">
                    <label class="form-check-label" for="q8b">As inline elements, they only use the space required and respect the flow of surrounding content.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8c" value="c">
                    <label class="form-check-label" for="q8c">They are forced onto the same line by the `style` attribute.</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Submit Answers</button>
            <div id="results6" class="mt-4 text-center"></div>
        </form>

        <hr class="mt-5">

        <div class="text-center mt-4">
            <a href="lesson6.php" class="btn btn-secondary me-2">Back to Lesson 6</a>
            <a href="quiz7.php" class="btn btn-next btn-primary me-2">Go to Quiz 7</a>
            <a href="download.php?file=quiz6.php" class="btn btn-download btn-success">Download Quiz</a>
        </div>

    </div>
</section>

<script>
    document.getElementById('quiz6-form').addEventListener('submit', function(e) {
        e.preventDefault();
        // Correct answers for Quiz 6: b, b, b, c, b, c, b, b
        const answers = {
            q1: 'b',
            q2: 'b',
            q3: 'b',
            q4: 'c',
            q5: 'b',
            q6: 'c',
            q7: 'b',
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

        const resultsDiv = document.getElementById('results6');
        const percentage = (score / totalQuestions) * 100;
        let message;

        if (score === totalQuestions) {
            message = `<h3 class="text-success">Perfect Score! (${score}/${totalQuestions}) 🎉</h3><p>You have mastered Lesson 6: Block vs. Inline!</p>`;
        } else if (score >= totalQuestions * 0.7) {
            message = `<h3 class="text-warning">Great Job! (${score}/${totalQuestions}) 👍</h3><p>You have a strong grasp of element flow and layout.</p>`;
        } else {
            message = `<h3 class="text-danger">Keep Practicing! (${score}/${totalQuestions}) ✍️</h3><p>Review Lesson 6: Block vs. Inline Elements.</p>`;
        }

        resultsDiv.innerHTML = message;
    });
</script>

<?php include('includes/footer.php'); ?>