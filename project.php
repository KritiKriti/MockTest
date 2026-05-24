<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mock Test Application</title>
    <link rel="stylesheet" href="project.css" />
  </head>
  <body>
    <header>
      <div class="logo">
        <img src="logo.PNG" alt="Logo" />
      </div>
      <div class="top">
        <h1>Mock Test Application</h1>
        <p>
          Welcome to the world of quizzes! Take a mock test to assess and
          enhance your skills.
        </p>
      </div>
      <nav class="menu">
        <a href="home.html">Home</a>
        <a href="about.html">About</a>
        <a href="contact.html">Contact</a>
        <a href="register.html">Register</a>
        <a href="loginA.html">Admin</a>
      </nav>
    </header>

    <main>
      <section class="content">
        <h2>Welcome to the Mock Test Application</h2>
        <p>
          Start your journey to prepare for exams with our customized mock tests
          designed to help you succeed.
        </p>
        <div class="button">
          <?php
          session_start();
          if (!isset($_SESSION['user_id'])) {
              // If the user is not logged in, redirect them to login page
              echo '<a href="login.html" class="start-quiz">Start quiz now</a>';
          } else {
              // If the user is logged in, allow them to start the quiz
              echo '<a href="quiz.php" class="start-quiz">Start quiz now</a>';
          }
          ?>
        </div>
      </section>
    </main>
  </body>
</html>
