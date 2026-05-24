<?php
include 'db.php';
session_start();

// Check if the user is logged in, if not, redirect to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$subject_id = $_GET['subject_id'];
$questions = $conn->query("SELECT * FROM questions WHERE subject_id = $subject_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mock Test Application - Quiz</title>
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
                Welcome to the quiz section. Answer the questions below and submit your responses.
            </p>
        </div>
        <nav class="menu">
            <a href="home.html">Home</a>
            <a href="about.html">About</a>
            <a href="contact.html">Contact</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <section class="quiz-content">
            <h2>Quiz on Subject: <?= htmlspecialchars($subject_id) ?></h2>

            <form action="result.php" method="POST">
                <input type="hidden" name="subject_id" value="<?= $subject_id ?>">

                <?php while ($row = $questions->fetch_assoc()) : ?>
                    <p><?= $row['question_text'] ?></p>
                    <input type="radio" name="question_<?= $row['id'] ?>" value="A"> <?= $row['option_a'] ?><br>
                    <input type="radio" name="question_<?= $row['id'] ?>" value="B"> <?= $row['option_b'] ?><br>
                    <input type="radio" name="question_<?= $row['id'] ?>" value="C"> <?= $row['option_c'] ?><br>
                    <input type="radio" name="question_<?= $row['id'] ?>" value="D"> <?= $row['option_d'] ?><br>
                <?php endwhile; ?>

                <button type="submit">Submit Quiz</button>
            </form>
        </section>
    </main>
</body>
</html>
