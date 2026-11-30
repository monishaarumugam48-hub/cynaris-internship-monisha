(() => {
    "use strict";

    const STORAGE_KEY = "todoApp.items";
    const THEME_KEY = "todoApp.theme";

    /* ---------- Select elements (querySelector) ---------- */
    const form = document.querySelector("#todoForm");
    const input = document.querySelector("#todoInput");
    const formError = document.querySelector("#formError");
    const list = document.querySelector("#todoList");
    const countText = document.querySelector("#todoCount");
    const emptyMessage = document.querySelector("#emptyMessage");
    const clearBtn = document.querySelector("#clearCompleted");
    const filterBar = document.querySelector("#filterBar");
    const themeBtn = document.querySelector("#themeBtn");

    let todos = [];
    let currentFilter = "all";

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

    const saveTodos = () => writeStorage(STORAGE_KEY, JSON.stringify(todos));

    const loadTodos = () => {
        try {
            const saved = JSON.parse(readStorage(STORAGE_KEY));
            if (!Array.isArray(saved)) {
                return [];
            }
            return saved
                .filter((item) => item && typeof item.id === "string" && typeof item.text === "string")
                .map((item) => ({
                    id: item.id,
                    text: item.text,
                    completed: Boolean(item.completed)
                }));
        } catch (error) {
            console.error("Could not read saved to-dos:", error);
            return [];
        }
    };

    /* ---------- Build one list item (createElement) ---------- */
    const createId = () =>
        `${Date.now().toString(36)}-${Math.random().toString(36).slice(2, 8)}`;

    const createTodoElement = (todo) => {
        const li = document.createElement("li");
        li.className = "todo-item";
        li.dataset.id = todo.id;
        li.classList.toggle("completed", todo.completed);

        const checkbox = document.createElement("input");
        checkbox.type = "checkbox";
        checkbox.className = "todo-check";
        checkbox.checked = todo.completed;
        checkbox.setAttribute("aria-label", `Mark "${todo.text}" as complete`);

        const text = document.createElement("span");
        text.className = "todo-text";
        text.textContent = todo.text; // textContent = safe, no HTML injection

        const deleteBtn = document.createElement("button");
        deleteBtn.type = "button";
        deleteBtn.className = "delete-btn";
        deleteBtn.textContent = "Delete";
        deleteBtn.setAttribute("aria-label", `Delete "${todo.text}"`);

        li.appendChild(checkbox);
        li.appendChild(text);
        li.appendChild(deleteBtn);
        return li;
    };

    /* ---------- Refresh counter, filter and empty message ---------- */
    const matchesFilter = (todo) =>
        currentFilter === "all" ||
        (currentFilter === "active" && !todo.completed) ||
        (currentFilter === "completed" && todo.completed);

    const updateUI = () => {
        let visible = 0;

        list.querySelectorAll(".todo-item").forEach((li) => {
            const todo = todos.find((item) => item.id === li.dataset.id);
            const show = Boolean(todo) && matchesFilter(todo);
            li.classList.toggle("is-hidden", !show);
            if (show) {
                visible++;
            }
        });

        const active = todos.filter((todo) => !todo.completed).length;
        const done = todos.length - active;

        countText.textContent = `${active} active · ${done} completed`;
        clearBtn.disabled = done === 0;

        if (todos.length === 0) {
            emptyMessage.textContent = "No tasks yet. Add your first task above!";
        } else if (visible === 0) {
            emptyMessage.textContent = `No ${currentFilter} tasks.`;
        } else {
            emptyMessage.textContent = "";
        }
    };

    /* ---------- ADD ---------- */
    const addTodo = (text) => {
        const todo = { id: createId(), text, completed: false };
        todos.push(todo);
        list.appendChild(createTodoElement(todo)); // appendChild
        saveTodos();
        updateUI();
    };

    form.addEventListener("submit", (event) => {
        event.preventDefault();

        const text = input.value.trim();

        if (!text) {
            formError.textContent = "Please enter a task.";
            input.focus();
            return;
        }

        const isDuplicate = todos.some(
            (todo) => todo.text.toLowerCase() === text.toLowerCase()
        );
        if (isDuplicate) {
            formError.textContent = "That task is already on your list.";
            input.focus();
            return;
        }

        formError.textContent = "";
        addTodo(text);
        input.value = "";
        input.focus();
    });

    input.addEventListener("input", () => {
        formError.textContent = "";
    });

    /* ---------- COMPLETE and DELETE (event delegation) ----------
       One listener on the <ul> handles every item, even items
       created later, because events bubble up from the children. */
    list.addEventListener("change", (event) => {
        if (!event.target.matches(".todo-check")) {
            return;
        }

        const li = event.target.closest(".todo-item");
        const todo = todos.find((item) => item.id === li.dataset.id);

        if (todo) {
            todo.completed = event.target.checked;
            li.classList.toggle("completed", todo.completed); // classList
            saveTodos();
            updateUI();
        }
    });

    list.addEventListener("click", (event) => {
        const deleteBtn = event.target.closest(".delete-btn");
        if (!deleteBtn) {
            return;
        }

        const li = deleteBtn.closest(".todo-item");
        todos = todos.filter((item) => item.id !== li.dataset.id);
        list.removeChild(li); // removeChild
        saveTodos();
        updateUI();
        input.focus();
    });

    /* ---------- CLEAR COMPLETED ---------- */
    clearBtn.addEventListener("click", () => {
        list.querySelectorAll(".todo-item.completed").forEach((li) => {
            list.removeChild(li);
        });
        todos = todos.filter((todo) => !todo.completed);
        saveTodos();
        updateUI();
    });

    /* ---------- FILTERS (event delegation on the button group) ---------- */
    filterBar.addEventListener("click", (event) => {
        const button = event.target.closest(".filter-btn");
        if (!button) {
            return;
        }

        currentFilter = button.dataset.filter;

        filterBar.querySelectorAll(".filter-btn").forEach((btn) => {
            const isActive = btn === button;
            btn.classList.toggle("active", isActive);
            btn.setAttribute("aria-pressed", String(isActive));
        });

        updateUI();
    });

    /* ---------- THEME (same dark-theme class as Day 2, now remembered) ---------- */
    if (readStorage(THEME_KEY) === "dark") {
        document.body.classList.add("dark-theme");
    }

    themeBtn.addEventListener("click", () => {
        const isDark = document.body.classList.toggle("dark-theme");
        writeStorage(THEME_KEY, isDark ? "dark" : "light");
    });

    /* ---------- RESTORE on page load ---------- */
    todos = loadTodos();
    todos.forEach((todo) => list.appendChild(createTodoElement(todo)));
    updateUI();
})();