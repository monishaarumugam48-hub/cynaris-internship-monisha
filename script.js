 (() => {
    "use strict";

    const THEME_KEY = "site.theme";

    /* ---------- localStorage helpers (safe) ---------- */
    const readStorage = (key) => {
        try {
            return localStorage.getItem(key);
        } catch (error) {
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

    /* ---------- THEME (runs first, so nothing can block it) ---------- */
    if (readStorage(THEME_KEY) === "dark") {
        document.body.classList.add("dark-theme");
    }

    const themeBtn = document.getElementById("themeBtn");

    if (themeBtn) {
        themeBtn.addEventListener("click", () => {
            const isDark = document.body.classList.toggle("dark-theme");
            writeStorage(THEME_KEY, isDark ? "dark" : "light");
        });
    } else {
        console.warn("Theme button (#themeBtn) not found on this page.");
    }

   
    const company = "Cynaris Solutions";
    const internName = "Monisha";

    console.log(`Welcome to ${company}, ${internName}!`);
    console.log("Welcome to my HTML5 Responsive Website!");

    const heading = document.querySelector(".hero h1");
    if (heading) {
        console.log(heading.textContent);
    }

    // Array destructuring
    const skills = ["HTML", "CSS", "JavaScript"];
    const [firstSkill, secondSkill, thirdSkill] = skills;
    console.log(firstSkill, secondSkill, thirdSkill);

    // Object destructuring (renamed to avoid clashing with window.name / window.location)
    const intern = {
        name: "Monisha",
        role: "Full Stack Developer Intern",
        location: "Bengaluru"
    };
    const { name: internFullName, role, location: city } = intern;
    console.log(internFullName, role, city);

    // Arrow function
    const greet = (name) => `Hello ${name}, welcome!`;
    console.log(greet("Monisha"));

    // filter, map, reduce
    const numbers = [10, 20, 30, 40, 50];
    console.log("Filtered:", numbers.filter((num) => num > 20));
    console.log("Mapped:", numbers.map((num) => num * 2));
    console.log("Total:", numbers.reduce((sum, num) => sum + num, 0));

    // Greeting button
    const button = document.querySelector("#greetingButton");
    const message = document.querySelector("#greetingMessage");

    if (button && message) {
        button.addEventListener("click", () => {
            message.textContent = greet("Monisha");
        });
    }
})();                                                                                                      