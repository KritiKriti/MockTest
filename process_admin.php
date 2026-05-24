<?php
include 'db.php';

if (isset($_POST['add_question'])) {
    $subject_id = $_POST['subject_id'];
    $question = $_POST['question'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $correct_answer = $_POST['correct_answer'];

    $stmt = $conn->prepare("INSERT INTO questions (subject_id, question, option1, option2, option3, option4, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $subject_id, $question, $option1, $option2, $option3, $option4, $correct_answer);

    if ($stmt->execute()) {
        header("Location: admin.php?status=success");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
