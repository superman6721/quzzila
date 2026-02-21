const questionAndAnswer = document.getElementById('questionAndAnswer');
const nextBtn = document.getElementById("nextBtn");

let quizes = [];
let quizIndex = 0;
let count = 1;
let score = 0;
let totalScore = 0;

// Load questions from server
async function loadQuestions() {
    const res = await fetch('getQuestion.php');
    const data = await res.json();
    quizes = data;
}

// Speak question
function speakQuestion(text) {
    const speech = new SpeechSynthesisUtterance(text);
    speech.lang = "en-US";
    speech.rate = 1;
    speech.pitch = 1;
    speech.volume = 1;
    window.speechSynthesis.speak(speech);
}

// Show current question
function showQuestion() {
    questionAndAnswer.innerHTML = "";
    const choices = JSON.parse(quizes[quizIndex].choices);
    let choicesBox = choices.map(c => 
        `<button class="choice border rounded text-center fs-6 align-content-center d-block">${c}</button>`
    ).join('');

    questionAndAnswer.innerHTML = `
        <div class="question m-3 fs-5">
            ${count}. ${quizes[quizIndex].question} 
            <button id="speakBtn" class='btn border'><i class="fa-solid fa-volume-high"></i></button>
        </div>
        <div class="choicesBox m-4 row">
            ${choicesBox}
        </div>
    `;

    // Add event for speak button
    document.getElementById("speakBtn").addEventListener("click", () => {
        speakQuestion(quizes[quizIndex].question);
    });

    // Add events for choices
    const choiceBtns = document.getElementsByClassName('choice');
    Array.from(choiceBtns).forEach(btn => {
        btn.disabled = false; // Reset disabled
        btn.classList.remove('correct', 'incorrect'); // Remove old classes
        btn.onclick = () => handleChoice(btn);
    });
}

// Handle choice selection
function handleChoice(btn) {
    nextBtn.style.display = 'block';
    if (btn.textContent === quizes[quizIndex].answer) score++;

    const choiceBtns = document.getElementsByClassName('choice');
    Array.from(choiceBtns).forEach(c => {
        c.disabled = true;
        if (c.textContent === quizes[quizIndex].answer) {
            c.classList.add("correct");
        } else {
            c.classList.add("incorrect");
        }
    });
}

// Handle next button click
nextBtn.addEventListener("click", () => {
    window.speechSynthesis.cancel();
    nextBtn.style.display = 'none';

    quizIndex++;
    count++;

    if (quizIndex < quizes.length) {
        showQuestion();
    } else {
        showScore();
        sentData(totalScore);
    }
});

// Show score at the end
function showScore() {
    totalScore += score;
    questionAndAnswer.innerHTML = `
        <div>
            <div class="text fs-3 text-center my-4">Your score is ${score} out of ${quizes.length}.</div>
            <div class="totalScore fs-4 text-center my-4">Total Score - ${totalScore}</div>
            <div class="d-flex justify-content-around my-4">
                <button class="btn btn-primary w-25" id="playAgain">Play Again</button>
                <button class="btn btn-primary w-25"><a href="home.php">Home</a></button>
            </div>
        </div>
    `;
}

// Restart quiz
async function restartQuiz() {
    score = 0;
    quizIndex = 0;
    count = 1;
    nextBtn.style.display = 'none';
    questionAndAnswer.innerHTML = "";
    await loadQuestions();
    showQuestion();
}

// Delegate Play Again button click
document.addEventListener("click", (e) => {
    if (e.target && e.target.id === "playAgain") {
        restartQuiz();
    }
});

// Send score to server
async function sentData(ts) {
    const response = await fetch('score.php', {
        method: "POST",
        headers: {"Content-Type": "application/json; charset=utf-8"},
        body: JSON.stringify({ts: ts, name: 'user'})
    });
    const text = await response.text();
    console.log(text);
}

// Initial load
async function initQuiz() {
    await loadQuestions();
    showQuestion();
}

initQuiz();