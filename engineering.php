<?php
// Include the database connection
include 'db.php';

// Get subject_id from the URL, default to 7 (Engineering)
$subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 7;

// Fetch all questions for the selected subject in a random order
$sql = "SELECT * FROM questions WHERE subject_id = $subject_id ORDER BY RAND()";
$result = $conn->query($sql);

$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}

// Encode questions to JSON for JavaScript
$questions_json = json_encode($questions);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engineering Quiz</title>
    <link rel="stylesheet" href="test.css">
</head>
<body>
    <div class="quiz-container">
        <h1>Engineering Quiz</h1>
        <div class="quiz" id="quiz"></div>
        <button class="btn" id="nextBtn" onclick="nextQuestion()" disabled>Next</button>
    </div>

    <div class="result" id="result" style="display: none; text-align: center;">
        <h2>Your Results</h2>
        <p id="score">Your score is: 0</p>
        <button onclick="restartQuiz()">Restart Quiz</button>
        <button onclick="exitQuiz()">Exit Quiz</button>
    </div>

    <script>
        let allQuestions = <?= $questions_json ?>;
        let questionLimit = 5; // Change this to display more or fewer questions

        // Shuffle the questions randomly and select 'questionLimit' number of questions
        let selectedQuestions = allQuestions.sort(() => Math.random() - 0.5).slice(0, questionLimit);

        let currentQuestionIndex = 0;
        let score = 0;
        let totalQuestions = selectedQuestions.length;

        function loadQuestion() {
            const quizDiv = document.getElementById('quiz');
            quizDiv.innerHTML = '';

            let question = selectedQuestions[currentQuestionIndex];
            let questionHTML = `
                <div class="question">
                    <h2 class="question-text">${question.question_text}</h2>
                    <button class="answer" onclick="selectAnswer(this, '${question.correct_option}')">${question.option_1}</button>
                    <button class="answer" onclick="selectAnswer(this, '${question.correct_option}')">${question.option_2}</button>
                    <button class="answer" onclick="selectAnswer(this, '${question.correct_option}')">${question.option_3}</button>
                    <button class="answer" onclick="selectAnswer(this, '${question.correct_option}')">${question.option_4}</button>
                </div>
            `;
            quizDiv.innerHTML = questionHTML;

            document.getElementById('nextBtn').disabled = true;
        }

        function selectAnswer(button, correctAnswer) {
            const selectedAnswer = button.textContent.trim();

            if (selectedAnswer === correctAnswer.trim()) {
                score++;
                button.style.backgroundColor = 'green';
            } else {
                button.style.backgroundColor = 'red';
            }

            document.querySelectorAll('.answer').forEach(btn => btn.disabled = true);
            document.getElementById('nextBtn').disabled = false;
        }

        function nextQuestion() {
            if (currentQuestionIndex < totalQuestions - 1) {
                currentQuestionIndex++;
                loadQuestion();
            } else {
                showResult();
            }
        }

        function showResult() {
            document.querySelector('.quiz-container').style.display = 'none';
            document.querySelector('#result').style.display = 'block';
            document.getElementById('score').textContent = `Your score is ${score} out of ${totalQuestions}`;
        }

        function restartQuiz() {
            location.reload();
        }

        function exitQuiz() {
            window.location.href = 'index.php'; // Change this to your home page
        }

        loadQuestion();
    </script>
</body>
</html>
