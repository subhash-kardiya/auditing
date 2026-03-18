<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teacher Panel</title>
    <style>
        :root {
            --bg: #eef3f1;
            --ink: #16211f;
            --muted: #586b67;
            --accent: #1f6f5c;
            --accent-2: #8a4f2d;
            --card: #f8fffc;
            --border: #d7e6e1;
            --shadow: 0 12px 30px rgba(16, 30, 27, 0.12);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Cormorant Garamond", "Georgia", serif;
            color: var(--ink);
            background:
                radial-gradient(900px 500px at 0% 0%, #d8f0e7 0%, transparent 55%),
                radial-gradient(900px 600px at 100% 0%, #f4e1d6 0%, transparent 55%),
                var(--bg);
        }
        .page { padding: 36px 20px 60px; max-width: 1200px; margin: 0 auto; }
        .hero {
            background: linear-gradient(135deg, #e7f5ef 0%, #f7fff8 60%, #f9efe6 100%);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow);
            padding: 22px;
            display: grid;
            gap: 10px;
        }
        h1 { margin: 0; font-size: 30px; }
        .sub { margin: 0; color: var(--muted); font-size: 15px; }
        .meta { display: flex; flex-wrap: wrap; gap: 10px; }
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #e8f4f0;
            border: 1px solid var(--border);
            font-size: 13px;
        }
        .actions { margin-top: 10px; display: flex; gap: 10px; }
        .btn {
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: linear-gradient(135deg, #bfe5d8, #93cfc0);
            color: #173c33;
            font-weight: 700;
            cursor: pointer;
        }
        .btn.secondary { background: #fff; color: var(--accent-2); }
        .panel {
            margin-top: 20px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px;
            box-shadow: var(--shadow);
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 820px; }
        th, td { padding: 12px 14px; border-bottom: 1px solid var(--border); text-align: left; }
        th {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted);
            background: #eef7f3;
        }
        tr:hover td { background: #f2fbf7; }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #fff;
            font-family: inherit;
        }
        .row-actions { display: flex; gap: 8px; align-items: center; }
        .link { color: var(--accent-2); text-decoration: none; font-weight: 600; }
        .status { margin-top: 10px; color: var(--accent); font-weight: 600; }
    </style>
</head>
<body>
    <div class="page">
        <section class="hero">
            <h1>Teacher Panel</h1>
            <p class="sub">Update student records and record audit trails.</p>
            <div class="meta">
                <span class="chip">Role: <strong>Teacher</strong></span>
                <span class="chip">Logged in: <strong>{{ auth()->user()->name }}</strong></span>
            </div>
            <div class="actions">
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn secondary" type="submit">Logout</button>
                </form>
            </div>
        </section>

        <section class="panel">
            <h2>Students</h2>
            @if(session('status'))
                <div class="status">{{ session('status') }}</div>
            @endif
            <div style="margin: 12px 0 18px;">
                <form method="post" action="{{ route('students.store') }}" style="display: grid; gap: 10px; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); align-items: end;">
                    @csrf
                    <div>
                        <label>Name</label>
                        <input type="text" name="name" placeholder="New student name" required>
                    </div>
                    <div>
                        <label>Email</label>
                        <input type="email" name="email" placeholder="student@example.com" required>
                    </div>
                    <div>
                        <button class="btn" type="submit">Create Student</button>
                    </div>
                </form>
            </div>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>
                                <input type="text" name="name" value="{{ $student->name }}" form="student-{{ $student->id }}">
                            </td>
                            <td>
                                <input type="email" name="email" value="{{ $student->email }}" form="student-{{ $student->id }}">
                            </td>
                            <td>
                                    <div class="row-actions">
                                        <form id="student-{{ $student->id }}" method="post" action="{{ route('students.update', $student) }}">
                                            @csrf
                                            @method('PUT')
                                            <button class="btn" type="submit">Update</button>
                                        </form>
                                        <a class="link" href="{{ route('students.history', $student) }}">History</a>
                                    </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No students found.</td>
                        </tr>
                    @endforelse
                </table>
            </div>
        </section>
    </div>
</body>
</html>
