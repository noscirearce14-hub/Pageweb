<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include('includes/header.php'); // Assuming this includes necessary CSS/Bootstrap
?>

<style>
    /* Custom styles for the Code Playground page */
    .code-playground-container {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        padding: 30px;
        margin-top: 3rem;
        margin-bottom: 3rem;
    }

    .code-editor-area {
        min-height: 400px;
        /* Make the editor taller on its own page */
        max-height: 600px;
        padding: 15px;
        border: 1px solid #ccc;
        font-family: monospace;
        font-size: 16px;
        white-space: pre-wrap;
        overflow-y: auto;
        background-color: #f8f9fa;
        border-radius: 5px;
        resize: vertical;
    }

    .output-frame {
        width: 100%;
        min-height: 400px;
        border: 1px solid #0d1b2a;
        background-color: #fff;
        border-radius: 5px;
    }

    .editor-label {
        font-weight: bold;
        margin-bottom: 8px;
        display: block;
        color: #0d1b2a;
        font-size: 1.2rem;
    }
</style>

<section class="py-5" style="background-color: #bbd7eaff;">
    <div class="container">

        <div class="mb-4">
            <a href="dashboard.php" class="btn btn-secondary me-2">Back to Dashboard</a>
        </div>

        <div id="code-playground" class="code-playground-container">
            <h1 class="text-center fw-bold mb-4">HTML Live Code Playground</h1>
            <p class="text-center lead text-muted">Experiment with basic HTML tags and click "Run Code" to see your result instantly.</p>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="html-editor" class="editor-label">HTML Code Editor:</label>
                    <textarea id="html-editor" class="form-control code-editor-area" placeholder="Write your HTML code here...">
<h1>This is My Code Playground!</h1>
<p style="color: blue;">Start practicing with HTML tags!</p>
<button>A simple button</button>
                    </textarea>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="editor-label">Live Output:</label>
                    <iframe id="output-frame" class="output-frame"></iframe>
                </div>
            </div>

            <div class="text-center">
                <button id="run-code" class="btn btn-primary btn-lg mt-2">Run Code</button>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editor = document.getElementById('html-editor');
        const outputFrame = document.getElementById('output-frame');
        const runButton = document.getElementById('run-code');

        // Function to render the code
        function renderCode() {
            const code = editor.value;
            const doc = outputFrame.contentDocument;

            // Ensures the iframe is clean before writing new content
            doc.open();

            // Write the complete HTML document structure
            doc.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Live Output</title>
                    <style>
                        /* Essential styling reset for the output */
                        body { 
                            padding: 10px; 
                            font-family: sans-serif;
                            margin: 0;
                        }
                    </style>
                </head>
                <body>
                    ${code}
                </body>
                </html>
            `);
            doc.close();
        }

        // 1. Run code immediately when the page loads with the default content
        renderCode();

        // 2. Run code when the "Run Code" button is clicked
        runButton.addEventListener('click', renderCode);

        // Optional: Run code automatically after the user pauses typing (for performance)
        // let timeout = null;
        // editor.addEventListener('input', () => {
        //     clearTimeout(timeout);
        //     timeout = setTimeout(renderCode, 500);
        // });
    });
</script>

<?php include('includes/footer.php'); ?>