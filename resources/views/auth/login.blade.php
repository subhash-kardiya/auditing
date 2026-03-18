<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Demo Login</title>
    <style>
        :root {
            --bg: #f2efe8;
            --ink: #1f1b16;
            --muted: #6b5f55;
            --accent: #b34c1d;
            --accent-2: #2f5d62;
            --card: #fff8ef;
            --border: #e6dccf;
            --shadow: 0 14px 32px rgba(31, 27, 22, 0.12);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Cormorant Garamond", "Georgia", serif;
            color: var(--ink);
            background:
                radial-gradient(900px 500px at 0% 0%, #f8e1c6 0%, transparent 55%),
                radial-gradient(900px 600px at 100% 0%, #d6ece7 0%, transparent 55%),
                var(--bg);
        }
        .page {
            min-height: 100vh;
            padding: 50px 20px;
            display: grid;
            place-items: center;
        }
        .wrap {
            width: min(960px, 100%);
            display: grid;
            gap: 24px;
        }
        .hero {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow);
            padding: 26px;
        }
        h1 { margin: 0 0 8px; font-size: 34px; }
        p { margin: 0; color: var(--muted); }
        .cards {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        }
        .card {
            background: #fffdf8;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px;
            box-shadow: var(--shadow);
            display: grid;
            gap: 12px;
        }
        .card h2 { margin: 0; font-size: 22px; }
        .card p { font-size: 14px; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: linear-gradient(135deg, #f4c89d, #f2a76d);
            color: #2b1b10;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .btn.alt {
            background: linear-gradient(135deg, #c7e3df, #9ec6c9);
            color: #153438;
        }
        .seed {
            margin-top: 6px;
            font-size: 13px;
            color: var(--muted);
        }
        .note {
            font-size: 12px;
            color: var(--muted);
            margin-top: 14px;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="wrap">
            <section class="hero">
                <h1>Demo Login</h1>
                <p>Pick a role to enter the panel and start auditing student changes.</p>
            </section>

            <section class="cards">
                <div class="card">
                    <h2>Admin Panel</h2>
                    <p>Full control. Update student data and see audit trail.</p>
                    <form method="post" action="{{ route('demo.login', ['role' => 'admin']) }}">
                        @csrf
                        <button class="btn" type="submit">Login as Admin</button>
                    </form>
                    <div class="seed">Seed user: admin@example.com</div>
                </div>

                <div class="card">
                    <h2>Teacher Panel</h2>
                    <p>Limited control. Update student data with your audit name.</p>
                    <form method="post" action="{{ route('demo.login', ['role' => 'teacher']) }}">
                        @csrf
                        <button class="btn alt" type="submit">Login as Teacher</button>
                    </form>
                    <div class="seed">Seed user: teacher@example.com</div>
                </div>
            </section>

            <div class="note">This demo login skips password entry and logs in seeded users directly.</div>
        </div>
    </div>
</body>
</html>
