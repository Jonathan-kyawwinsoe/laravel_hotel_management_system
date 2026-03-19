<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WATI CAW | Create Account</title>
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
            width: min(1020px, 100%);
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(201, 166, 107, 0.2);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(12px);
        }

        .panel {
            padding: 48px 42px;
            display: grid;
            gap: 16px;
        }

        .panel h2 {
            margin: 0;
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

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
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

        a {
            color: var(--gold);
            text-decoration: none;
        }

        .muted {
            color: var(--muted);
            font-size: 14px;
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
        <div class="panel">
            <h2>Create Your Account</h2>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="grid-2">
                    <div>
                        <label>Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div>
                        <label>Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required>
                    </div>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="grid-2">
                    <div>
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div>
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" required>
                    </div>
                </div>
                <button type="submit">Register</button>
            </form>
            <div class="muted">
                Already have an account? <a href="{{ route('login') }}">Login</a>
            </div>
        </div>
        <div class="brand">
            <h1>WATI CAW</h1>
            <p>Join our curated guest list to unlock priority suites, member-only offers, and effortless booking.</p>
            <p class="muted">Elegant stays. Personalized service. Trusted concierge.</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Registration failed',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonColor: '#c9a66b'
            });
        </script>
    @endif
</body>

</html>
