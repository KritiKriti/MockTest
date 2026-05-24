<?php
include 'db.php';

$subject_id = $_GET['subject_id'];

$sql = "SELECT id, question_text, correct_option, 
               option_1, option_2, option_3, option_4 
        FROM questions 
        WHERE subject_id = ? 
        ORDER BY RAND() 
        LIMIT 10";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $subject_id);
$stmt->execute();
$result = $stmt->get_result();

$quiz_data = [];
while ($row = $result->fetch_assoc()) {
    $quiz_data[] = [
        'id' => $row['id'],
        'question' => $row['question_text'],
        'options' => [$row['option_1'], $row['option_2'], $row['option_3'], $row['option_4']],
        'correct_option' => $row['correct_option']
    ];
}

echo json_encode($quiz_data);
$stmt->close();
$conn->close();
?>
