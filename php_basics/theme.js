(() => {
    "use strict";

    const KEY = "phpBasics.theme";
    const themeBtn = document.querySelector("#themeBtn");

    const read = () => {
        try {
            return localStorage.getItem(KEY);
        } catch (error) {
            return null;
        }
    };

    const write = (value) => {
        try {
            localStorage.setItem(KEY, value);
        } catch (error) {
            console.error("Storage write failed:", error);
        }
    };

    if (read() === "dark") {
        document.body.classList.add("dark-theme");
    }

    themeBtn.addEventListener("click", () => {
        const isDark = document.body.classList.toggle("dark-theme");
        write(isDark ? "dark" : "light");
    });
})();