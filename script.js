// State
let currentQuestions = [];
let currentQuestionIndex = 0;
let userAnswers = []; // { question, selected, correct, isCorrect, timeSpent }
let score = 0;
let timerInterval;
let timeLeft = 15;
let questionStartTime;
let warningCount = 2; // Security Warning limit
let isQuizActive = false;

// DOM Elements
const sections = {
    landing: document.getElementById('landing-page'),
    quiz: document.getElementById('quiz-page'),
    result: document.getElementById('result-page')
};

const categorySelect = document.getElementById('category-select');
const difficultySelect = document.getElementById('difficulty-select');
const startBtn = document.getElementById('start-btn');
const nextBtn = document.getElementById('next-btn');
const restartBtn = document.getElementById('restart-btn');
const reviewBtn = document.getElementById('review-btn');

const questionText = document.getElementById('question-text');
const optionsContainer = document.getElementById('options-container');
const timerDisplay = document.getElementById('timer');
const currentQNum = document.getElementById('current-question-num');
const totalQNum = document.getElementById('total-questions-num');

// Security Modal Elements
const warningModal = document.getElementById('warning-modal');
const warningCountSpan = document.getElementById('warning-count');
const closeModalBtn = document.getElementById('close-modal-btn');

// Event Listeners
startBtn.addEventListener('click', startQuiz);
nextBtn.addEventListener('click', nextQuestion);
restartBtn.addEventListener('click', () => location.reload());
reviewBtn.addEventListener('click', toggleReview);
closeModalBtn.addEventListener('click', () => {
    warningModal.classList.add('hidden');
});

// Security: Tab Switch Detection
document.addEventListener("visibilitychange", () => {
    if (document.hidden && isQuizActive) {
        handleSecurityViolation();
    }
});

function handleSecurityViolation() {
    warningCount--;
    warningCountSpan.innerText = warningCount;
    warningModal.classList.remove('hidden');

    if (warningCount < 0) {
        // Force Submit
        alert("Security Violation: You have switched tabs too many times. The quiz will now auto-submit.");
        warningModal.classList.add('hidden');
        finishQuiz();
    }
}

// Logic
function startQuiz() {
    const category = categorySelect.value;
    const difficulty = difficultySelect.value;

    // Filter Questions
    currentQuestions = questionsDB.filter(q => {
        const catMatch = category === 'any' || q.category === category;
        const diffMatch = difficulty === 'any' || q.difficulty === difficulty;
        return catMatch && diffMatch;
    });

    if (currentQuestions.length === 0) {
        alert("No questions found for this selection. Please try another.");
        return;
    }

    // Shuffle Questions
    currentQuestions.sort(() => Math.random() - 0.5);

    // Limit: 10 for 'Any' difficulty, 5 for specific difficulty
    const limit = (difficulty === 'any') ? 10 : 5;

    if (currentQuestions.length > limit) currentQuestions = currentQuestions.slice(0, limit);

    currentQuestionIndex = 0;
    userAnswers = [];
    score = 0;
    warningCount = 2;
    isQuizActive = true;

    switchSection('quiz');
    loadQuestion();
}

function switchSection(id) {
    Object.values(sections).forEach(sec => sec.classList.add('hidden'));
    sections[id].classList.remove('hidden');
}

function loadQuestion() {
    const q = currentQuestions[currentQuestionIndex];
    questionText.innerText = q.question;
    optionsContainer.innerHTML = '';

    currentQNum.innerText = currentQuestionIndex + 1;
    totalQNum.innerText = currentQuestions.length;
    nextBtn.disabled = true;
    nextBtn.innerText = currentQuestionIndex === currentQuestions.length - 1 ? "Submit Quiz" : "Next Question";

    q.options.forEach((opt, index) => {
        const btn = document.createElement('button');
        btn.classList.add('option-btn');
        btn.innerText = opt;
        btn.dataset.index = index;
        btn.onclick = () => selectAnswer(index, btn);
        optionsContainer.appendChild(btn);
    });

    startTimer();
    questionStartTime = Date.now();
}

function startTimer() {
    clearInterval(timerInterval);
    timeLeft = 15;
    timerDisplay.innerText = timeLeft;

    timerInterval = setInterval(() => {
        timeLeft--;
        timerDisplay.innerText = timeLeft;

        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            timeIsUp();
        }
    }, 1000);
}

function selectAnswer(index, btn) {
    if (!nextBtn.disabled && nextBtn.innerText !== 'Next Question' && nextBtn.innerText !== 'Submit Quiz') return;

    // Visual feedback
    const buttons = optionsContainer.querySelectorAll('.option-btn');
    buttons.forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');

    nextBtn.disabled = false;
}

function timeIsUp() {
    const selectedBtn = optionsContainer.querySelector('.selected');
    if (selectedBtn) {
        nextQuestion();
    } else {
        recordAnswer(null); // null means no selection
        proceedToNextOrFinish();
    }
}

function nextQuestion() {
    clearInterval(timerInterval);

    const selectedBtn = optionsContainer.querySelector('.selected');
    const selectedIndex = selectedBtn ? parseInt(selectedBtn.dataset.index) : null;

    recordAnswer(selectedIndex);
    proceedToNextOrFinish();
}

function proceedToNextOrFinish() {
    if (currentQuestionIndex < currentQuestions.length - 1) {
        currentQuestionIndex++;
        loadQuestion();
    } else {
        finishQuiz();
    }
}

function recordAnswer(selectedIndex) {
    const q = currentQuestions[currentQuestionIndex];
    const isCorrect = selectedIndex === q.answer;
    const timeSpent = (Date.now() - questionStartTime) / 1000;

    if (isCorrect) score++;

    userAnswers.push({
        question: q.question,
        selected: selectedIndex,
        selectedText: selectedIndex !== null ? q.options[selectedIndex] : "Time Expired",
        correct: q.answer,
        correctText: q.options[q.answer],
        isCorrect: isCorrect,
        timeSpent: timeSpent
    });
}

function finishQuiz() {
    isQuizActive = false;
    showResults();
}

function showResults() {
    switchSection('result');

    const total = currentQuestions.length;
    document.getElementById('score-text').innerText = `${score} / ${total}`;
    document.getElementById('score-percentage').innerText = `${Math.round((score / total) * 100)}%`;

    // Determine message
    let msg = "";
    if (score === total) msg = "🏆 Perfect Score! You're a Master!";
    else if (score > total * 0.7) msg = "🎉 Great Job! Keep it up!";
    else if (score > total * 0.4) msg = "👍 Good Effort! Try again.";
    else msg = "📚 Keep practicing! You can do it.";

    document.getElementById('performance-msg').innerText = msg;

    renderCharts();
}

function renderCharts() {
    // Destroy previous instance if exists to avoid glitch
    if (window.myScoreChart) window.myScoreChart.destroy();
    if (window.myTimeChart) window.myTimeChart.destroy();

    const ctxScore = document.getElementById('scoreChart').getContext('2d');
    const ctxTime = document.getElementById('timeChart').getContext('2d');

    // Pie Chart
    window.myScoreChart = new Chart(ctxScore, {
        type: 'doughnut',
        data: {
            labels: ['Correct', 'Incorrect'],
            datasets: [{
                data: [score, currentQuestions.length - score],
                backgroundColor: ['#4CAF50', '#FF5252'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { color: 'white' } },
                title: { display: true, text: 'Accuracy', color: 'white' }
            }
        }
    });

    // Bar Chart
    window.myTimeChart = new Chart(ctxTime, {
        type: 'bar',
        data: {
            labels: userAnswers.map((_, i) => `Q${i + 1}`),
            datasets: [{
                label: 'Time (s)',
                data: userAnswers.map(a => a.timeSpent),
                backgroundColor: '#6C5DD3',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.1)' }, ticks: { color: 'white' } },
                x: { ticks: { color: 'white' } }
            },
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Time per Question', color: 'white' }
            }
        }
    });
}

// Review Mode
function toggleReview() {
    const container = document.getElementById('review-container');
    const list = document.getElementById('review-list');

    if (container.classList.contains('hidden')) {
        // Show Review
        container.classList.remove('hidden');
        renderReviewList(list);
        reviewBtn.innerText = "Hide Review";
    } else {
        // Hide Review
        container.classList.add('hidden');
        reviewBtn.innerText = "Review Answers";
    }
}

function renderReviewList(container) {
    container.innerHTML = '';

    userAnswers.forEach((ans, index) => {
        const item = document.createElement('div');
        item.classList.add('review-item');
        item.classList.add(ans.isCorrect ? 'correct' : 'wrong');

        item.innerHTML = `
            <span class="review-q">Q${index + 1}: ${ans.question}</span>
            <span class="review-ans">Your Answer: <span style="color: ${ans.isCorrect ? '#4CAF50' : '#FF5252'}">${ans.selectedText}</span></span>
            ${!ans.isCorrect ? `<span class="review-ans">Correct Answer: <span style="color: #4CAF50">${ans.correctText}</span></span>` : ''}
            <span class="review-ans" style="margin-top:5px; font-size:0.8rem">Time: ${ans.timeSpent.toFixed(1)}s</span>
        `;
        container.appendChild(item);
    });
}
