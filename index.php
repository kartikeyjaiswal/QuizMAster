<?php
// Define Questions Array in PHP
// Total: 30 Questions (10 Easy, 10 Medium, 10 Hard)
$questions = [
    // --- EASY (10 Questions) ---
    ["category" => "General Knowledge", "difficulty" => "Easy", "question" => "What is the capital of France?", "options" => ["London", "Berlin", "Paris", "Madrid"], "answer" => 2],
    ["category" => "Science", "difficulty" => "Easy", "question" => "Which direction does the sun rise?", "options" => ["West", "North", "South", "East"], "answer" => 3],
    ["category" => "Math", "difficulty" => "Easy", "question" => "What is 2 + 2?", "options" => ["3", "4", "5", "6"], "answer" => 1],
    ["category" => "General Knowledge", "difficulty" => "Easy", "question" => "Which fruit is yellow?", "options" => ["Apple", "Banana", "Grape", "Berry"], "answer" => 1],
    ["category" => "General Knowledge", "difficulty" => "Easy", "question" => "How many days in a week?", "options" => ["5", "6", "7", "8"], "answer" => 2],
    // New 5 Easy
    ["category" => "General Knowledge", "difficulty" => "Easy", "question" => "What color is the sky?", "options" => ["Blue", "Green", "Red", "Yellow"], "answer" => 0],
    ["category" => "Science", "difficulty" => "Easy", "question" => "Do fish live in water?", "options" => ["No", "Yes", "Sometimes", "Only on Sundays"], "answer" => 1],
    ["category" => "Math", "difficulty" => "Easy", "question" => "How many fingers on one hand?", "options" => ["4", "5", "6", "10"], "answer" => 1],
    ["category" => "General Knowledge", "difficulty" => "Easy", "question" => "Which animal barks?", "options" => ["Cat", "Dog", "Bird", "Fish"], "answer" => 1],
    ["category" => "Science", "difficulty" => "Easy", "question" => "Is fire hot or cold?", "options" => ["Cold", "Hot", "Lukewarm", "Freezing"], "answer" => 1],

    // --- MEDIUM (10 Questions) ---
    ["category" => "Science", "difficulty" => "Medium", "question" => "Which planet is known as the Red Planet?", "options" => ["Earth", "Mars", "Jupiter", "Venus"], "answer" => 1],
    ["category" => "Science", "difficulty" => "Medium", "question" => "What is the chemical symbol for Gold?", "options" => ["Au", "Ag", "Fe", "Cu"], "answer" => 0],
    ["category" => "General Knowledge", "difficulty" => "Medium", "question" => "What is the largest ocean?", "options" => ["Atlantic", "Indian", "Arctic", "Pacific"], "answer" => 3],
    ["category" => "Math", "difficulty" => "Medium", "question" => "What is 12 x 12?", "options" => ["124", "144", "136", "100"], "answer" => 1],
    ["category" => "General Knowledge", "difficulty" => "Medium", "question" => "Who painted the Mona Lisa?", "options" => ["Picasso", "Van Gogh", "Da Vinci", "Rembrandt"], "answer" => 2],
    // New 5 Medium
    ["category" => "Science", "difficulty" => "Medium", "question" => "What gas do plants absorb?", "options" => ["Oxygen", "Carbon Dioxide", "Nitrogen", "Helium"], "answer" => 1],
    ["category" => "General Knowledge", "difficulty" => "Medium", "question" => "Capital of Japan?", "options" => ["Seoul", "Beijing", "Tokyo", "Bangkok"], "answer" => 2],
    ["category" => "Math", "difficulty" => "Medium", "question" => "What is 50% of 200?", "options" => ["50", "100", "150", "200"], "answer" => 1],
    ["category" => "Science", "difficulty" => "Medium", "question" => "Boiling point of water?", "options" => ["50C", "90C", "100C", "120C"], "answer" => 2],
    ["category" => "General Knowledge", "difficulty" => "Medium", "question" => "Currency of the UK?", "options" => ["Dollar", "Euro", "Pound", "Yen"], "answer" => 2],

    // --- HARD (10 Questions) ---
    ["category" => "Science", "difficulty" => "Hard", "question" => "What is the speed of light (approx)?", "options" => ["300,000 km/s", "150,000 km/s", "1,000 km/s", "Unknown"], "answer" => 0],
    ["category" => "Math", "difficulty" => "Hard", "question" => "What is the square root of 144?", "options" => ["10", "11", "12", "13"], "answer" => 2],
    ["category" => "Science", "difficulty" => "Hard", "question" => "What is the powerhouse of the cell?", "options" => ["Nucleus", "Ribosome", "Mitochondria", "Cytoplasm"], "answer" => 2],
    ["category" => "General Knowledge", "difficulty" => "Hard", "question" => "In what year did man land on the moon?", "options" => ["1965", "1969", "1972", "1959"], "answer" => 1],
    ["category" => "Science", "difficulty" => "Hard", "question" => "Atomic number of Carbon?", "options" => ["5", "6", "7", "8"], "answer" => 1],
    // New 5 Hard
    ["category" => "Science", "difficulty" => "Hard", "question" => "What is the hardest natural substance?", "options" => ["Gold", "Iron", "Diamond", "Platinum"], "answer" => 2],
    ["category" => "General Knowledge", "difficulty" => "Hard", "question" => "Who wrote 'War and Peace'?", "options" => ["Tolstoy", "Dostoevsky", "Chekhov", "Gorky"], "answer" => 0],
    ["category" => "Math", "difficulty" => "Hard", "question" => "Value of Pi (approx)?", "options" => ["3.12", "3.14", "3.16", "3.18"], "answer" => 1],
    ["category" => "Science", "difficulty" => "Hard", "question" => "How many hearts does an octopus have?", "options" => ["1", "2", "3", "4"], "answer" => 2],
    ["category" => "General Knowledge", "difficulty" => "Hard", "question" => "Smallest country in the world?", "options" => ["Monaco", "Vatican City", "San Marino", "Liechtenstein"], "answer" => 1],

    // --- TECHNOLOGY (15 Questions) ---
    // Tech Easy
    ["category" => "Technology", "difficulty" => "Easy", "question" => "What does CPU stand for?", "options" => ["Central Processing Unit", "Central Process Utility", "Computer Personal Unit", "Central Processor Unit"], "answer" => 0],
    ["category" => "Technology", "difficulty" => "Easy", "question" => "Which company makes the iPhone?", "options" => ["Samsung", "Google", "Apple", "Nokia"], "answer" => 2],
    ["category" => "Technology", "difficulty" => "Easy", "question" => "What stands for PC?", "options" => ["Personal Computer", "Private Computer", "Public Computer", "Power Computer"], "answer" => 0],
    ["category" => "Technology", "difficulty" => "Easy", "question" => "Who owns Windows?", "options" => ["Apple", "Microsoft", "Google", "IBM"], "answer" => 1],
    ["category" => "Technology", "difficulty" => "Easy", "question" => "What is the main language for Web Pages?", "options" => ["Java", "C++", "HTML", "Python"], "answer" => 2],

    // Tech Medium
    ["category" => "Technology", "difficulty" => "Medium", "question" => "What does HTTP stand for?", "options" => ["HyperText Transfer Protocol", "High Transfer Text Protocol", "Hyper Transfer Text Protocol", "HyperText Test Protocol"], "answer" => 0],
    ["category" => "Technology", "difficulty" => "Medium", "question" => "What is RAM?", "options" => ["Read Access Memory", "Random Access Memory", "Run Access Memory", "Real Access Memory"], "answer" => 1],
    ["category" => "Technology", "difficulty" => "Medium", "question" => "Who founded Facebook?", "options" => ["Bill Gates", "Elon Musk", "Mark Zuckerberg", "Steve Jobs"], "answer" => 2],
    ["category" => "Technology", "difficulty" => "Medium", "question" => "Which language is used for Android apps (native)?", "options" => ["Swift", "Kotlin", "PHP", "Ruby"], "answer" => 1],
    ["category" => "Technology", "difficulty" => "Medium", "question" => "How many bits in a Byte?", "options" => ["4", "8", "16", "32"], "answer" => 1],

    // Tech Hard
    ["category" => "Technology", "difficulty" => "Hard", "question" => "Who created Linux?", "options" => ["Steve Jobs", "Bill Gates", "Linus Torvalds", "Ada Lovelace"], "answer" => 2],
    ["category" => "Technology", "difficulty" => "Hard", "question" => "What port is standard for HTTP?", "options" => ["21", "53", "80", "443"], "answer" => 2],
    ["category" => "Technology", "difficulty" => "Hard", "question" => "What does SQL stand for?", "options" => ["Structured Query Language", "Strong Question Language", "Structured Question List", "Simple Query Language"], "answer" => 0],
    ["category" => "Technology", "difficulty" => "Hard", "question" => "First computer programmer?", "options" => ["Alan Turing", "Charles Babbage", "Ada Lovelace", "Grace Hopper"], "answer" => 2],
    ["category" => "Technology", "difficulty" => "Hard", "question" => "Year the first iPhone was released?", "options" => ["2005", "2007", "2009", "2003"], "answer" => 1]
];

// Convert to JSON for JS
$questionsJson = json_encode($questions);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizMaster - Dynamic Quiz App</title>
    <link rel="stylesheet" href="style.css">
    <!-- Google Fonts for Premium Feel -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js for Result Analysis -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Inject PHP Data into JS -->
    <script>
        const questionsDB = <?php echo $questionsJson; ?>;
        console.log("Questions loaded from PHP:", questionsDB);
    </script>
</head>

<body>

    <div class="background-circles">
        <div class="circle c1"></div>
        <div class="circle c2"></div>
    </div>

    <div class="container">
        <!-- Landing Page -->
        <section id="landing-page" class="active-section">
            <h1 class="logo">QuizMaster</h1>
            <p class="tagline">Challenge yourself.</p>

            <div class="controls">
                <div class="input-group">
                    <label>Category</label>
                    <select id="category-select">
                        <option value="any">Any Category</option>
                        <option value="General Knowledge">General Knowledge</option>
                        <option value="Science">Science</option>
                        <option value="Math">Math</option>
                        <option value="Technology">Technology</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Difficulty</label>
                    <select id="difficulty-select">
                        <option value="any">Any Difficulty</option>
                        <option value="Easy">Easy</option>
                        <option value="Medium">Medium</option>
                        <option value="Hard">Hard</option>
                    </select>
                </div>
            </div>

            <button id="start-btn" class="btn primary-btn">Start Quiz</button>
        </section>

        <!-- Quiz Interface -->
        <section id="quiz-page" class="hidden">
            <div class="quiz-header">
                <div class="timer-badge">
                    <span id="timer">15</span>s
                </div>
                <div class="progress-badge">
                    <span id="current-question-num">1</span> / <span id="total-questions-num">5</span>
                </div>
            </div>

            <div class="question-box">
                <h2 id="question-text">Question goes here?</h2>
            </div>

            <div class="options-grid" id="options-container">
                <!-- Options injected via JS -->
            </div>

            <div class="quiz-footer">
                <button id="next-btn" class="btn secondary-btn" disabled>Next Question</button>
            </div>
        </section>

        <!-- Result Page -->
        <section id="result-page" class="hidden">
            <h2>Quiz Completed!</h2>
            <div class="score-card">
                <div class="score-ring">
                    <span id="score-percentage">80%</span>
                </div>
                <p>You scored <span id="score-text">4/5</span></p>
            </div>

            <div class="charts-container">
                <div class="chart-box">
                    <canvas id="scoreChart"></canvas>
                </div>
                <div class="chart-box">
                    <canvas id="timeChart"></canvas>
                </div>
            </div>

            <p class="performance-msg" id="performance-msg">Great job!</p>

            <div class="action-buttons">
                <button id="review-btn" class="btn secondary-btn">Review Answers</button>
                <button id="restart-btn" class="btn primary-btn">Play Again</button>
            </div>

            <!-- Review Section (Hidden by default) -->
            <div id="review-container" class="hidden">
                <h3>Question Review</h3>
                <div id="review-list"></div>
            </div>
        </section>
    </div>

    <!-- Security Warning Modal -->
    <div id="warning-modal" class="modal hidden">
        <div class="modal-content">
            <h2>⚠️ Warning!</h2>
            <p>Tab switching is not allowed.</p>
            <p>You have <span id="warning-count">2</span> warnings left.</p>
            <button id="close-modal-btn" class="btn primary-btn">I Understand</button>
        </div>
    </div>

    <!-- questions.js removed - data injected via PHP -->
    <script src="script.js"></script>
</body>

</html>