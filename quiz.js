document.querySelector('.start-quiz').addEventListener('click', function() {
    /* let subjectId =  your selected subject's ID */;
     fetch(`fetch_quiz.php?subject_id=${subjectId}`)
         .then(response => response.json())
         .then(data => displayQuiz(data));
 });
 
 function displayQuiz(data) {
     // Generate quiz layout based on fetched data
 }
 document.querySelector('.start-quiz').addEventListener('click', function() {
    let subjectId = 1; // Replace with selected subject ID
    fetch(`fetch_quiz.php?subject_id=${subjectId}`)
        .then(response => response.json())
        .then(data => displayQuiz(data));
});

function displayQuiz(data) {
    let quizContainer = document.querySelector('.quiz');
    quizContainer.innerHTML = '';

    data.forEach((q, index) => {
        let questionHTML = `
            <h2 class="question">${q.question}</h2>
            ${q.options.map((option, i) => `
                <button class="answer" data-correct="${i == q.correct_option ? 'true' : 'false'}">${option}</button>
            `).join('')}
        `;
        quizContainer.innerHTML += questionHTML;
    });

    document.querySelectorAll('.answer').forEach(button => {
        button.addEventListener('click', function() {
            if (this.getAttribute('data-correct') === 'true') {
                this.style.backgroundColor = 'green';
            } else {
                this.style.backgroundColor = 'red';
            }
        });
    });
}
