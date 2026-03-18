<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Audit History</title>
    <style>
        :root {
            --bg: #f6f2e8;
            --card: #fff9f0;
            --ink: #1f1b16;
            --muted: #6b5f55;
            --accent: #c26b2e;
            --accent-2: #2f5d62;
            --border: #e6dccf;
            --chip: #f0e6d8;
            --shadow: 0 12px 30px rgba(31, 27, 22, 0.10);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Georgia", "Times New Roman", serif;
            color: var(--ink);
            background:
                radial-gradient(1000px 500px at 10% -10%, #f8e1c6 0%, transparent 60%),
                radial-gradient(900px 600px at 100% 0%, #d7ebe6 0%, transparent 55%),
                var(--bg);
        }
        .page {
            padding: 40px 20px 64px;
            max-width: 1100px;
            margin: 0 auto;
        }
        .hero {
            background: linear-gradient(135deg, #fff3e0 0%, #f9fbf7 60%, #e2efe9 100%);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            border-radius: 18px;
            padding: 24px;
            display: grid;
            gap: 12px;
        }
        .title {
            font-size: 28px;
            margin: 0;
            letter-spacing: 0.4px;
        }
        .subtitle {
            margin: 0;
            color: var(--muted);
            font-size: 15px;
        }
        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: var(--chip);
            border: 1px solid var(--border);
            font-size: 13px;
            color: var(--muted);
        }
        .chip strong { color: var(--ink); font-weight: 600; }
        .section {
            margin-top: 22px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px;
            box-shadow: var(--shadow);
        }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
            font-size: 14px;
        }
        th {
            background: #f7efe4;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted);
        }
        tr:hover td { background: #fff6e8; }
        .event {
            font-weight: 700;
            color: var(--accent-2);
            text-transform: capitalize;
        }
        .actor {
            display: grid;
            gap: 4px;
        }
        .actor small { color: var(--muted); }
        pre {
            margin: 0;
            white-space: pre-wrap;
            font-family: "Courier New", monospace;
            font-size: 12px;
            background: #fffdf8;
            border: 1px dashed var(--border);
            border-radius: 10px;
            padding: 10px;
            max-height: 220px;
            overflow: auto;
        }
        .empty {
            padding: 28px;
            text-align: center;
            color: var(--muted);
            border: 1px dashed var(--border);
            border-radius: 12px;
            background: #fffaf2;
        }
        .footer {
            margin-top: 14px;
            color: var(--muted);
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="page">
        <section class="hero">
            <h1 class="title">User Audit History</h1>
            <p class="subtitle">Track every change with full context and accountability.</p>
            <div class="meta">
                <span class="chip">User: <strong>{{ $user->name }}</strong></span>
                <span class="chip">ID: <strong>{{ $user->id }}</strong></span>
                <span class="chip">Total Audits: <strong>{{ $audits->count() }}</strong></span>
            </div>
        </section>

        <section class="section">
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Event</th>
                        <th>Old Values</th>
                        <th>New Values</th>
                        <th>Actor</th>
                        <th>Date</th>
                    </tr>
                    @forelse($audits as $audit)
                        <tr>
                            <td class="event">{{ $audit->event }}</td>
                            <td><pre>{{ json_encode($audit->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                            <td><pre>{{ json_encode($audit->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                            <td>
                                <div class="actor">
                                    @if($audit->user)
                                        <strong>{{ $audit->user->name ?? 'User' }}</strong>
                                        <small>ID: {{ $audit->user->id }}</small>
                                    @else
                                        <strong>System</strong>
                                        <small>Automated</small>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $audit->created_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">No audits found for this user yet.</div>
                            </td>
                        </tr>
                    @endforelse
                </table>
            </div>
            <div class="footer">Showing latest activity first.</div>
        </section>
    </div>
</body>
</html>
