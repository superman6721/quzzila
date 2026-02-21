const questionAndAnswer = document.getElementById('questionAndAnswer');
const nextBtn = document.getElementById("nextBtn");

let quizes = [];
let quizIndex = 0;
let count = 1;
let score = 0;
let totalScore =0;

async function loadQuestions() {
    const res = await fetch('getQuestion.php');
    const data = await res.json();
    quizes = data;    
};

async function getTotalScore() {
    const response = await fetch('totalScore.php');
    const data = await response.json();
    const updateTotalScore = data[0]['HightestScore'];
    return updateTotalScore;
};

function showQuestion () {
    const choices = JSON.parse(quizes[quizIndex].choices);   
    let choiceBox = ''
    nextBtn.style.display = 'none';
    choices.forEach(c => {
        choiceBox += `<button class="choice border rounded text-center fs-6 align-content-center d-block ">${c}</button>`;
    });
    questionAndAnswer.innerHTML = `
                        <div class="question m-3 fs-5 mt-3"> ${count}.  
                            ${quizes[quizIndex].question}
                            <button id="speakBtn" class='btn border'><i class="fa-solid fa-volume-high"></i></button>
                        </div>
                        <div class="choicesBox m-4 row">
                            ${choiceBox}
                        </div>
                        `;

    const speakBtn = document.getElementById("speakBtn");
    const choiceBtns = document.getElementsByClassName("choice");

    speakBtn.addEventListener("click", () => {speakQuestion(quizes[quizIndex].question)});
    Array.from(choiceBtns).forEach(c => {
        c.disabled = false;
        c.classList.remove('correct', 'incorrect');
        c.addEventListener('click', () => {handleChoice(c)});
    });
};

function handleChoice (e) {
    e.disabled = true;

    if(e.textContent == quizes[quizIndex].answer) {
        score++;
        e.classList.add("correct");
    } else {
        e.classList.add("incorrect");
    }
    nextBtn.style.display = 'block';
    const choiceBtns = document.getElementsByClassName("choice");
    Array.from(choiceBtns).forEach( c => {
        if(c.textContent == quizes[quizIndex].answer) {
            c.classList.add("correct");
        };
     })
};

function speakQuestion (text) {
    const speech = new SpeechSynthesisUtterance(text);
    window.speechSynthesis.speak(speech);
};

function sentData(ts) {
    fetch('score.php', {
        method: "POST",
        headers: {
            "Content-Type": "application/json; charset=utf-8"
        },
        body: JSON.stringify({ts:ts})
    })
    // .then(res => res.text())
    // .then(e => {
    //     console.log(e);
    // })
    // .catch(err => console.error("Error sending data:", err));
};

nextBtn.addEventListener("click", () => {
        window.speechSynthesis.cancel();
    if (quizes.length-1 > quizIndex) {
        count++;
        quizIndex++;
        showQuestion();
    } else {

        restartQuiz();
    }
});

function restartQuiz () {
    totalScore += score;
    sentData(totalScore);
    nextBtn.style.display = 'none';
    const home = document.createElement("a");
    home.href = 'home.php';
    questionAndAnswer.innerHTML = `
        <div class="text-center">
            <div class="score fs-4">Your score is ${score} out of 10.</div>
            <div id='totalScore' class="totalScore fs-5">Total Score -</div>
            <div class="d-flex justify-content-around mt-4">
                <button class="btn btn-primary w-25" id="playAgain">Play Again</button>
                <button class="btn btn-primary w-25"><a href="home.php">Home</a></button>
            </div>
        </div>
    `;
    score =0;
    count = 1;
    quizIndex = 0;
    quizes = [];
    getTotalScore().then(score => {
        document.getElementById("totalScore").innerText = `Your Total Score is - ${score}`;
    })
    const playAgain = document.getElementById("playAgain");
    playAgain.addEventListener("click", () => { handelPlayAgain() });
};

function handelPlayAgain () {
    questionAndAnswer.innerHTML = '';
    totalScore = 0;
    startQuiz();
};

async function startQuiz() {
    await loadQuestions();
    showQuestion();
};

startQuiz();