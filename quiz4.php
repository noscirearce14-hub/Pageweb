<?php
// Ensure session_start() is at the top of any page where you need to check login status
session_start();
include('includes/header.php');
?>

<section class="lesson-section py-5">
    <div class="container card-container bg-white rounded-3 shadow p-5">

        <h1>Quiz 4: Lists, Tables, and Forms</h1>
        

        <hr>

        <form id="quiz4-form">

            <div class="mb-4 quiz-question">
                <p><strong>1. Which tag must be used inside both <code>&lt;ul&gt;</code> and <code>&lt;ol&gt;</code> to define an individual item?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1a" value="a">
                    <label class="form-check-label" for="q1a"><code>&lt;item&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1b" value="b">
                    <label class="form-check-label" for="q1b"><code>&lt;list&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q1" id="q1c" value="c">
                    <label class="form-check-label" for="q1c"><code>&lt;li&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>2. Which list type should you use when the sequential order of the items is important (e.g., steps in a recipe)?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2a" value="a">
                    <label class="form-check-label" for="q2a"><code>&lt;ul&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2b" value="b">
                    <label class="form-check-label" for="q2b"><code>&lt;dl&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q2" id="q2c" value="c">
                    <label class="form-check-label" for="q2c"><code>&lt;ol&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>3. Which table tag defines the structure for a single, horizontal **row** of cells?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3a" value="a">
                    <label class="form-check-label" for="q3a"><code>&lt;th&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3b" value="b">
                    <label class="form-check-label" for="q3b"><code>&lt;td&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q3" id="q3c" value="c">
                    <label class="form-check-label" for="q3c"><code>&lt;tr&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>4. A cell used for labeling a column (like "Score" or "Name") must use the tag:</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4a" value="a">
                    <label class="form-check-label" for="q4a"><code>&lt;tr&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4b" value="b">
                    <label class="form-check-label" for="q4b"><code>&lt;td&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q4" id="q4c" value="c">
                    <label class="form-check-label" for="q4c"><code>&lt;th&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>5. Which element is the main container that wraps all input controls in a form?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5a" value="a">
                    <label class="form-check-label" for="q5a"><code>&lt;input type="submit"&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5b" value="b">
                    <label class="form-check-label" for="q5b"><code>&lt;div&gt;</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q5" id="q5c" value="c">
                    <label class="form-check-label" for="q5c"><code>&lt;form&gt;</code></label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>6. The <code>&lt;input&gt;</code> tag uses the <code>type</code> attribute to specify what?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6a" value="a">
                    <label class="form-check-label" for="q6a">The field's name for server processing.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6b" value="b">
                    <label class="form-check-label" for="q6b">The descriptive text next to the field.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q6" id="q6c" value="c">
                    <label class="form-check-label" for="q6c">Whether the field accepts text, password, email, or acts as a submit button.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>7. Why is the <code>name</code> attribute crucial for an <code>&lt;input&gt;</code> field within a form?</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7a" value="a">
                    <label class="form-check-label" for="q7a">It provides the visual label for the user.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7b" value="b">
                    <label class="form-check-label" for="q7b">It tells the server what the collected data is called.</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q7" id="q7c" value="c">
                    <label class="form-check-label" for="q7c">It sets the default value shown in the input box.</label>
                </div>
            </div>

            <div class="mb-4 quiz-question">
                <p><strong>8. The <code>&lt;form&gt;</code> attribute that specifies where the user data should be sent is called:</strong></p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8a" value="a">
                    <label class="form-check-label" for="q8a"><code>method</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8b" value="b">
                    <label class="form-check-label" for="q8b"><code>send</code></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="q8" id="q8c" value="c">
                    <label class="form-check-label" for="q8c"><code>action</code></label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Submit Answers</button>
            <div id="results4" class="mt-4 text-center"></div>
        </form>

        <hr class="mt-5">

        <div class="text-center mt-4">
            <a href="lesson4.php" class="btn btn-secondary me-2">Back to Lesson 4</a>
            <a href="quiz5.php" class="btn btn-next btn-primary me-2">Go to Quiz 5</a>
            <a href="download.php?file=quiz4.php" class="btn btn-download btn-success">Download Quiz</a>
        </div>

    </div>
</section>

<script>
    document.getElementById('quiz4-form').addEventListener('submit', function(e) {
        e.preventDefault();
        // Correct answers for Quiz 4: c, c, c, c, c, c, b, c
        const answers = {
            q1: 'c',
            q2: 'c',
            q3: 'c',
            q4: 'c',
            q5: 'c',
            q6: 'c',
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

        const resultsDiv = document.getElementById('results4');
        const percentage = (score / totalQuestions) * 100;
        let message;

        if (score === totalQuestions) {
            message = `<h3 class="text-success">Perfect Score! (${score}/${totalQuestions}) 🎉</h3><p>You have mastered Lesson 4!</p>`;
        } else if (score >= totalQuestions * 0.7) {
            message = `<h3 class="text-warning">Great Job! (${score}/${totalQuestions}) 👍</h3><p>You understand lists, tables, and forms well.</p>`;
        } else {
            message = `<h3 class="text-danger">Keep Practicing! (${score}/${totalQuestions}) ✍️</h3><p>Review Lesson 4: Lists, Tables, and Forms.</p>`;
        }

        resultsDiv.innerHTML = message;
    });
</script>

<?php include('includes/footer.php'); ?>