<?php
// Include the database connection file
include 'db.php';

// Fetch questions for Math (subject ID 1)
$sql = "SELECT * FROM questions WHERE subject_id =6";
$result = $conn->query($sql);

// Store questions and answers in an array
$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Web Technology Quiz</title>
    <link rel="stylesheet" href="test.css" />
</head>
<body>
    <div class="quiz-container">
        <h1>Web Technology Quiz</h1>

        <!-- Question Area -->
        <div class="quiz" id="quiz">
            <?php foreach ($questions as $index => $question): ?>
            <div class="question" id="question-<?= $index ?>" style="display: none;">
                <h2 class="question-text"><?= $question['question_text'] ?></h2>
                <button class="answer" onclick="selectAnswer(this, <?= $index ?>, '<?= trim(strtolower($question['correct_option'])) ?>')">
                    <?= trim($question['option_1']) ?>
                </button>
                <button class="answer" onclick="selectAnswer(this, <?= $index ?>, '<?= trim(strtolower($question['correct_option'])) ?>')">
                    <?= trim($question['option_2']) ?>
                </button>
                <button class="answer" onclick="selectAnswer(this, <?= $index ?>, '<?= trim(strtolower($question['correct_option'])) ?>')">
                    <?= trim($question['option_3']) ?>
                </button>
                <button class="answer" onclick="selectAnswer(this, <?= $index ?>, '<?= trim(strtolower($question['correct_option'])) ?>')">
                    <?= trim($question['option_4']) ?>
                </button>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Next Button -->
        <button class="btn" id="nextBtn" onclick="nextQuestion()" disabled>Next</button>
    </div>

    <!-- Results Area (Hidden Initially) -->
    <div class="result" id="result" style="display: none; text-align: center;">
        <h2>Your Results</h2>
        <p id="score">Your score is: 0</p>
        <button onclick="restartQuiz()">Restart Quiz</button>
        <button onclick="exitQuiz()">Exit Quiz</button>
    </div>

    <script>
        let currentQuestionIndex = 0;
        let score = 0;
        const totalQuestions = <?= count($questions) ?>;
        let selectedAnswers = new Array(totalQuestions).fill(null);

        function loadQuestion() {
            document.querySelectorAll('.question').forEach((el, index) => {
                el.style.display = index === currentQuestionIndex ? 'block' : 'none';
            });
            document.getElementById('nextBtn').disabled = true;
        }

        function selectAnswer(button, index, correctAnswer) {
            const selectedAnswer = button.textContent.trim().toLowerCase();
            correctAnswer = correctAnswer.trim().toLowerCase();

            if (selectedAnswer === correctAnswer) {
                score++;
                button.style.backgroundColor = 'green';
            } else {
                button.style.backgroundColor = 'red';
            }

            document.querySelectorAll(`#question-${index} .answer`).forEach(btn => btn.disabled = true);
            selectedAnswers[index] = selectedAnswer;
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
            document.querySelector('.quiz-container').style.display = 'none'; // Hide only quiz, not the entire page
            document.querySelector('#result').style.display = 'block'; // Show result
            document.getElementById('score').textContent = `Your score is ${score} out of ${totalQuestions}`;
        }

        function restartQuiz() {
            currentQuestionIndex = 0;
            score = 0;
            selectedAnswers.fill(null);
            document.querySelectorAll('.answer').forEach(btn => {
                btn.disabled = false;
                btn.style.backgroundColor = '';
            });
            document.getElementById('result').style.display = 'none';
            document.querySelector('.quiz-container').style.display = 'block';
            loadQuestion();
        }

        function exitQuiz() {
            window.location.href = 'quiz.html'; // Change this to any other exit page if needed
        }

        loadQuestion();
    </script>
</body>
</html>
