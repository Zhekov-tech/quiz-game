window.addEventListener("unload", () => {
    navigator.sendBeacon("logout.php");
});

document.addEventListener("DOMContentLoaded", () => {
    const divineSection = document.getElementById("divine-section");
    const quizSection = document.getElementById("quiz-section");
    const letterBoxes = document.querySelectorAll(".letter-box");
    const divineNextButton = document.getElementById("divine-next-button");
    const questionText = document.getElementById("question-text");
    const answerOptions = document.getElementById("answer-options");
    const nextButton = document.getElementById("next-button");
    
    let currentQuestionIndex = 0;
    let questions = [];
    let answer = "DIVINE".split("");

    function changeBackground(image) {
        document.body.style.backgroundImage = `url('${image}')`;
    }

    changeBackground("divine_background.jpg");

    function checkDivineAnswer() {
        let correct = true;
        letterBoxes.forEach((box, i) => {
            let val = box.value.toUpperCase();
            if (val === answer[i]) {
                box.classList.add("correct");
            } else {
                box.classList.remove("correct");
                correct = false;
            }
        });
        divineNextButton.classList.toggle("hidden", !correct);
    }

    function moveToNext(input, index) {
        if (input.value.length === 1 && index < letterBoxes.length - 1) {
            letterBoxes[index + 1].focus();
        }
        checkDivineAnswer();
    }

    function handleBackspace(event, index) {
        if (event.key === "Backspace" && index > 0 && letterBoxes[index].value === "") {
            letterBoxes[index - 1].focus();
        }
    }

    letterBoxes.forEach((box, index) => {
        box.addEventListener("input", () => moveToNext(box, index));
        box.addEventListener("keydown", (e) => handleBackspace(e, index));
    });

    divineNextButton.addEventListener("click", () => {
        divineSection.classList.add("hidden");
        quizSection.classList.remove("hidden");
        currentQuestionIndex = 0;
        fetchQuestions();
    });

    function fetchQuestions() {
        fetch("get_questions.php")
            .then(response => response.json())
            .then(data => {
                questions = data;
                currentQuestionIndex = 0;
                displayQuestion();
            })
            .catch(error => console.error("Error fetching questions:", error));
    }

    function displayQuestion() {
        if (currentQuestionIndex >= questions.length) {
            quizSection.innerHTML = "<h2>Quiz voltooid! Goed gedaan!</h2>";
            return;
        }

        let question = questions[currentQuestionIndex];
        questionText.textContent = question.question_text;
        answerOptions.innerHTML = "";
        
        changeBackground(question.background || "background1.jpg");

        [question.option_1, question.option_2, question.option_3, question.option_4].forEach((option, index) => {
            let button = document.createElement("button");
            button.textContent = option;
            button.classList.add("button");
            button.addEventListener("click", () => checkAnswer(index + 1, question.correct_option));
            answerOptions.appendChild(button);
        });
    }

    function checkAnswer(selected, correct) {
        if (selected == correct) {
            nextButton.classList.remove("hidden");
        } else {
            alert("Fout! Probeer opnieuw.");
        }
    }

    nextButton.addEventListener("click", () => {
        currentQuestionIndex++;
        nextButton.classList.add("hidden");
        displayQuestion();
    });
});
