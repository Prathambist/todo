<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — Task Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Figtree:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #faf7f2;
            --linen: #f2ece0;
            --sand: #e5ddd0;
            --bark: #c4b49a;
            --soil: #8c7b65;
            --ink: #2a2118;
            --ink-soft: #4a3d2e;
            --ink-muted: #9e8e78;
            --terra: #c96a3a;
            --terra-bg: #fdf3ec;
            --sage: #6a9b6e;
            --sage-bg: #eef5ef;
            --danger: #b94040;
            --danger-bg: #fdf0f0;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: var(--cream);
            color: var(--ink);
            font-family: 'Figtree', sans-serif;
            font-weight: 300;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── Left / form ── */
        .left-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 52px 48px;
            border-right: 1px solid var(--sand);
        }

        .form-wrap { width: 100%; max-width: 360px; }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 48px;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            background: var(--ink);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.05rem;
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

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.6rem;
            font-weight: 400;
            color: var(--ink);
            margin-bottom: 4px;
            letter-spacing: -0.01em;
        }

        .form-sub {
            font-size: 0.88rem;
            color: var(--ink-muted);
            margin-bottom: 40px;
        }

        .field { margin-bottom: 20px; }

        .field-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--soil);
            margin-bottom: 9px;
        }

        .field-input {
            width: 100%;
            height: 52px;
            padding: 0 18px;
            background: var(--linen);
            border: 1.5px solid var(--sand);
            border-radius: 4px;
            color: var(--ink);
            font-family: 'Figtree', sans-serif;
            font-size: 0.92rem;
            font-weight: 300;
            outline: none;
            transition: border-color 0.22s, background 0.22s, box-shadow 0.22s;
            appearance: none;
        }

        .field-input::placeholder { color: var(--bark); }
        .field-input:focus {
            border-color: var(--terra);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(201,106,58,0.09);
        }

        .submit-btn {
            width: 100%;
            height: 52px;
            margin-top: 8px;
            background: var(--ink);
            border: none;
            border-radius: 4px;
            color: var(--cream);
            font-family: 'Figtree', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.22s, transform 0.14s;
        }

        .submit-btn:hover { background: var(--ink-soft); }
        .submit-btn:active { transform: scale(0.985); }
        .submit-btn:disabled { opacity: 0.48; cursor: not-allowed; }

        .divider-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 28px 0;
            color: var(--bark);
            font-size: 0.76rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .divider-row::before, .divider-row::after { content: ''; flex: 1; height: 1px; background: var(--sand); }

        .switch-row { text-align: center; font-size: 0.87rem; color: var(--ink-muted); }
        .switch-row a {
            color: var(--terra);
            font-weight: 500;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: border-color 0.2s;
        }
        .switch-row a:hover { border-color: var(--terra); }

        .result-area { min-height: 50px; margin-top: 14px; }
        .err-msg { padding: 13px 16px; background: var(--danger-bg); border: 1px solid rgba(185,64,64,0.18); border-radius: 4px; color: var(--danger); font-size: 0.86rem; line-height: 1.5; }
        .ok-msg  { padding: 13px 16px; background: var(--sage-bg); border: 1px solid rgba(106,155,110,0.2); border-radius: 4px; color: var(--sage); font-size: 0.86rem; line-height: 1.5; }

        /* ── Right / illustrated ── */
        .right-panel {
            background: var(--linen);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 52px 56px;
            overflow: hidden;
        }

        .circle-deco {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .eyebrow {
            position: relative;
            z-index: 2;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--terra);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .eyebrow::before { content: ''; width: 30px; height: 1px; background: var(--terra); flex-shrink: 0; }

        .hero-block { position: relative; z-index: 2; flex: 1; display: flex; flex-direction: column; justify-content: center; }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.8rem, 4vw, 4.8rem);
            font-weight: 300;
            line-height: 1.06;
            color: var(--ink);
            margin-bottom: 26px;
            letter-spacing: -0.01em;
        }
        .hero-title em { font-style: italic; color: var(--terra); }

        .feature-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 16px 0;
            border-top: 1px solid var(--sand);
            font-size: 0.88rem;
            color: var(--soil);
            line-height: 1.6;
        }

        .feature-item:last-child { border-bottom: 1px solid var(--sand); }

        .feature-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--terra);
            flex-shrink: 0;
            width: 22px;
            margin-top: 1px;
        }

        .right-foot {
            position: relative;
            z-index: 2;
            font-size: 0.76rem;
            color: var(--bark);
            letter-spacing: 0.04em;
            margin-top: 40px;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand     { animation: fadeUp 0.45s ease both; }
        .form-title{ animation: fadeUp 0.45s 0.05s ease both; }
        .form-sub  { animation: fadeUp 0.45s 0.09s ease both; }
        .field     { animation: fadeUp 0.45s ease both; }
        .field:nth-child(1) { animation-delay: 0.13s; }
        .field:nth-child(2) { animation-delay: 0.18s; }
        .field:nth-child(3) { animation-delay: 0.23s; }
        .submit-btn  { animation: fadeUp 0.45s 0.28s ease both; }
        .divider-row { animation: fadeUp 0.45s 0.32s ease both; }
        .switch-row  { animation: fadeUp 0.45s 0.36s ease both; }

        @media (max-width: 860px) {
            body { grid-template-columns: 1fr; }
            .left-panel { border-right: none; border-bottom: 1px solid var(--sand); padding: 44px 30px; }
            .right-panel { padding: 36px 30px 40px; }
            .feature-list { display: none; }
            .hero-title { font-size: 2.6rem; }
        }
    </style>
</head>
<body>

    <!-- Left / Form -->
    <section class="left-panel" aria-labelledby="signupFormTitle">
        <div class="form-wrap">
            <div class="brand">
                <span class="brand-mark">T</span>
                <span class="brand-name">Task Dashboard</span>
            </div>

            <h2 id="signupFormTitle" class="form-title">Create account</h2>
            <p class="form-sub">Set up your workspace in seconds.</p>

            <form id="signupForm" novalidate>
                <div class="field">
                    <label for="name" class="field-label">Full name</label>
                    <input type="text" id="name" name="name" class="field-input" placeholder="Your name" autocomplete="name" required>
                </div>
                <div class="field">
                    <label for="email" class="field-label">Email address</label>
                    <input type="email" id="email" name="email" class="field-input" placeholder="you@example.com" autocomplete="email" required>
                </div>
                <div class="field">
                    <label for="password" class="field-label">Password</label>
                    <input type="password" id="password" name="password" class="field-input" placeholder="Create a password" autocomplete="new-password" required>
                </div>
                <button id="signupBtn" class="submit-btn" type="submit">Create Account</button>
            </form>

            <div id="result" class="result-area" aria-live="polite"></div>

            <div class="divider-row">or</div>
            <p class="switch-row">Already have an account? <a href="<?php echo site_url('auth/login'); ?>">Sign in</a></p>
        </div>
    </section>

    <!-- Right / Hero -->
    <section class="right-panel" aria-labelledby="signupIntro">
        <!-- Decorative circles -->
        <span class="circle-deco" style="width:460px;height:460px;border:1px solid var(--sand);bottom:-100px;right:-100px;"></span>
        <span class="circle-deco" style="width:300px;height:300px;border:1px solid var(--bark);opacity:.5;bottom:-40px;right:-40px;"></span>
        <span class="circle-deco" style="width:12px;height:12px;background:var(--terra);opacity:.35;top:20%;right:22%;"></span>
        <span class="circle-deco" style="width:7px;height:7px;background:var(--bark);top:55%;right:70%;"></span>
        <span class="circle-deco" style="width:18px;height:18px;border:2px solid var(--bark);opacity:.4;top:72%;right:18%;"></span>

        <div class="hero-block">
            <div class="eyebrow">Your workspace awaits</div>
            <h1 id="signupIntro" class="hero-title">
                Start<br>
                <em>organized.</em><br>
                Stay that way.
            </h1>

            <ul class="feature-list">
                <li class="feature-item">
                    <span class="feature-num">01</span>
                    Move tasks through To Do, Ongoing, and Completed with a single interaction.
                </li>
                <li class="feature-item">
                    <span class="feature-num">02</span>
                    A live open-task count keeps your workload visible at a glance.
                </li>
                <li class="feature-item">
                    <span class="feature-num">03</span>
                    Clean, distraction-free interface — every element earns its place.
                </li>
            </ul>
        </div>

        <p class="right-foot">© Task Dashboard &nbsp;·&nbsp; Built for focus</p>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $("#signupForm").submit(function(e) {
            e.preventDefault();
            if (!this.checkValidity()) { this.reportValidity(); return; }

            const $btn = $("#signupBtn");
            $btn.prop("disabled", true).text("Creating account…");
            $("#result").empty();

            $.ajax({
                url: "<?php echo site_url('auth/do_signup'); ?>",
                type: "POST",
                data: $(this).serialize(),
                success(res) {
                    if (res === "success") {
                        $("#result").html('<div class="ok-msg">Account created! Redirecting to sign in…</div>');
                        setTimeout(() => { window.location.href = "<?php echo site_url('auth/login'); ?>"; }, 1400);
                    } else {
                        $("#result").html(`<div class="err-msg">${res || "Signup failed. Please try again."}</div>`);
                    }
                },
                error() {
                    $("#result").html('<div class="err-msg">Connection error. Please try again.</div>');
                },
                complete() { $btn.prop("disabled", false).text("Create Account"); }
            });
        });
    </script>
</body>
</html>