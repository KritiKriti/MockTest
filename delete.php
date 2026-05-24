<?php
include('db.php');

// Fetch subjects
$subjects_result = $conn->query("SELECT * FROM subjects");

// Handle deletion
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM questions WHERE id = $id");
    echo "<script>alert('Question deleted successfully.'); window.location.href='delete.php?subject=".$_GET['subject']."';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Questions</title>
    <link rel="stylesheet" href="question.css">
</head>
<body>
    <h2>Delete Questions</h2>

    <!-- Subject selection -->
    <form method="GET" action="delete.php">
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

    <!-- Display questions of selected subject -->
    <?php
    if (isset($_GET['subject'])) {
        $subject_id = $_GET['subject'];
        $questions = $conn->query("SELECT * FROM questions WHERE subject_id = $subject_id");

        if ($questions->num_rows > 0) {
            echo "<h3>Questions under selected subject:</h3>";
            echo "<table>
                    <tr>
                        <th>Question</th>
                        <th>Action</th>
                    </tr>";
            while ($row = $questions->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['question_text']}</td>
                        <td><a href='delete.php?delete_id={$row['id']}&subject=$subject_id' onclick=\"return confirm('Are you sure you want to delete this question?');\">Delete</a></td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No questions found for the selected subject.</p>";
        }
    }
    ?>

</body>
</html>
