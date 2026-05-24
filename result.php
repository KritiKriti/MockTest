<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$subject_id = $_POST['subject_id'];
$user_id = $_SESSION['user_id'];
$total_questions = count($_POST) - 1;
$score = 0;

foreach ($_POST as $key => $value) {
    if (strpos($key, "question_") !== false) {
        $question_id = str_replace("question_", "", $key);
        $result = $conn->query("SELECT correct_answer FROM questions WHERE id = $question_id");
        $correct_answer = $result->fetch_assoc()['correct_answer'];
        if ($value == $correct_answer) {
            $score++;
        }
    }
}

$conn->query("INSERT INTO quiz_results (user_id, subject_id, score, total_questions) VALUES ($user_id, $subject_id, $score, $total_questions)");

echo "You scored $score out of $total_questions.";
?>
