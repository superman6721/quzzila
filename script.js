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
}

// loadQuestions();

function speakQuestion (text) {
    const speech = new SpeechSynthesisUtterance(text);
    speech.lang = "en-US";     // Language
    speech.rate = 1;           // Speed (0.1 – 10)
    speech.pitch = 1;          // Pitch (0 – 2)
    speech.volume = 1;         // Volume (0 – 1)

    window.speechSynthesis.speak(speech);
}

function showQuestion () {
    let choices = JSON.parse(quizes[quizIndex].choices);
    let choicesBox = '';
    choices.forEach((c)=> {
        choicesBox += `<button class="choice border rounded text-center fs-6 align-content-center d-block">${c}</button>`
    });

    questionAndAnswer.innerHTML = `
                <div class="question m-3 fs-5 ">${count}. ${quizes[quizIndex].question} <button id="speakBtn" class='btn border'><i class="fa-solid fa-volume-high"></i></button></div>
                <div class="choicesBox m-4 row">
                    ${choicesBox}
                </div>
    `;
    
}

function choiceAnswer () {
    const speakBtn = document.getElementById("speakBtn");
    speakBtn.addEventListener("click", () => {
        speakQuestion(quizes[quizIndex].question);
    })

    let choice = document.getElementsByClassName('choice'); 
    Array.from(choice).forEach((c) => {
    c.addEventListener("click", () => {
    nextBtn.style.display = 'block';
        if(c.textContent== quizes[quizIndex].answer) {
            score++;
        }
        Array.from(choice).forEach((e) => {
            e.disabled = true;
            if(e.textContent == quizes[quizIndex].answer) {
                e.classList.add("correct");
            } else {
                e.classList.add("incorrect");
            }
        });
    });
})
}

function showScore () {
    totalScore += score;
    const scoreText = `
        <div class="">
            <div class="text fs-3 text-center my-4">Your scole is ${score} out of 10.</div>
            <div class="totalScore fs-4 text-center my-4">Total Score - ${totalScore}</div>
            <div class="d-flex justify-content-around my-4">
                <button class="btn btn-primary w-25" id='playAgain'>Play Again.</button>
                <button class="btn btn-primary w-25"><a href="home.php">Home</a></button>
            </div>
        </div>
    `;
    questionAndAnswer.innerHTML = scoreText;
    score = 0;
    quizIndex = 0;
    count=1;
};


nextBtn.addEventListener("click", () => {
    window.speechSynthesis.cancel();
    nextBtn.style.display = 'none';
    if(quizes.length-1 > quizIndex ) {
        quizIndex++;
        count++;
        showQuestion();
        choiceAnswer();
    } else {
        showScore();
        sentData(totalScore);
        const playAgain = document.getElementById("playAgain");
        playAgain.addEventListener('click', () => {
            loadQuestions();
            showQuestion();
            choiceAnswer();
        })
        // console.log(score);
    }
})

async function sentData(ts) {
    const response = await fetch('score.php', {
        'method' :"POST",
        'headers': {"Content-Type": "application/json; charset=utf-8"},
        'body' : JSON.stringify({ts: ts, name: 'user'})
    })
    const text = await response.text();
    console.log(text);
}
async function load () {
    await loadQuestions();
    await showQuestion();
    await choiceAnswer();

    // await choiceAnswer();
}
load();


