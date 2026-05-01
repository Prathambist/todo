<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Task Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Figtree:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #faf7f2;
            --linen: #f2ece0;
            --sand: #e5ddd0;
            --sand-dark: #d4c8b4;
            --bark: #c4b49a;
            --soil: #8c7b65;
            --ink: #2a2118;
            --ink-soft: #4a3d2e;
            --ink-muted: #9e8e78;
            --terra: #c96a3a;
            --terra-light: #fdf3ec;
            --terra-mid: rgba(201,106,58,0.15);
            --sage: #6a9b6e;
            --sage-light: #eef5ef;
            --sage-mid: rgba(106,155,110,0.15);
            --amber: #c49430;
            --amber-light: #fdf7e8;
            --amber-mid: rgba(196,148,48,0.15);
            --danger: #b94040;
            --danger-bg: #fdf0f0;
        }

        body {
            min-height: 100vh;
            background: var(--cream);
            color: var(--ink);
            font-family: 'Figtree', sans-serif;
            font-weight: 300;
        }

        /* ── Topbar ── */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(250,247,242,0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--sand);
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 48px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            background: var(--ink);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-family: 'Cormorant Garamond', serif;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--cream);
        }

        .brand-name {
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--soil);
        }

        .logout-btn {
            height: 34px;
            padding: 0 16px;
            background: transparent;
            border: 1px solid var(--sand-dark);
            border-radius: 3px;
            color: var(--soil);
            font-family: 'Figtree', sans-serif;
            font-size: 0.76rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: border-color 0.2s, color 0.2s, background 0.2s;
        }

        .logout-btn:hover {
            border-color: var(--danger);
            color: var(--danger);
            background: var(--danger-bg);
        }

        /* ── Page body ── */
        .page {
            max-width: 1080px;
            margin: 0 auto;
            padding: 56px 48px 100px;
        }

        /* ── Header row ── */
        .header-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 32px;
            align-items: end;
            padding-bottom: 40px;
            border-bottom: 1px solid var(--sand);
            margin-bottom: 40px;
        }

        .page-eyebrow {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--terra);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-eyebrow::before {
            content: '';
            width: 24px;
            height: 1px;
            background: var(--terra);
            flex-shrink: 0;
        }

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.2rem, 3.5vw, 3.8rem);
            font-weight: 300;
            line-height: 1.08;
            color: var(--ink);
        }

        .page-title em { font-style: italic; }

        /* ── Stat card ── */
        .stat-card {
            text-align: right;
            padding: 0 0 4px;
        }

        .stat-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4.2rem;
            font-weight: 300;
            color: var(--terra);
            line-height: 1;
            letter-spacing: -0.02em;
        }

        .stat-label {
            font-size: 0.76rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--ink-muted);
            margin-top: 4px;
        }

        /* ── Status legend ── */
        .status-legend {
            display: flex;
            gap: 20px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .legend-pill {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.76rem;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--ink-muted);
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dot-todo    { background: var(--sand-dark); }
        .dot-ongoing { background: var(--amber); }
        .dot-done    { background: var(--sage); }

        /* ── Add task area ── */
        .add-area {
            display: flex;
            gap: 12px;
            margin-bottom: 4px;
            align-items: stretch;
        }

        .task-input-wrap {
            flex: 1;
            position: relative;
        }

        .task-input {
            width: 100%;
            height: 52px;
            padding: 0 20px;
            background: #fff;
            border: 1.5px solid var(--sand);
            border-radius: 4px;
            color: var(--ink);
            font-family: 'Figtree', sans-serif;
            font-size: 0.93rem;
            font-weight: 300;
            outline: none;
            transition: border-color 0.22s, box-shadow 0.22s;
            appearance: none;
        }

        .task-input::placeholder { color: var(--bark); }
        .task-input:focus {
            border-color: var(--terra);
            box-shadow: 0 0 0 4px rgba(201,106,58,0.08);
        }

        .add-btn {
            height: 52px;
            padding: 0 26px;
            background: var(--ink);
            border: none;
            border-radius: 4px;
            color: var(--cream);
            font-family: 'Figtree', sans-serif;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.22s, transform 0.14s;
        }

        .add-btn:hover { background: var(--ink-soft); }
        .add-btn:active { transform: scale(0.97); }

        /* ── Task list ── */
        .task-list {
            list-style: none;
            border-top: 1px solid var(--sand);
            margin-top: 28px;
        }

        .task-item {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            align-items: center;
            padding: 18px 0;
            border-bottom: 1px solid var(--sand);
            transition: background 0.15s;
        }

        .task-left {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
        }

        .task-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            flex-shrink: 0;
            background: var(--sand-dark);
            transition: background 0.25s;
        }

        .task-text {
            font-size: 0.95rem;
            font-weight: 400;
            color: var(--ink);
            line-height: 1.5;
            overflow-wrap: anywhere;
            min-width: 0;
        }

        .task-item-completed .task-text {
            color: var(--ink-muted);
            text-decoration: line-through;
            text-decoration-color: var(--bark);
        }

        .task-item-completed .task-dot { background: var(--sage); }

        .task-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        /* Status selector — styled as a tag */
        .status-select {
            height: 34px;
            padding: 0 14px;
            border-radius: 20px;
            font-family: 'Figtree', sans-serif;
            font-size: 0.76rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            outline: none;
            cursor: pointer;
            transition: all 0.22s;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%238c7b65' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 30px;
            min-width: 120px;
            border: 1.5px solid transparent;
        }

        .status-select.st-todo {
            background-color: var(--linen);
            color: var(--soil);
            border-color: var(--sand-dark);
        }

        .status-select.st-ongoing {
            background-color: var(--amber-light);
            color: var(--amber);
            border-color: rgba(196,148,48,0.35);
        }

        .status-select.st-completed {
            background-color: var(--sage-light);
            color: var(--sage);
            border-color: rgba(106,155,110,0.35);
        }

        .status-select:focus { box-shadow: 0 0 0 3px rgba(201,106,58,0.12); }

        /* Task dot by status */
        .task-item .st-ongoing  ~ .task-dot, .task-item-ongoing .task-dot  { background: var(--amber) !important; }
        .task-item .st-completed ~ .task-dot, .task-item-completed .task-dot { background: var(--sage) !important; }

        .delete-btn {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            background: transparent;
            border: 1.5px solid var(--sand-dark);
            border-radius: 50%;
            color: var(--bark);
            font-size: 0.9rem;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s, background 0.2s;
            line-height: 1;
            padding: 0;
        }

        .delete-btn:hover {
            border-color: var(--danger);
            color: var(--danger);
            background: var(--danger-bg);
        }

        /* ── Empty state ── */
        .empty-state {
            padding: 72px 24px;
            text-align: center;
        }

        .empty-glyph {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4rem;
            font-weight: 300;
            font-style: italic;
            color: var(--sand-dark);
            margin-bottom: 16px;
            line-height: 1;
        }

        .empty-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-weight: 400;
            color: var(--ink-muted);
            margin-bottom: 8px;
        }

        .empty-copy {
            font-size: 0.88rem;
            color: var(--bark);
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .header-row   { animation: fadeUp 0.5s ease both; }
        .status-legend{ animation: fadeUp 0.5s 0.08s ease both; }
        .add-area     { animation: fadeUp 0.5s 0.14s ease both; }
        .task-list    { animation: fadeUp 0.5s 0.2s ease both; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .task-item { animation: slideIn 0.3s ease both; }

        /* ── Responsive ── */
        @media (max-width: 680px) {
            .topbar { padding: 0 20px; }
            .page { padding: 36px 20px 80px; }
            .header-row { grid-template-columns: 1fr; gap: 20px; }
            .stat-card { text-align: left; }
            .add-area { flex-direction: column; }
            .task-item { grid-template-columns: 1fr; gap: 14px; }
            .task-right { width: 100%; }
            .status-select { flex: 1; }
        }
    </style>
</head>
<body>

    <!-- Topbar -->
    <nav class="topbar" aria-label="Application navigation">
        <div class="brand">
            <span class="brand-mark">T</span>
            <span class="brand-name">Task Dashboard</span>
        </div>
        <a href="<?php echo site_url('auth/logout'); ?>" class="logout-btn">Sign out</a>
    </nav>

    <!-- Main -->
    <main class="page">

        <!-- Header -->
        <div class="header-row">
            <div>
                <div class="page-eyebrow">Workspace</div>
                <h1 class="page-title">
                    Good to have you,<br>
                    <em><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></em>
                </h1>
            </div>
            <aside class="stat-card" aria-label="Task count">
                <div id="taskCount" class="stat-number">0</div>
                <div id="taskCountLabel" class="stat-label">Open tasks</div>
            </aside>
        </div>

        <!-- Status legend -->
        <div class="status-legend" role="list" aria-label="Status key">
            <span class="legend-pill" role="listitem"><span class="legend-dot dot-todo"></span>To do</span>
            <span class="legend-pill" role="listitem"><span class="legend-dot dot-ongoing"></span>Ongoing</span>
            <span class="legend-pill" role="listitem"><span class="legend-dot dot-done"></span>Completed</span>
        </div>

        <!-- Add task -->
        <div class="add-area">
            <label class="visually-hidden" for="taskInput">New task</label>
            <input type="text" id="taskInput" class="task-input" placeholder="What needs to get done?">
            <button id="addBtn" class="add-btn" type="button">Add task</button>
        </div>

        <!-- Task list -->
        <ul id="taskList" class="task-list" aria-label="Your tasks"></ul>

        <!-- Empty state -->
        <div id="emptyState" class="empty-state d-none">
            <div class="empty-glyph">—</div>
            <div class="empty-title">Nothing here yet</div>
            <div class="empty-copy">Add your first task above to get started.</div>
        </div>

    </main>

    <!-- Bootstrap hidden helper only -->
    <style>.d-none{display:none!important;}.visually-hidden{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;}</style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            loadTasks();

            $("#addBtn").on("click", addTask);
            $("#taskInput").on("keydown", function (e) {
                if (e.key === "Enter") { e.preventDefault(); addTask(); }
            });

            $("#taskList").on("click", ".delete-btn", function () {
                const id = $(this).data("id");
                if (!id) return;
                $.post("<?php echo site_url('dashboard/deleteTask'); ?>/" + encodeURIComponent(id), function (tasks) {
                    renderTasks(tasks);
                }, "json");
            });

            $("#taskList").on("change", ".status-select", function () {
                const id = $(this).data("id");
                const status = $(this).val();
                if (!id) return;
                $.post("<?php echo site_url('dashboard/updateTaskStatus'); ?>", { id, status }, function (tasks) {
                    renderTasks(tasks);
                }, "json");
            });

            function addTask() {
                const task = $("#taskInput").val().trim();
                if (!task) { $("#taskInput").focus(); return; }
                $.post("<?php echo site_url('dashboard/addTask'); ?>", { task }, function (tasks) {
                    $("#taskInput").val("").focus();
                    renderTasks(tasks);
                }, "json");
            }

            function loadTasks() {
                $.getJSON("<?php echo site_url('dashboard/getTasks'); ?>", function (tasks) {
                    renderTasks(tasks);
                });
            }

            function renderTasks(tasks) {
                const normalized = (Array.isArray(tasks) ? tasks : []).map(normalizeTask);
                const openCount  = normalized.filter(t => t.status !== "completed").length;

                $("#taskCount").text(openCount);
                $("#taskCountLabel").text(openCount === 1 ? "Open task" : "Open tasks");
                $("#taskList").empty();
                $("#emptyState").toggleClass("d-none", normalized.length > 0);
                $("#taskList").toggleClass("d-none", normalized.length === 0);

                normalized.forEach(task => {
                    const done  = task.status === "completed";
                    const stCls = statusCls(task.status);

                    const $item = $("<li>", {
                        class: "task-item" + (done ? " task-item-completed" : "") + ` task-item-${task.status.replace(" ", "-")}`
                    });

                    // Left side
                    const $left = $("<div>", { class: "task-left" });
                    $("<span>", { class: `task-dot ${dotCls(task.status)}` }).appendTo($left);
                    $("<span>", { class: "task-text", text: task.text }).appendTo($left);
                    $left.appendTo($item);

                    // Right side
                    const $right = $("<div>", { class: "task-right" });
                    buildSelect(task, stCls).appendTo($right);
                    $("<button>", {
                        class: "delete-btn",
                        type: "button",
                        "data-id": task.id,
                        "aria-label": "Delete task",
                        html: "&#x2715;"
                    }).appendTo($right);
                    $right.appendTo($item);

                    $("#taskList").append($item);
                });
            }

            function buildSelect(task, stCls) {
                const $sel = $("<select>", {
                    class: `status-select ${stCls}`,
                    "data-id": task.id,
                    "aria-label": "Task status"
                });

                [
                    { value: "to do",     label: "To do" },
                    { value: "ongoing",   label: "Ongoing" },
                    { value: "completed", label: "Completed" }
                ].forEach(o => {
                    $("<option>", { value: o.value, text: o.label, selected: task.status === o.value }).appendTo($sel);
                });

                return $sel;
            }

            function normalizeTask(t) {
                const status = t && isValid(t.status) ? t.status : "to do";
                return { id: t?.id || "", text: t?.text || "", status };
            }

            function isValid(s) { return ["to do", "ongoing", "completed"].includes(s); }

            function statusCls(s) {
                return s === "ongoing" ? "st-ongoing" : s === "completed" ? "st-completed" : "st-todo";
            }

            function dotCls(s) {
                return s === "ongoing" ? "dot-ongoing" : s === "completed" ? "dot-done" : "dot-todo";
            }
        });
    </script>
</body>
</html>