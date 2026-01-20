<?php include('includes/header.php'); ?>

<section class="lesson-section py-5">
  <div class="container card-container bg-white rounded-3 shadow p-5">
    <h1>Lesson 4: Lists, Tables & Forms</h1>

    <p>
      As you build more complex pages, you need ways to organize data. This lesson covers how to present information in structured lists, organized tables, and interactive forms for user input.
    </p>

    <h3>1. Lists</h3>
    <p>
      HTML offers two main ways to structure a group of related items.
    </p>
    <ul>
      <li><strong>Unordered List (<code>&lt;ul&gt;</code>):</strong> Creates a list where the order does not matter. Items are typically marked with bullet points.</li>
      <li><strong>Ordered List (<code>&lt;ol&gt;</code>):</strong> Creates a numbered list where the order is important. Items are typically marked with numbers or letters.</li>
      <li><strong>List Item (<code>&lt;li&gt;</code>):</strong> Used inside both <code>&lt;ul&gt;</code> and <code>&lt;ol&gt;</code> to define each individual item.</li>
    </ul>

    <h3>2. Tables</h3>
    <p>
      Tables are used to display data in a grid format of rows and columns.
    </p>
    <ul>
      <li><strong>Table Container (<code>&lt;table&gt;</code>):</strong> The main tag that defines the entire table structure.</li>
      <li><strong>Table Row (<code>&lt;tr&gt;</code>):</strong> Defines a row within the table.</li>
      <li><strong>Table Header (<code>&lt;th&gt;</code>):</strong> Defines a header cell, usually for the top row or first column. Text is typically bold and centered.</li>
      <li><strong>Table Data (<code>&lt;td&gt;</code>):</strong> Defines a standard data cell.</li>
    </ul>

    <h3>3. Forms</h3>
    <p>
      Forms are essential for allowing user interaction, such as login fields, surveys, and search bars.
    </p>
    <ul>
      <li><strong>Form Container (<code>&lt;form&gt;</code>):</strong> The main element that wraps all input controls. It requires the <code>action</code> attribute (where to send the data) and the <code>method</code> attribute (how to send the data, usually `POST` or `GET`).</li>
      <li><strong>Input Fields (<code>&lt;input&gt;</code>):</strong> A self-closing tag used for various input types like text, password, email, or a submit button. The <code>type</code> attribute is crucial.</li>
      <li><strong>Label (<code>&lt;label&gt;</code>):</strong> Provides a descriptive text for an input field. Use the <code>for</code> attribute to link it to the input field's <code>id</code>.</li>
    </ul>
    
    <h3>Example: Lists and Tables</h3>
    <pre>
&lt;!-- Unordered List Example --&gt;
&lt;ul&gt;
    &lt;li&gt;HTML&lt;/li&gt;
    &lt;li&gt;CSS&lt;/li&gt;
    &lt;li&gt;JavaScript&lt;/li&gt;
&lt;/ul&gt;

&lt;!-- Simple Table Example --&gt;
&lt;table border="1"&gt;
    &lt;tr&gt;
        &lt;th&gt;Name&lt;/th&gt;
        &lt;th&gt;Score&lt;/th&gt;
    &lt;/tr&gt;
    &lt;tr&gt;
        &lt;td&gt;Alex&lt;/td&gt;
        &lt;td&gt;95%&lt;/td&gt;
    &lt;/tr&gt;
&lt;/table&gt;
    </pre>

    <h3>Example: Basic Form</h3>
    <pre>
&lt;form action="/submit-form.php" method="POST"&gt;
    &lt;label for="username"&gt;Username:&lt;/label&gt;
    &lt;input type="text" id="username" name="username"&gt;&lt;br&gt;&lt;br&gt;
    
    &lt;label for="email"&gt;Email:&lt;/label&gt;
    &lt;input type="email" id="email" name="email"&gt;&lt;br&gt;&lt;br&gt;
    
    &lt;input type="submit" value="Register"&gt;
&lt;/form&gt;
    </pre>

    <hr>
    <h3>Output (What the Browser Shows)</h3>
    <div class="p-3 border border-dark rounded bg-light">
      
      <h4>List Example</h4>
      <ul>
          <li>HTML</li>
          <li>CSS</li>
          <li>JavaScript</li>
      </ul>

      <h4>Table Example</h4>
      <table class="table table-bordered table-sm" style="width: 300px;">
          <thead>
              <tr>
                  <th>Name</th>
                  <th>Score</th>
              </tr>
          </thead>
          <tbody>
              <tr>
                  <td>Alex</td>
                  <td>95%</td>
              </tr>
          </tbody>
      </table>
      
      <h4 class="mt-4">Form Example</h4>
      <form onsubmit="return false;" class="border p-3 bg-white">
          <label for="username">Username:</label>
          <input type="text" id="username_output" name="username_output"><br><br>
          
          <label for="email">Email:</label>
          <input type="email" id="email_output" name="email_output"><br><br>
          
          <input type="submit" value="Register">
      </form>
      
    </div>
    <hr>
    <h3>Key Reminders</h3>
    <ul>
      <li>List items (<code>&lt;li&gt;</code>) must always be inside a list container (<code>&lt;ul&gt;</code> or <code>&lt;ol&gt;</code>).</li>
      <li>Tables require rows (<code>&lt;tr&gt;</code>) to contain cells (<code>&lt;td&gt;</code> or <code>&lt;th&gt;</code>).</li>
      <li>Form inputs should always have a <code>name</code> attribute so the data can be collected by the server.</li>
    </ul>

    <div class="text-center mt-4">
      <a href="lesson3.php" class="btn btn-homepage btn-secondary me-2">Previous Lesson</a>
      <a href="lesson5.php" class="btn btn-next btn-primary me-2">Next Lesson</a>
      <a href="quiz4.php" class="btn btn-quiz btn-warning me-2">Go to Quiz</a>
      <a href="download.php?file=lesson4.php" class="btn btn-download">Download Lesson</a>
    </div>

  </div>
</section>

<?php include('includes/footer.php'); ?>