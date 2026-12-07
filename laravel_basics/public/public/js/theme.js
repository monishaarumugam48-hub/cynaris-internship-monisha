(() => {
    "use strict";

    const KEY = "site.theme";
    const btn = document.getElementById("themeBtn");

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

    if (btn) {
        btn.addEventListener("click", () => {
            const isDark = document.body.classList.toggle("dark-theme");
            write(isDark ? "dark" : "light");
        });
    }
})();