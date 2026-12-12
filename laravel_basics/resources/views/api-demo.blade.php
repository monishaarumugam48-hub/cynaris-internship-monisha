@extends('layouts.site')

@section('title', 'API Demo')
@section('heading', 'API Integration Demo')

@section('content')

    {{-- 1. LOGIN --}}
    <div class="card form-card">
        <h2>1. Login (POST /api/login)</h2>
        <form id="loginForm" novalidate>
            <label for="email">Email</label>
            <input type="email" id="email" autocomplete="username">

            <label for="password">Password</label>
            <input type="password" id="password" autocomplete="current-password">

            <div class="actions">
                <button type="submit" class="btn btn-small">Get token</button>
                <button type="button" id="logoutBtn" class="btn btn-small btn-outline" disabled>Logout</button>
            </div>
        </form>
        <p id="authStatus" class="meta" role="status"></p>
    </div>

    {{-- 2. CREATE / UPDATE --}}
    <div class="card form-card">
        <h2 id="formTitle">2. New post (POST /api/posts)</h2>
        <form id="postForm" novalidate>
            <label for="title">Title</label>
            <input type="text" id="title" maxlength="150">

            <label for="author">Author</label>
            <input type="text" id="author" maxlength="60">

            <label for="status">Status</label>
            <select id="status">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>

            <label for="body">Body</label>
            <textarea id="body" rows="5" maxlength="5000"></textarea>

            <ul id="formErrors" class="error-list"></ul>

            <div class="actions">
                <button type="submit" id="submitBtn" class="btn btn-small">Create post</button>
                <button type="button" id="cancelEdit" class="btn btn-small btn-outline" hidden>Cancel edit</button>
            </div>
        </form>
    </div>

    {{-- 3. LIST --}}
    <h2>3. Posts (GET /api/posts)</h2>
    <div class="toolbar">
        <div class="search-form">
            <label for="search" class="visually-hidden">Search posts</label>
            <input type="search" id="search" placeholder="Search by title...">
            <button type="button" id="searchBtn" class="btn btn-small">Search</button>
        </div>
        <p id="listStatus" class="meta" role="status"></p>
    </div>

    <div id="postList" class="grid"></div>

    <nav id="pager" class="pagination" aria-label="Pagination"></nav>

    {{-- 4. RAW RESPONSE --}}
    <h2>4. Last API response</h2>
    <pre id="apiLog" class="api-log">No request yet.</pre>

    <script>
    (() => {
        "use strict";

        const API = "{{ url('/api') }}";
        const TOKEN_KEY = "api.token";
        const USER_KEY = "api.user";
        const $ = (selector) => document.querySelector(selector);

        const state = { token: null, user: null, page: 1, search: "", editingId: null };

        // sessionStorage: cleared when the tab closes (safer than localStorage for tokens)
        try {
            state.token = sessionStorage.getItem(TOKEN_KEY);
            state.user = sessionStorage.getItem(USER_KEY);
        } catch (error) {
            console.error("Storage not available:", error);
        }

        const saveSession = () => {
            try {
                if (state.token) {
                    sessionStorage.setItem(TOKEN_KEY, state.token);
                    sessionStorage.setItem(USER_KEY, state.user || "");
                } else {
                    sessionStorage.removeItem(TOKEN_KEY);
                    sessionStorage.removeItem(USER_KEY);
                }
            } catch (error) {
                console.error("Storage write failed:", error);
            }
        };

        /* ---------- One function for every API call ---------- */
        const request = async (method, path, body) => {
            const headers = { Accept: "application/json" };
            if (body) {
                headers["Content-Type"] = "application/json";
            }
            if (state.token) {
                headers.Authorization = `Bearer ${state.token}`;
            }

            let response;
            try {
                response = await fetch(`${API}${path}`, {
                    method,
                    headers,
                    body: body ? JSON.stringify(body) : undefined,
                });
            } catch (error) {
                const result = { status: 0, ok: false, data: { message: "Network error. Is the server running?" } };
                logResponse(method, path, result);
                return result;
            }

            const data = response.status === 204 ? null : await response.json().catch(() => null);
            const result = { status: response.status, ok: response.ok, data };
            logResponse(method, path, result);
            return result;
        };

        const logResponse = (method, path, result) => {
            const body = result.data === null ? "(no content)" : JSON.stringify(result.data, null, 2);
            $("#apiLog").textContent = `${method} /api${path}\nStatus: ${result.status}\n\n${body}`;
        };

        const messageOf = (result) => (result.data && result.data.message) || "Something went wrong.";

        /* ---------- Auth ---------- */
        const updateAuthUI = () => {
            $("#logoutBtn").disabled = !state.token;
            $("#authStatus").textContent = state.token
                ? `Logged in as ${state.user}. Token kept for this tab only.`
                : "Not logged in. Reading works, but create, edit and delete need a token.";
        };

        $("#loginForm").addEventListener("submit", async (event) => {
            event.preventDefault();
            const result = await request("POST", "/login", {
                email: $("#email").value.trim(),
                password: $("#password").value,
                device_name: "demo-page",
            });

            if (result.ok) {
                state.token = result.data.token;
                state.user = result.data.user.email;
                saveSession();
                $("#password").value = "";
                updateAuthUI();
            } else if (result.status === 422) {
                $("#authStatus").textContent = "Please enter a valid email and password.";
            } else {
                $("#authStatus").textContent = messageOf(result);
            }
        });

        $("#logoutBtn").addEventListener("click", async () => {
            await request("POST", "/logout");
            state.token = null;
            state.user = null;
            saveSession();
            updateAuthUI();
        });

        /* ---------- List (GET) ---------- */
        const makeButton = (label, className, onClick) => {
            const button = document.createElement("button");
            button.type = "button";
            button.className = className;
            button.textContent = label;
            button.addEventListener("click", onClick);
            return button;
        };

        const renderPosts = (posts) => {
            const cards = posts.map((post) => {
                const card = document.createElement("article");
                card.className = "card";

                const title = document.createElement("h3");
                title.textContent = post.title;

                const meta = document.createElement("p");
                meta.className = "meta";
                meta.textContent = `#${post.id} · By ${post.author} · ${post.status} · ${post.comments_count ?? 0} comment(s)`;

                const excerpt = document.createElement("p");
                excerpt.textContent = post.excerpt;

                const actions = document.createElement("div");
                actions.className = "actions";
                actions.append(
                    makeButton("Edit", "btn btn-small btn-outline", () => startEdit(post)),
                    makeButton("Delete", "btn btn-small btn-danger", () => removePost(post))
                );

                card.append(title, meta, excerpt, actions);
                return card;
            });

            $("#postList").replaceChildren(...cards);
        };

        const renderPager = (meta) => {
            const pager = $("#pager");
            if (!meta || meta.last_page <= 1) {
                pager.replaceChildren();
                return;
            }

            const prev = makeButton("« Prev", "page-item", () => loadPosts(meta.current_page - 1));
            prev.disabled = meta.current_page <= 1;

            const label = document.createElement("span");
            label.className = "page-item active";
            label.textContent = `Page ${meta.current_page} of ${meta.last_page}`;

            const next = makeButton("Next »", "page-item", () => loadPosts(meta.current_page + 1));
            next.disabled = meta.current_page >= meta.last_page;

            pager.replaceChildren(prev, label, next);
        };

        const loadPosts = async (page = state.page) => {
            state.page = Math.max(1, page);
            $("#listStatus").textContent = "Loading...";

            const params = new URLSearchParams({ page: state.page });
            if (state.search) {
                params.set("q", state.search);
            }

            const result = await request("GET", `/posts?${params}`);

            if (!result.ok) {
                $("#listStatus").textContent = messageOf(result);
                return;
            }

            renderPosts(result.data.data);
            renderPager(result.data.meta);
            $("#listStatus").textContent = `${result.data.meta.total} post(s) found`;
        };

        $("#searchBtn").addEventListener("click", () => {
            state.search = $("#search").value.trim();
            loadPosts(1);
        });

        /* ---------- Create (POST) and Update (PUT) ---------- */
        const showErrors = (errors) => {
            const items = Object.values(errors).flat().map((text) => {
                const li = document.createElement("li");
                li.textContent = text;
                return li;
            });
            $("#formErrors").replaceChildren(...items);
        };

        const resetForm = () => {
            state.editingId = null;
            $("#postForm").reset();
            $("#formErrors").replaceChildren();
            $("#formTitle").textContent = "2. New post (POST /api/posts)";
            $("#submitBtn").textContent = "Create post";
            $("#cancelEdit").hidden = true;
        };

        const startEdit = (post) => {
            state.editingId = post.id;
            $("#title").value = post.title;
            $("#author").value = post.author;
            $("#status").value = post.status;
            $("#body").value = post.body;
            $("#formTitle").textContent = `2. Edit post #${post.id} (PUT /api/posts/${post.id})`;
            $("#submitBtn").textContent = "Update post";
            $("#cancelEdit").hidden = false;
            $("#postForm").scrollIntoView({ behavior: "smooth" });
        };

        $("#cancelEdit").addEventListener("click", resetForm);

        $("#postForm").addEventListener("submit", async (event) => {
            event.preventDefault();
            $("#formErrors").replaceChildren();

            const payload = {
                title: $("#title").value.trim(),
                author: $("#author").value.trim(),
                status: $("#status").value,
                body: $("#body").value.trim(),
            };

            const editing = state.editingId !== null;
            const result = editing
                ? await request("PUT", `/posts/${state.editingId}`, payload)
                : await request("POST", "/posts", payload);

            if (result.ok) {
                resetForm();
                loadPosts(editing ? state.page : 1);
            } else if (result.status === 401) {
                showErrors({ auth: ["401: please log in first to get a token."] });
            } else if (result.status === 404) {
                showErrors({ missing: ["404: this post no longer exists."] });
            } else if (result.status === 422) {
                showErrors(result.data.errors);
            } else {
                showErrors({ other: [messageOf(result)] });
            }
        });

        /* ---------- Delete (DELETE) ---------- */
        const removePost = async (post) => {
            if (!window.confirm(`Delete "${post.title}"?`)) {
                return;
            }

            const result = await request("DELETE", `/posts/${post.id}`);

            if (result.status === 204) {
                loadPosts();
            } else if (result.status === 401) {
                $("#listStatus").textContent = "401: please log in first to delete.";
            } else {
                $("#listStatus").textContent = messageOf(result);
            }
        };

        /* ---------- Start ---------- */
        updateAuthUI();
        loadPosts(1);
    })();
    </script>
@endsection