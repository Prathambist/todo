<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Task Dashboard</title>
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
            --danger: #b94040;
            --danger-bg: #fdf0f0;
        }

        body {
            min-height: 100vh;
            background: var(--cream);
            color: var(--ink);
            font-family: 'Figtree', sans-serif;
            font-weight: 300;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── Left panel ── */
        .left-panel {
            background: var(--linen);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 52px 56px;
            overflow: hidden;
            border-right: 1px solid var(--sand);
        }

        .circle-deco {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .brand {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 12px;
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

        .hero-block {
            position: relative;
            z-index: 2;
        }

        .eyebrow {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--terra);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .eyebrow::before {
            content: '';
            width: 30px;
            height: 1px;
            background: var(--terra);
            flex-shrink: 0;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 4.2vw, 5rem);
            font-weight: 300;
            line-height: 1.06;
            color: var(--ink);
            margin-bottom: 24px;
            letter-spacing: -0.01em;
        }

        .hero-title em {
            font-style: italic;
            color: var(--terra);
        }

        .hero-copy {
            font-size: 0.93rem;
            line-height: 1.8;
            color: var(--soil);
            max-width: 360px;
        }

        .left-foot {
            position: relative;
            z-index: 2;
            font-size: 0.76rem;
            color: var(--bark);
            letter-spacing: 0.04em;
        }

        /* ── Right / form panel ── */
        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 52px 48px;
        }

        .form-wrap { width: 100%; max-width: 360px; }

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

        .field { margin-bottom: 22px; }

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
            margin-top: 6px;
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

        .divider-row::before, .divider-row::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--sand);
        }

        .switch-row {
            text-align: center;
            font-size: 0.87rem;
            color: var(--ink-muted);
        }

        .switch-row a {
            color: var(--terra);
            font-weight: 500;
            text-decoration: none;
            border-bottom: 1px solid rgba(201,106,58,0);
            transition: border-color 0.2s;
        }

        .switch-row a:hover { border-color: var(--terra); }

        .result-area { min-height: 50px; margin-top: 14px; }

        .err-msg {
            padding: 13px 16px;
            background: var(--danger-bg);
            border: 1px solid rgba(185,64,64,0.18);
            border-radius: 4px;
            color: var(--danger);
            font-size: 0.86rem;
            line-height: 1.5;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-title  { animation: fadeUp 0.45s ease both; }
        .form-sub    { animation: fadeUp 0.45s 0.05s ease both; }
        .field       { animation: fadeUp 0.45s ease both; }
        .field:nth-child(1) { animation-delay: 0.1s; }
        .field:nth-child(2) { animation-delay: 0.16s; }
        .submit-btn  { animation: fadeUp 0.45s 0.22s ease both; }
        .divider-row { animation: fadeUp 0.45s 0.26s ease both; }
        .switch-row  { animation: fadeUp 0.45s 0.30s ease both; }

        @media (max-width: 820px) {
            body { grid-template-columns: 1fr; }
            .left-panel { padding: 36px 30px 40px; border-right: none; border-bottom: 1px solid var(--sand); }
            .hero-title { font-size: 2.8rem; }
            .right-panel { padding: 44px 30px; }
        }
    </style>
</head>
<body>

    <!-- Left hero -->
    <section class="left-panel" aria-labelledby="loginIntro">
        <!-- Decorative concentric circles -->
        <span class="circle-deco" style="width:500px;height:500px;border:1px solid var(--sand);top:30%;left:28%;"></span>
        <span class="circle-deco" style="width:340px;height:340px;border:1px solid var(--bark);opacity:.5;top:38%;left:36%;"></span>
        <span class="circle-deco" style="width:14px;height:14px;background:var(--terra);opacity:.3;top:24%;left:22%;"></span>
        <span class="circle-deco" style="width:8px;height:8px;background:var(--bark);top:66%;left:76%;"></span>
        <span class="circle-deco" style="width:20px;height:20px;border:2px solid var(--bark);opacity:.4;top:70%;left:16%;"></span>

        <div class="brand">
            <span class="brand-mark">T</span>
            <span class="brand-name">Task Dashboard</span>
        </div>

        <div class="hero-block">
            <div class="eyebrow">Welcome back</div>
            <h1 id="loginIntro" class="hero-title">
                Your work,<br>
                <em>waiting</em><br>
                for you.
            </h1>
            <p class="hero-copy">Sign in to pick up exactly where you left off — your tasks, statuses, and priorities all in one place.</p>
        </div>

        <p class="left-foot">© Task Dashboard &nbsp;·&nbsp; Built for focus</p>
    </section>

    <!-- Right form -->
    <section class="right-panel" aria-labelledby="loginFormTitle">
        <div class="form-wrap">
            <h2 id="loginFormTitle" class="form-title">Sign in</h2>
            <p class="form-sub">Enter your credentials to continue.</p>

            <form id="loginForm" novalidate>
                <div class="field">
                    <label for="email" class="field-label">Email address</label>
                    <input type="email" id="email" name="email" class="field-input" placeholder="you@example.com" autocomplete="email" required>
                </div>
                <div class="field">
                    <label for="password" class="field-label">Password</label>
                    <input type="password" id="password" name="password" class="field-input" placeholder="••••••••" autocomplete="current-password" required>
                </div>
                <button id="loginBtn" class="submit-btn" type="submit">Sign In</button>
            </form>

            <div id="error" class="result-area" aria-live="polite"></div>

            <div class="divider-row">or</div>
            <p class="switch-row">New here? <a href="<?php echo site_url('auth/signup'); ?>">Create an account</a></p>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $("#loginForm").submit(function(e) {
            e.preventDefault();
            if (!this.checkValidity()) { this.reportValidity(); return; }

            const $btn = $("#loginBtn");
            $btn.prop("disabled", true).text("Signing in…");
            $("#error").empty();

            $.ajax({
                url: "<?php echo site_url('auth/do_login'); ?>",
                type: "POST",
                data: $(this).serialize(),
                success(res) {
                    if (res === "success") {
                        window.location.href = "<?php echo site_url('dashboard'); ?>";
                    } else {
                        $("#error").html(`<div class="err-msg">${res || "Invalid credentials. Please try again."}</div>`);
                    }
                },
                error() {
                    $("#error").html('<div class="err-msg">Connection error. Please try again.</div>');
                },
                complete() { $btn.prop("disabled", false).text("Sign In"); }
            });
        });
    </script>
</body>
</html>