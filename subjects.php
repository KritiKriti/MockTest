<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$result = $conn->query("SELECT * FROM subjects");

while ($row = $result->fetch_assoc()) {
    echo "<a href='quiz.php?subject_id=" . $row['id'] . "'>" . $row['subject_name'] . "</a><br>";
}
?>
