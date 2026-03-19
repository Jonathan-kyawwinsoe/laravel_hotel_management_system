<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WATI CAW | Sign In</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --gold: #c9a66b;
            --ivory: #f7f3ed;
            --muted: rgba(247, 243, 237, 0.7);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Manrope', sans-serif;
            color: var(--ivory);
            background: radial-gradient(circle at 20% 20%, #2b241a 0%, #15110c 38%, #0c0a08 100%);
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 40px 20px;
        }

        .card {
            width: min(960px, 100%);
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(201, 166, 107, 0.2);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(12px);
        }

        .brand {
            padding: 48px 42px;
            background: linear-gradient(135deg, rgba(201, 166, 107, 0.08), rgba(0, 0, 0, 0.6));
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(28px, 4vw, 44px);
            margin: 0 0 12px;
        }

        .brand p {
            color: var(--muted);
            line-height: 1.7;
            margin: 0 0 18px;
        }

        .panel {
            padding: 48px 42px;
            display: grid;
            gap: 16px;
        }

        label {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: var(--muted);
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(10, 9, 7, 0.85);
            color: var(--ivory);
        }

        button {
            border: none;
            padding: 12px 18px;
            border-radius: 999px;
            font-weight: 600;
            background: linear-gradient(135deg, #e1c187, #b4884e);
            color: #1a140b;
            cursor: pointer;
            margin-top: 12px;
        }

        .muted {
            color: var(--muted);
            font-size: 14px;
        }

        a {
            color: var(--gold);
            text-decoration: none;
        }

        @media (max-width: 900px) {
            .card {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="brand">
            <h1>WATI CAW</h1>
            <p>Welcome back. Step into a refined booking experience built for guests who expect the exceptional.</p>
            <p class="muted">Luxury stays. Effortless check-in. Personalized service.</p>
        </div>
        <div class="panel">
            <h2>Sign In</h2>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit">Login</button>
            </form>
            <div class="muted">
                Don’t have an account? <a href="{{ route('register') }}">Create one</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login failed',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonColor: '#c9a66b'
            });
        </script>
    @endif
</body>

</html>
