(() => {
    "use strict";

    const API = "https://opentdb.com";
    const BEST_KEY = "quizApp.bestScore";
    const THEME_KEY = "quizApp.theme";
    const QUESTION_TIME = 15;      // seconds per question
    const API_COOLDOWN = 5000;     // Open Trivia allows 1 request per 5 seconds

    /* ---------- Elements ---------- */
    const setupForm = document.querySelector("#setupForm");
    const quizScreen = document.querySelector("#quizScreen");
    const resultScreen = document.querySelector("#resultScreen");
    const statusMessage = document.querySelector("#statusMessage");

    const categorySelect = document.querySelector("#categorySelect");
    const difficultySelect = document.querySelector("#difficultySelect");
    const amountSelect = document.querySelector("#amountSelect");
    const startBtn = document.querySelector("#startBtn");
    const bestScoreText = document.querySelector("#bestScore");

    const progressText = document.querySelector("#progressText");
    const scoreText = document.querySelector("#scoreText");
    const timerText = document.querySelector("#timerText");
    const progressFill = document.querySelector("#progressFill");
    const questionMeta = document.querySelector("#questionMeta");
    const questionText = document.querySelector("#questionText");
    const answersBox = document.querySelector("#answers");
    const feedback = document.querySelector("#feedback");
    const nextBtn = document.querySelector("#nextBtn");

    const finalScore = document.querySelector("#finalScore");
    const finalMessage = document.querySelector("#finalMessage");
    const playAgainBtn = document.querySelector("#playAgainBtn");
    const newQuizBtn = document.querySelector("#newQuizBtn");
    const themeBtn = document.querySelector("#themeBtn");

    /* ---------- State ---------- */
    let questions = [];
    let index = 0;
    let score = 0;
    let answered = false;
    let timerId = null;
    let timeLeft = QUESTION_TIME;
    let lastRequestTime = 0;
    let lastSettings = null;

    /* ---------- localStorage helpers (safe with try/catch) ---------- */
    const readStorage = (key) => {
        try {
            return localStorage.getItem(key);
        } catch (error) {
            console.error("Storage read failed:", error);
            return null;
        }
    };

    const writeStorage = (key, value) => {
        try {
            localStorage.setItem(key, value);
        } catch (error) {
            console.error("Storage write failed:", error);
        }
    };

    /* ---------- Small helpers ---------- */
    const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

    // The API is asked for URL-encoded text, so decode it here
    const decode = (text) => {
        try {
            return decodeURIComponent(text);
        } catch (error) {
            return text;
        }
    };

    // Fisher-Yates shuffle (returns a new array)
    const shuffle = (items) => {
        const copy = [...items];
        for (let i = copy.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [copy[i], copy[j]] = [copy[j], copy[i]];
        }
        return copy;
    };

    const setStatus = (text, isError = false) => {
        statusMessage.textContent = text;
        statusMessage.classList.toggle("error", isError);
    };

    const showScreen = (name) => {
        setupForm.hidden = name !== "setup";
        quizScreen.hidden = name !== "quiz";
        resultScreen.hidden = name !== "result";
    };

    /* ---------- API ---------- */
    const getJSON = async (url) => {
        const response = await fetch(url);

        if (response.status === 429) {
            const error = new Error("Too many requests");
            error.rateLimited = true;
            throw error;
        }
        if (!response.ok) {
            throw new Error(`Request failed: ${response.status} ${response.statusText}`);
        }
        return response.json();
    };

    const loadCategories = async () => {
        try {
            const data = await getJSON(`${API}/api_category.php`);
            data.trivia_categories.forEach((category) => {
                const option = document.createElement("option");
                option.value = category.id;
                option.textContent = category.name;
                categorySelect.appendChild(option);
            });
        } catch (error) {
            console.error("Could not load categories:", error);
            setStatus("Could not load categories. You can still play with 'Any category'.", true);
        }
    };

    const fetchQuestions = async ({ amount, category, difficulty }, canRetry = true) => {
        // Respect the API limit: at most 1 request every 5 seconds
        const sinceLast = Date.now() - lastRequestTime;
        if (lastRequestTime && sinceLast < API_COOLDOWN) {
            setStatus("Waiting a moment to respect the API limit...");
            await wait(API_COOLDOWN - sinceLast);
        }
        lastRequestTime = Date.now();

        const params = new URLSearchParams({
            amount,
            type: "multiple",
            encode: "url3986"
        });
        if (category) {
            params.set("category", category);
        }
        if (difficulty) {
            params.set("difficulty", difficulty);
        }

        let data;
        try {
            data = await getJSON(`${API}/api.php?${params}`);
        } catch (error) {
            if (error.rateLimited) {
                data = { response_code: 5 };
            } else {
                throw error;
            }
        }

        // Response codes: 0 = ok, 1 = not enough questions, 5 = rate limit
        if (data.response_code === 5) {
            if (!canRetry) {
                throw new Error("Too many requests. Please wait a few seconds and try again.");
            }
            setStatus("Too many requests. Retrying in 5 seconds...");
            await wait(API_COOLDOWN);
            return fetchQuestions({ amount, category, difficulty }, false);
        }
        if (data.response_code === 1) {
            throw new Error("Not enough questions for this selection. Try another category or fewer questions.");
        }
        if (data.response_code !== 0) {
            throw new Error("The quiz server returned an error. Please try again.");
        }

        return data.results.map((item) => {
            const correct = decode(item.correct_answer);
            const options = shuffle([...item.incorrect_answers.map(decode), correct]);
            return {
                category: decode(item.category),
                difficulty: item.difficulty,
                question: decode(item.question),
                correct,
                options
            };
        });
    };

    /* ---------- Timer ---------- */
    const stopTimer = () => {
        clearInterval(timerId);
        timerId = null;
    };

    const updateTimerText = () => {
        timerText.textContent = `⏱ ${timeLeft}s`;
        timerText.classList.toggle("low", timeLeft <= 5);
    };

    const startTimer = () => {
        stopTimer();
        timeLeft = QUESTION_TIME;
        updateTimerText();

        timerId = setInterval(() => {
            timeLeft--;
            updateTimerText();
            if (timeLeft <= 0) {
                selectAnswer(null); // time's up
            }
        }, 1000);
    };

    /* ---------- Quiz flow ---------- */
    const renderQuestion = () => {
        const q = questions[index];
        answered = false;

        progressText.textContent = `Question ${index + 1} of ${questions.length}`;
        scoreText.textContent = `Score: ${score}`;
        progressFill.style.width = `${(index / questions.length) * 100}%`;
        questionMeta.textContent = `${q.category} · ${q.difficulty}`;
        questionText.textContent = q.question;
        feedback.textContent = "";
        feedback.className = "feedback";
        nextBtn.hidden = true;

        answersBox.replaceChildren(
            ...q.options.map((option) => {
                const button = document.createElement("button");
                button.type = "button";
                button.className = "answer-btn";
                button.textContent = option;
                button.dataset.answer = option;
                return button;
            })
        );

        startTimer();
    };

    const selectAnswer = (choice) => {
        if (answered) {
            return;
        }
        answered = true;
        stopTimer();

        const q = questions[index];
        const isCorrect = choice === q.correct;

        answersBox.querySelectorAll(".answer-btn").forEach((button) => {
            button.disabled = true;
            if (button.dataset.answer === q.correct) {
                button.classList.add("correct");
            } else if (button.dataset.answer === choice) {
                button.classList.add("wrong");
            }
        });

        if (isCorrect) {
            score++;
            feedback.textContent = "Correct! 🎉";
            feedback.classList.add("good");
        } else if (choice === null) {
            feedback.textContent = `Time's up! The answer was: ${q.correct}`;
            feedback.classList.add("bad");
        } else {
            feedback.textContent = `Wrong. The answer was: ${q.correct}`;
            feedback.classList.add("bad");
        }

        scoreText.textContent = `Score: ${score}`;
        nextBtn.textContent = index === questions.length - 1 ? "See Results" : "Next Question";
        nextBtn.hidden = false;
        nextBtn.focus();
    };

    const finishQuiz = () => {
        stopTimer();
        progressFill.style.width = "100%";

        const percent = Math.round((score / questions.length) * 100);
        finalScore.textContent = `${score} / ${questions.length} (${percent}%)`;

        if (percent >= 90) {
            finalMessage.textContent = "Outstanding! You really know your stuff.";
        } else if (percent >= 70) {
            finalMessage.textContent = "Great job! Almost perfect.";
        } else if (percent >= 40) {
            finalMessage.textContent = "Good effort. Try again to beat your score!";
        } else {
            finalMessage.textContent = "Keep practising. You will improve!";
        }

        const best = Number(readStorage(BEST_KEY)) || 0;
        if (percent > best) {
            writeStorage(BEST_KEY, String(percent));
            finalMessage.textContent += " 🏆 New best score!";
        }
        showBestScore();
        showScreen("result");
    };

    const showBestScore = () => {
        const best = readStorage(BEST_KEY);
        bestScoreText.textContent = best ? `Best score: ${best}%` : "";
    };

    const startQuiz = async (settings) => {
        lastSettings = settings;
        startBtn.disabled = true;
        playAgainBtn.disabled = true;
        setStatus("Loading questions...");

        try {
            questions = await fetchQuestions(settings);
            index = 0;
            score = 0;
            setStatus("");
            showScreen("quiz");
            renderQuestion();
        } catch (error) {
            console.error("Quiz error:", error);
            const offline = !navigator.onLine || error instanceof TypeError;
            setStatus(
                offline ? "Network error. Check your internet connection and try again." : error.message,
                true
            );
            showScreen("setup");
        } finally {
            startBtn.disabled = false;
            playAgainBtn.disabled = false;
        }
    };

    /* ---------- Events ---------- */
    setupForm.addEventListener("submit", (event) => {
        event.preventDefault();
        startQuiz({
            amount: amountSelect.value,
            category: categorySelect.value,
            difficulty: difficultySelect.value
        });
    });

    // Event delegation: one listener handles all answer buttons
    answersBox.addEventListener("click", (event) => {
        const button = event.target.closest(".answer-btn");
        if (button) {
            selectAnswer(button.dataset.answer);
        }
    });

    nextBtn.addEventListener("click", () => {
        index++;
        if (index >= questions.length) {
            finishQuiz();
        } else {
            renderQuestion();
        }
    });

    playAgainBtn.addEventListener("click", () => {
        if (lastSettings) {
            startQuiz(lastSettings);
        }
    });

    newQuizBtn.addEventListener("click", () => {
        setStatus("");
        showScreen("setup");
    });

    /* ---------- Theme (same dark-theme class as before, now remembered) ---------- */
    if (readStorage(THEME_KEY) === "dark") {
        document.body.classList.add("dark-theme");
    }

    themeBtn.addEventListener("click", () => {
        const isDark = document.body.classList.toggle("dark-theme");
        writeStorage(THEME_KEY, isDark ? "dark" : "light");
    });

    /* ---------- Start ---------- */
    showBestScore();
    loadCategories();
})();