
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080d0c">
    <meta name="description" content="DND BUILD AI - Construction Management API">
    <title>DND BUILD AI | API</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #00bfa5;
            --secondary: #00e5c3;
            --background: #080d0c;
            --surface: #101917;
            --text: #ffffff;
            --muted: #8b9a96;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font-family: Inter, Arial, sans-serif;
            overflow: hidden;
        }

        section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        /* Background effects */
        section::before,
        section::after {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.12;
            pointer-events: none;
        }

        section::before {
            background: var(--primary);
            top: -180px;
            left: -150px;
        }

        section::after {
            background: #007d6c;
            bottom: -200px;
            right: -150px;
        }

        .container {
            width: 100%;
            max-width: 700px;
            text-align: center;
            position: relative;
            z-index: 1;
            animation: fadeIn 1s ease forwards;
        }

        .logo {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 5px;
            color: var(--primary);
            margin-bottom: 35px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 16px;
            border: 1px solid rgba(0, 191, 165, 0.2);
            background: rgba(0, 191, 165, 0.07);
            border-radius: 30px;
            color: var(--secondary);
            font-size: 12px;
            margin-bottom: 30px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: var(--secondary);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--secondary);
        }

        h1 {
            font-size: clamp(38px, 8vw, 68px);
            font-weight: 800;
            letter-spacing: -3px;
            line-height: 1.1;
            margin-bottom: 15px;
        }

        h1 span {
            color: var(--primary);
        }

        .subtitle {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.8;
            max-width: 480px;
            margin: 0 auto 35px;
        }

        .api-card {
            display: inline-flex;
            flex-direction: column;
            gap: 12px;
            min-width: 260px;
            padding: 20px 30px;
            background: var(--surface);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 12px;
        }

        .api-label {
            color: var(--muted);
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .api-name {
            color: var(--secondary);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        footer {
            position: absolute;
            bottom: 25px;
            left: 0;
            width: 100%;
            text-align: center;
            color: #58635f;
            font-size: 11px;
            letter-spacing: 1px;
            z-index: 2;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 11px;
            }

            .subtitle {
                font-size: 13px;
            }

            h1 {
                letter-spacing: -2px;
            }
        }
    </style>
</head>

<body>

    <section>
        <main class="container">

            <div class="logo">DND CONSTRUCTION</div>

            {{-- <div class="status">
                <span class="status-dot"></span>
                API SERVER
            </div> --}}

            <h1>DND BUILD <span>AI</span></h1>

            <p class="subtitle">
                Powering smarter construction management through
                intelligent technology, automation, and AI-assisted solutions.
            </p>

            <div class="api-card">
                <span class="api-label">Application Interface</span>
                <span class="api-name">DND BUILD AI API</span>
            </div>

        </main>

        <footer>
            &copy; 2026 DND BUILD AI. ALL RIGHTS RESERVED.
        </footer>
    </section>

</body>
</html>
