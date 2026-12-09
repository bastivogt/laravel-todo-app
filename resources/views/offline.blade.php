<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#7952B3">
    <title>Offline – Laravel Todo</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        /* Eigenständiges Bootstrap-inspiriertes Styling, damit die Seite auch ohne geladenes CSS perfekt aussieht */
        :root {
            --bs-purple: #7952B3;
            --bs-purple-dark: #563D7C;
            --laravel-red: #FF2D20;
            --bs-body-bg: #F8F9FA;
            --bs-body-color: #212529;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .card {
            background: #FFFFFF;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.08);
            max-width: 420px;
            width: 100%;
            padding: 2.25rem 2rem;
            text-align: center;
        }
        .icon-badge {
            width: 72px;
            height: 72px;
            margin: 0 auto 1.25rem;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--bs-purple), var(--bs-purple-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(121, 82, 179, 0.25);
        }
        .badge-status {
            display: inline-block;
            padding: 0.35em 0.75em;
            font-size: 0.75rem;
            font-weight: 600;
            color: #FFFFFF;
            background-color: var(--laravel-red);
            border-radius: 50rem;
            margin-bottom: 0.75rem;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }
        h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 0.5rem;
        }
        p {
            color: #6C757D;
            font-size: 0.95rem;
            line-height: 1.5;
            margin: 0 0 1.75rem;
        }
        .btn-primary {
            display: inline-block;
            width: 100%;
            padding: 0.75rem 1.25rem;
            font-size: 1rem;
            font-weight: 600;
            color: #FFFFFF;
            background-color: var(--bs-purple);
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background-color 0.15s ease-in-out;
        }
        .btn-primary:hover {
            background-color: var(--bs-purple-dark);
        }
        .btn-primary:active {
            transform: scale(0.99);
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="icon-badge" aria-hidden="true">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="1" y1="1" x2="23" y2="23"></line>
                <path d="M16.72 11.06A10.94 10.94 0 0 1 19 12.55"></path>
                <path d="M5 12.55a10.94 10.94 0 0 1 5.17-2.39"></path>
                <path d="M10.71 5.05A16 16 0 0 1 22.58 9"></path>
                <path d="M1.42 9a15.91 15.91 0 0 1 4.7-2.88"></path>
                <path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path>
                <line x1="12" y1="20" x2="12.01" y2="20"></line>
            </svg>
        </div>

        <span class="badge-status">Keine Verbindung</span>
        <h1>Du bist gerade offline</h1>
        <p>Deine Aufgaben können ohne Internetverbindung nicht synchronisiert werden. Prüfe deine Verbindung und versuche es erneut.</p>

        <button type="button" class="btn-primary" onclick="window.location.reload()">
            Erneut versuchen
        </button>
    </main>

    <script>
        // Automatisch neu laden, sobald das Gerät wieder online ist
        window.addEventListener('online', () => window.location.reload());
    </script>
</body>
</html>
