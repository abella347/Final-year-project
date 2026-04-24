<div class="quiz-container">
    <!-- Quiz Intro -->
    <div id="quiz-intro" class="quiz-intro glass reveal">
        <div class="intro-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h2>Phishing Awareness Training</h2>
        <p>Test your ability to spot phishing attempts. This quiz consists of 10 real-world scenarios designed to sharpen your detection skills.</p>
        <div class="intro-stats">
            <div class="stat">
                <span class="val">10</span>
                <span class="lbl">Questions</span>
            </div>
            <div class="stat">
                <span class="val">~5</span>
                <span class="lbl">Minutes</span>
            </div>
        </div>
        <button id="start-quiz" class="btn-primary">
            <span>Start Training Quiz</span>
            <i class="fas fa-arrow-right"></i>
        </button>
    </div>

    <!-- Quiz Box -->
    <div id="quiz-box" class="quiz-box glass hidden">
        <div class="quiz-header">
            <div class="progress-container">
                <div class="progress-text">Question <span id="current-q-num">1</span> of 10</div>
                <div class="progress-bar-bg">
                    <div id="quiz-progress-bar" class="progress-bar" style="width: 0%"></div>
                </div>
            </div>
        </div>

        <div class="question-container">
            <h3 id="question-text">Loading question...</h3>
            <div id="options-grid" class="options-grid">
                <!-- Populated by JS -->
            </div>
        </div>

        <div class="quiz-footer">
            <p class="hint"><i class="fas fa-lightbulb"></i> Select the most accurate answer to proceed.</p>
            <button id="next-q-btn" class="btn-primary hidden">
                <span>Next Question</span>
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>

    <!-- Quiz Result -->
    <div id="quiz-result" class="quiz-result glass hidden">
        <div class="result-icon">
            <i class="fas fa-award"></i>
        </div>
        <h2>Training Complete!</h2>
        <div class="score-display">
            <span class="score-label">Your Score</span>
            <div class="score-circle">
                <span id="final-score-num">0</span>
                <small>/ 10</small>
            </div>
        </div>
        <p id="result-message">Analyzing your results...</p>
        <div class="result-actions">
            <button id="restart-quiz" class="btn-secondary">
                <i class="fas fa-sync"></i>
                <span>Retake Quiz</span>
            </button>
            <a href="dashboard.php" class="btn-primary">
                <span>Back to Dashboard</span>
            </a>
        </div>
    </div>
</div>
