<?php
include('db.php');

// Fetch subjects for the dropdown
$subjects_sql = "SELECT * FROM subjects";
$subjects_result = $conn->query($subjects_sql);

// Insert question into the database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST['subject'];
    $question_text = $_POST['question_text'];
    $option_1 = $_POST['option_1'];
    $option_2 = $_POST['option_2'];
    $option_3 = $_POST['option_3'];
    $option_4 = $_POST['option_4'];
    $correct_option = $_POST['correct_option'];

    $sql = "INSERT INTO questions (subject_id, question_text, option_1, option_2, option_3, option_4, correct_option) 
            VALUES ('$subject', '$question_text', '$option_1', '$option_2', '$option_3', '$option_4', '$correct_option')";

    if ($conn->query($sql) === TRUE) {
        echo "New question added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Question</title>
    <link rel="stylesheet" href="question.css">
</head>
<body>
    <h2>Add New Question</h2>
    <form method="POST" action="add.php">
        Subject: 
        <select name="subject" required>
            <?php while ($subject = $subjects_result->fetch_assoc()) { ?>
                <option value="<?php echo $subject['id']; ?>"><?php echo $subject['subject_name']; ?></option>
            <?php } ?>
        </select><br><br>

        Question: <input type="text" name="question_text" required><br><br>
        Option 1: <input type="text" name="option_1" required><br><br>
        Option 2: <input type="text" name="option_2" required><br><br>
        Option 3: <input type="text" name="option_3" required><br><br>
        Option 4: <input type="text" name="option_4" required><br><br>
        Correct Answer: <input type="text" name="correct_option" required><br><br>

        <input type="submit" value="Add Question">
    </form>
</body>
</html>
