(() => {
    "use strict";

    /* PART 1: 10 FUNCTIONS
       (arrow syntax, default params, rest/spread) */

    // 1. Basic arrow function
    const add = (a, b) => a + b;

    // 2. Default parameters
    const greetUser = (name = "Guest", greeting = "Hello") =>
        `${greeting}, ${name}!`;

    // 3. Default parameter (exponent defaults to 2)
    const power = (base, exponent = 2) => base ** exponent;

    // 4. Rest operator: any number of arguments
    const sumAll = (...numbers) =>
        numbers.reduce((total, n) => total + n, 0);

    // 5. Rest + calling another function with spread
    const average = (...numbers) =>
        numbers.length ? sumAll(...numbers) / numbers.length : 0;

    // 6. Spread operator: merge arrays
    const mergeArrays = (first, second) => [...first, ...second];

    // 7. Spread operator: merge objects (later values win)
    const mergeObjects = (base, updates) => ({ ...base, ...updates });

    // 8. Spread into Math.max
    const findMax = (...numbers) => Math.max(...numbers);

    // 9. Array method: filter
    const filterEven = (numbers) => numbers.filter((n) => n % 2 === 0);

    // 10. Default param + rest param + object shorthand
    const createProfile = (name, role = "Intern", ...skills) => ({
        name,
        role,
        skills
    });

    const runFunctions = () => {
        const base = { name: "Monisha", role: "Full Stack Developer Intern" };
        const lines = [
            `1. add(5, 3) = ${add(5, 3)}`,
            `2. greetUser() = ${greetUser()}`,
            `   greetUser("Monisha", "Welcome") = ${greetUser("Monisha", "Welcome")}`,
            `3. power(4) = ${power(4)} | power(2, 5) = ${power(2, 5)}`,
            `4. sumAll(1, 2, 3, 4, 5) = ${sumAll(1, 2, 3, 4, 5)}`,
            `5. average(10, 20, 30) = ${average(10, 20, 30)}`,
            `6. mergeArrays([1,2],[3,4]) = [${mergeArrays([1, 2], [3, 4])}]`,
            `7. mergeObjects = ${JSON.stringify(mergeObjects(base, { location: "Bengaluru" }))}`,
            `8. findMax(12, 45, 7, 31) = ${findMax(12, 45, 7, 31)}`,
            `9. filterEven([1..8]) = [${filterEven([1, 2, 3, 4, 5, 6, 7, 8])}]`,
            `10. createProfile = ${JSON.stringify(createProfile("Monisha", undefined, "HTML", "CSS", "JavaScript"))}`
        ];

        lines.forEach((line) => console.log(line));
        return lines.join("\n");
    };

    // PART 2: PROMISES + ASYNC API CALLS 

    const API_URL = "https://jsonplaceholder.typicode.com";

    // Helper: a Promise that resolves after some milliseconds
    const delay = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

    // Helper: a Promise that can resolve OR reject
    const checkNumber = (n) =>
        new Promise((resolve, reject) => {
            if (n > 0) {
                resolve(`${n} is a positive number`);
            } else {
                reject(new Error(`${n} is not a positive number`));
            }
        });

    // Page elements
    const functionOutput = document.getElementById("functionOutput");
    const statusMessage = document.getElementById("statusMessage");
    const apiResults = document.getElementById("apiResults");
    const postFilter = document.getElementById("postFilter");

    let loadedPosts = [];

    const setStatus = (text, isError = false) => {
        statusMessage.textContent = text;
        statusMessage.style.color = isError ? "#dc2626" : "";
    };

    const setButtonsDisabled = (disabled) => {
        document
            .querySelectorAll(".js-controls .btn")
            .forEach((btn) => (btn.disabled = disabled));
    };

    // Shared helper: check the response before reading JSON
    const getJSON = (url) =>
        fetch(url).then((response) => {
            if (!response.ok) {
                throw new Error(`Request failed: ${response.status} ${response.statusText}`);
            }
            return response.json();
        });

    // Build a card using textContent (safe, no HTML injection)
    const createCard = (badge, title, body, footer, colorClass) => {
        const card = document.createElement("article");
        card.className = "card";

        const image = document.createElement("div");
        image.className = `card-image ${colorClass}`;
        const category = document.createElement("span");
        category.className = "category";
        category.textContent = badge;
        image.appendChild(category);

        const content = document.createElement("div");
        content.className = "card-content";
        const h3 = document.createElement("h3");
        h3.textContent = title;
        const p = document.createElement("p");
        p.textContent = body;
        const author = document.createElement("div");
        author.className = "author";
        author.textContent = footer;
        content.append(h3, p, author);

        card.append(image, content);
        return card;
    };

    const renderPosts = (posts) => {
        apiResults.replaceChildren(
            ...posts.map((post) =>
                createCard(`Post #${post.id}`, post.title, post.body, `User ID: ${post.userId}`, "engineering")
            )
        );
    };

    const renderUsers = (users) => {
        apiResults.replaceChildren(
            ...users.map((user) =>
                createCard(`User #${user.id}`, user.name, `Email: ${user.email}`, `City: ${user.address.city}`, "design")
            )
        );
    };

    // A) Promise chain with .then() / .catch() / .finally()
    const loadPostsWithThen = () => {
        setStatus("Loading posts...");
        setButtonsDisabled(true);

        getJSON(`${API_URL}/posts?_limit=6`)
            .then((posts) => {
                loadedPosts = posts;
                postFilter.value = "";
                renderPosts(posts);
                setStatus(`Loaded ${posts.length} posts using .then()`);
            })
            .catch((error) => {
                setStatus(`Error: ${error.message}`, true);
            })
            .finally(() => setButtonsDisabled(false));
    };

    // B) async / await with try / catch / finally
    const loadUsersWithAsync = async () => {
        setStatus("Loading users...");
        setButtonsDisabled(true);

        try {
            const users = await getJSON(`${API_URL}/users`);
            renderUsers(users.slice(0, 6));
            setStatus(`Loaded ${Math.min(users.length, 6)} users using async/await`);
        } catch (error) {
            setStatus(`Error: ${error.message}`, true);
        } finally {
            setButtonsDisabled(false);
        }
    };

    // C) Deliberate error: this URL does not exist (404)
    const triggerErrorDemo = async () => {
        setStatus("Calling a broken URL...");
        setButtonsDisabled(true);

        try {
            await getJSON(`${API_URL}/this-endpoint-does-not-exist`);
        } catch (error) {
            console.error("Handled error:", error);
            apiResults.replaceChildren();
            setStatus(`Handled gracefully: ${error.message}`, true);
        } finally {
            setButtonsDisabled(false);
        }
    };

    // D) Promise demo: resolve, reject, then async/await
    const runPromiseDemo = async () => {
        functionOutput.textContent = "Running promise demo...";
        const log = [];

        // .then() / .catch()
        await checkNumber(5)
            .then((msg) => log.push(`.then()  -> ${msg}`))
            .catch((err) => log.push(`.catch() -> ${err.message}`));

        await checkNumber(-2)
            .then((msg) => log.push(`.then()  -> ${msg}`))
            .catch((err) => log.push(`.catch() -> ${err.message}`));

        // async / await
        await delay(500);
        log.push("await delay(500) finished");

        try {
            const msg = await checkNumber(10);
            log.push(`await -> ${msg}`);
            await checkNumber(0);
        } catch (err) {
            log.push(`try/catch -> ${err.message}`);
        }

        functionOutput.textContent = log.join("\n");
        console.log(log.join("\n"));
    };

    // Stretch goal: live filter on the loaded posts
    postFilter.addEventListener("input", () => {
        if (!loadedPosts.length) {
            return;
        }
        const term = postFilter.value.trim().toLowerCase();
        const filtered = loadedPosts.filter((post) => post.title.toLowerCase().includes(term));
        renderPosts(filtered);
        setStatus(`Showing ${filtered.length} of ${loadedPosts.length} posts`);
    });

    // BUTTON EVENTS
      
    document.getElementById("runFunctionsBtn").addEventListener("click", () => {
        functionOutput.textContent = runFunctions();
    });
    document.getElementById("promiseDemoBtn").addEventListener("click", runPromiseDemo);
    document.getElementById("loadPostsBtn").addEventListener("click", loadPostsWithThen);
    document.getElementById("loadUsersBtn").addEventListener("click", loadUsersWithAsync);
    document.getElementById("errorDemoBtn").addEventListener("click", triggerErrorDemo);
})();