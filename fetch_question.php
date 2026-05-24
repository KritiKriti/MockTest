<?php
// Include the database connection file
include 'db.php';

// Check if a subject ID is provided
if (isset($_GET['subject_id'])) {
    $subject_id = intval($_GET['subject_id']); // Sanitize input

    // Fetch questions for the selected subject
    $sql = "SELECT * FROM questions WHERE subject_id = $subject_id ORDER BY RAND()";
    $result = $conn->query($sql);

    // Store questions and answers in an array
    $questions = [];
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }

    // Return JSON response
    echo json_encode($questions);
} else {
    echo json_encode(["error" => "No subject ID provided"]);
}
?>
