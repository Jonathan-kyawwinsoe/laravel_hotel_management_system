<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WATI CAW | Rate Your Stay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            --dark: #0b0a08;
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
            background: radial-gradient(circle at 20% 20%, #2a241c 0%, #14110d 40%, #080707 100%);
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 48px 20px;
        }

        .panel {
            width: min(760px, 100%);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(201, 166, 107, 0.2);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(12px);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            margin: 0 0 8px;
            font-size: clamp(26px, 3vw, 38px);
        }

        p {
            margin: 0 0 20px;
            color: var(--muted);
        }

        .booking-line {
            display: grid;
            gap: 6px;
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .stars {
            display: flex;
            gap: 8px;
            font-size: 26px;
            margin-bottom: 16px;
        }

        .stars input {
            display: none;
        }

        .stars label {
            cursor: pointer;
            color: rgba(201, 166, 107, 0.35);
            transition: color 0.2s ease;
        }

        .stars input:checked ~ label,
        .stars label:hover,
        .stars label:hover ~ label {
            color: var(--gold);
        }

        textarea {
            width: 100%;
            min-height: 120px;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(10, 9, 7, 0.85);
            color: var(--ivory);
            margin-bottom: 18px;
        }

        .actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            border-radius: 999px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #e1c187, #b4884e);
            color: #1a140b;
            flex: 1;
        }

        .btn-outline {
            background: transparent;
            color: var(--ivory);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .logout-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 20;
        }
    </style>
</head>

<body>
    @auth
        <form method="POST" action="{{ route('logout') }}" class="logout-btn">
            @csrf
            <button type="submit" class="btn btn-outline">Logout</button>
        </form>
    @endauth
    <div class="panel">
        <h1>How Was Your Stay?</h1>
        <p>Your feedback helps us craft unforgettable luxury experiences.</p>

        <div class="booking-line">
            <span>Booking ID: #{{ $booking->id }}</span>
            <span>Room Type: {{ optional($booking->roomType)->name }}</span>
            <span>Dates: {{ $booking->check_in }} - {{ $booking->check_out }}</span>
        </div>

        <form method="POST" action="{{ route('user.booking.rate.store', $booking->id) }}">
            @csrf
            <div class="stars">
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" id="star-{{ $i }}" name="rating" value="{{ $i }}"
                        {{ optional($booking->rating)->rating == $i ? 'checked' : '' }}>
                    <label for="star-{{ $i }}"><i class="fa-solid fa-star"></i></label>
                @endfor
            </div>

            <textarea name="comment" placeholder="Share a few thoughts (optional)">{{ optional($booking->rating)->comment }}</textarea>

            <div class="actions">
                <a class="btn btn-outline" href="{{ route('home') }}">Back Home</a>
                <button type="submit" class="btn btn-primary">Submit Rating</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Thank you!',
                text: @json(session('success')),
                confirmButtonColor: '#c9a66b'
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Please select a rating',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonColor: '#c9a66b'
            });
        </script>
    @endif
</body>

</html>
