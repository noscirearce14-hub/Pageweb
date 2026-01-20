<?php
// Ensure session_start() is at the top of any page where you need to check login status
session_start();
include('includes/header.php');
?>

<section class="lesson-section py-5">
    <div class="container card-container bg-white rounded-3 shadow p-5">

        <h1>Quiz 5: Links & Images (Advanced)</h1>
        
        <hr>

        <form id="quiz5-form">

            <div class="mb-4 quiz-question">
                <p><strong>1. Which type of file path would you use for an image hosted on a completely different website?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1a" value="a">
                    <label class="form-check-label" for="q1a">Relative Path</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1b" value="b">
                    <label class="form-check-label" for="q1b">Server Path</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1c" value="c">
                    <label class="form-check-label" for="q1c">Absolute Path</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>2. In the relative path <code>&lt;img src="../assets/logo.png"&gt;</code>, what does the <code>../</code> signify?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2a" value="a">
                    <label class="form-check-label" for="q2a">Moving two folders deeper.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2b" value="b">
                    <label class="form-check-label" for="q2b">Moving one level up to the parent folder.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2c" value="c">
                    <label class="form-check-label" for="q2c">The home directory.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>3. Which **required** attribute pair should always be used with <code>target="_blank"</code> for security reasons?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3a" value="a">
                    <label class="form-check-label" for="q3a"><code>rel="external nofollow"</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3b" value="b">
                    <label class="form-check-label" for="q3b"><code>rel="noopener noreferrer"</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3c" value="c">
                    <label class="form-check-label" for="q3c"><code>rel="secure"</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>4. What is the correct way to create a link that automatically opens the user's email client to send a message?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4a" value="a">
                    <label class="form-check-label" for="q4a"><code>&lt;a href="email:user@example.com"&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4b" value="b">
                    <label class="form-check-label" for="q4b"><code>&lt;a href="mailto:user@example.com"&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4c" value="c">
                    <label class="form-check-label" for="q4c"><code>&lt;a href="emailto:user@example.com"&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>5. Which tag is used to embed video content in HTML5?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5a" value="a">
                    <label class="form-check-label" for="q5a"><code>&lt;source&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5b" value="b">
                    <label class="form-check-label" for="q5b"><code>&lt;media&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5c" value="c">
                    <label class="form-check-label" for="q5c"><code>&lt;video&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>6. What is the purpose of adding <code>width</code> and <code>height</code> attributes to an <code>&lt;img&gt;</code> tag?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6a" value="a">
                    <label class="form-check-label" for="q6a">They compress the image file size for faster download.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6b" value="b">
                    <label class="form-check-label" for="q6b">They tell the browser to reserve the correct space, preventing layout shift.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6c" value="c">
                    <label class="form-check-label" for="q6c">They replace the function of the <code>alt</code> attribute.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>7. The <code>controls</code> attribute is necessary for both <code>&lt;video&gt;</code> and <code>&lt;audio&gt;</code> tags because it:</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7a" value="a">
                    <label class="form-check-label" for="q7a">Automatically plays the media as soon as the page loads.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7b" value="b">
                    <label class="form-check-label" for="q7b">Specifies the file path to the media source.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7c" value="c">
                    <label class="form-check-label" for="q7c">Adds the user interface (play, pause, volume) for the user to interact with the media.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>8. When is it acceptable to leave the <code>alt</code> attribute empty (<code>alt=""</code>) on an <code>&lt;img&gt;</code> tag?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8a" value="a">
                    <label class="form-check-label" for="q8a">When the image size is already defined by <code>width</code> and <code>height</code>.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8b" value="b">
                    <label class="form-check-label" for="q8b">When the image is purely decorative and provides no information to the user.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8c" value="c">
                    <label class="form-check-label" for="q8c">Never; the <code>alt</code> attribute must always contain a description.</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Submit Answers</button>
            <div id="results5" class="mt-4 text-center"></div>
        </form>

        <hr class="mt-5">

        <div class="text-center mt-4">
            <a href="lesson5.php" class="btn btn-secondary me-2">Back to Lesson 5</a>
            <a href="quiz6.php" class="btn btn-next btn-primary me-2">Go to Quiz 6</a>
            <a href="download.php?file=quiz5.php" class="btn btn-download btn-success">Download Quiz</a>
        </div>

    </div>
</section>

<script>
    document.getElementById('quiz5-form').addEventListener('submit', function(e) {
        e.preventDefault();
        // Correct answers for Quiz 5: c, b, b, b, c, b, c, b
        const answers = {
            q1: 'c',
            q2: 'b',
            q3: 'b',
            q4: 'b',
            q5: 'c',
            q6: 'b',
            q7: 'c',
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

        const resultsDiv = document.getElementById('results5');
        const percentage = (score / totalQuestions) * 100;
        let message;

        if (score === totalQuestions) {
            message = `<h3 class="text-success">Perfect Score! (${score}/${totalQuestions}) 🎉</h3><p>You have mastered Lesson 5!</p>`;
        } else if (score >= totalQuestions * 0.7) {
            message = `<h3 class="text-warning">Great Job! (${score}/${totalQuestions}) 👍</h3><p>You understand advanced linking and multimedia!</p>`;
        } else {
            message = `<h3 class="text-danger">Keep Practicing! (${score}/${totalQuestions}) ✍️</h3><p>Review Lesson 5: Links & Images (Advanced).</p>`;
        }

        resultsDiv.innerHTML = message;
    });
</script>

<?php include('includes/footer.php'); ?>