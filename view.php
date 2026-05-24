<?php
include('db.php');

// Fetch all questions
$sql = "SELECT q.id, q.question_text, s.subject_name FROM questions q JOIN subjects s ON q.subject_id = s.id";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Questions</title>
    <link rel="stylesheet" href="question.css">
</head>
<body>
    <h2>View Questions</h2>
    <table>
        <tr>
            <th>Question</th>
            <th>Subject</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['question_text']; ?></td>
                <td><?php echo $row['subject_name']; ?></td>
                <td>
                    <a href="update.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                    <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
