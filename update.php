<?php
include('db.php');

// Fetch subjects for dropdown
$subjects_result = $conn->query("SELECT * FROM subjects");

// Fetch selected question details if question_id is set
if (isset($_GET['question_id'])) {
    $question_id = $_GET['question_id'];
    $question_result = $conn->query("SELECT * FROM questions WHERE id = $question_id");
    $question = $question_result->fetch_assoc();
}

// Handle question update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = $_POST['question_id'];
    $subject = $_POST['subject'];
    $question_text = $_POST['question_text'];
    $option_1 = $_POST['option_1'];
    $option_2 = $_POST['option_2'];
    $option_3 = $_POST['option_3'];
    $option_4 = $_POST['option_4'];
    $correct_option = $_POST['correct_option'];

    $update_sql = "UPDATE questions SET 
        subject_id = '$subject', 
        question_text = '$question_text', 
        option_1 = '$option_1', 
        option_2 = '$option_2', 
        option_3 = '$option_3', 
        option_4 = '$option_4', 
        correct_option = '$correct_option'
        WHERE id = $id";

    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Question updated successfully.');</script>";
    } else {
        echo "Error updating: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Question</title>
    <link rel="stylesheet" href="question.css">
</head>
<body>
    <h2>Update Question</h2>

    <!-- Subject dropdown -->
    <form method="GET" action="update.php">
        <label>Select Subject:</label>
        <select name="subject" onchange="this.form.submit()" required>
            <option value="">--Select Subject--</option>
            <?php while ($subject = $subjects_result->fetch_assoc()) { ?>
                <option value="<?= $subject['id']; ?>" <?= (isset($_GET['subject']) && $_GET['subject'] == $subject['id']) ? 'selected' : ''; ?>>
                    <?= $subject['subject_name']; ?>
                </option>
            <?php } ?>
        </select>
    </form>

    <?php
    if (isset($_GET['subject'])) {
        $subject_id = $_GET['subject'];
        $questions = $conn->query("SELECT * FROM questions WHERE subject_id = $subject_id");
        if ($questions->num_rows > 0) {
            echo "<form method='GET' action='update.php'>";
            echo "<label>Select Question:</label>";
            echo "<select name='question_id' onchange='this.form.submit()'>";
            echo "<option value=''>--Select Question--</option>";
            while ($row = $questions->fetch_assoc()) {
                echo "<option value='" . $row['id'] . "'>" . $row['question_text'] . "</option>";
            }
            echo "</select></form>";
        } else {
            echo "No questions for selected subject.";
        }
    }
    ?>

    <?php if (isset($question)) { ?>
        <form method="POST">
            <input type="hidden" name="question_id" value="<?= $question['id']; ?>">

            <label>Subject:</label>
            <select name="subject" required>
                <?php
                $subjects_result = $conn->query("SELECT * FROM subjects");
                while ($subject = $subjects_result->fetch_assoc()) {
                ?>
                    <option value="<?= $subject['id']; ?>" <?= ($question['subject_id'] == $subject['id']) ? 'selected' : ''; ?>>
                        <?= $subject['subject_name']; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Question:</label>
            <input type="text" name="question_text" value="<?= $question['question_text']; ?>" required>

            <label>Option 1:</label>
            <input type="text" name="option_1" value="<?= $question['option_1']; ?>" required>

            <label>Option 2:</label>
            <input type="text" name="option_2" value="<?= $question['option_2']; ?>" required>

            <label>Option 3:</label>
            <input type="text" name="option_3" value="<?= $question['option_3']; ?>" required>

            <label>Option 4:</label>
            <input type="text" name="option_4" value="<?= $question['option_4']; ?>" required>

            <label>Correct Answer:</label>
            <input type="text" name="correct_option" value="<?= $question['correct_option']; ?>" required>

            <input type="submit" name="update" value="Update Question">
        </form>
    <?php } ?>

</body>
</html>
