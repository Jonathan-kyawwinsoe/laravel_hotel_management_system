<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WATI CAW | Book Your Stay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            --bg-1: #0f0e0b;
            --bg-2: #1b1712;
            --gold: #c9a66b;
            --ivory: #f7f3ed;
            --muted: rgba(247, 243, 237, 0.7);
            --glass: rgba(255, 255, 255, 0.06);
            --border: rgba(201, 166, 107, 0.25);
            --shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Manrope', sans-serif;
            color: var(--ivory);
            background: radial-gradient(circle at 15% 20%, #2c241a 0%, #14110d 35%, #0b0a08 100%);
            min-height: 100vh;
        }

        .hero {
            position: relative;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 48px 20px 80px;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(201, 166, 107, 0.08), rgba(0, 0, 0, 0.6));
            z-index: 0;
        }

        .booking-shell {
            position: relative;
            z-index: 1;
            width: min(1100px, 100%);
            display: grid;
            gap: 28px;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 36px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(12px);
        }

        .intro h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(28px, 3vw, 42px);
            margin: 0 0 12px;
            letter-spacing: 0.4px;
        }

        .intro p {
            color: var(--muted);
            line-height: 1.7;
            margin: 0 0 20px;
        }

        .info-card {
            background: rgba(15, 12, 9, 0.6);
            border: 1px solid rgba(201, 166, 107, 0.2);
            border-radius: 18px;
            padding: 18px 20px;
            display: grid;
            gap: 12px;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--muted);
            font-size: 14px;
        }

        .info-row i {
            color: var(--gold);
        }

        form {
            display: grid;
            gap: 18px;
        }

        .field {
            display: grid;
            gap: 8px;
        }

        label {
            font-size: 13px;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            color: var(--muted);
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(16, 14, 12, 0.85);
            color: var(--ivory);
            font-size: 15px;
            outline: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201, 166, 107, 0.15);
        }

        .grid-2 {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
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
            transition: transform 0.2s ease, box-shadow 0.2s ease;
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

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.35);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            background: rgba(201, 166, 107, 0.15);
            color: var(--gold);
        }

        @media (max-width: 960px) {
            .booking-shell {
                grid-template-columns: 1fr;
                padding: 28px;
            }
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
    <div class="hero">
        <div class="booking-shell">
            <div class="intro">
                <span class="badge"><i class="fa-solid fa-crown"></i> Signature Guest Experience</span>
                <h1>Reserve Your Luxury Stay</h1>
                <p>Book your room in minutes with our premium concierge form. Every detail is crafted for comfort,
                    privacy, and elegance.</p>

                <div class="info-card">
                    <div class="info-row"><i class="fa-solid fa-gem"></i> Curated suites & handcrafted service</div>
                    <div class="info-row"><i class="fa-solid fa-shield-heart"></i> Secure booking with flexible updates</div>
                    <div class="info-row"><i class="fa-solid fa-champagne-glasses"></i> Personal welcome amenities</div>
                </div>
            </div>

            <div>
                <form method="POST" action="{{ route('user.booking.store') }}">
                    @csrf
                    <div class="grid-2">
                        <div class="field">
                            <label>Guest Name</label>
                            <input type="text" name="guest_name" value="{{ old('guest_name') }}" placeholder="Full name" required>
                        </div>
                        <div class="field">
                            <label>Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="09xxxxxxxxx" required>
                        </div>
                    </div>

                    <div class="field">
                        <label>Room Type</label>
                        <select name="room_type_id" required>
                            <option value="">Select Room Type</option>
                            @foreach ($roomTypes as $type)
                                <option value="{{ $type->id }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} ({{ number_format($type->price, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Room</label>
                        <select name="room_id" required>
                            <option value="">Select Room</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                    {{ $room->roomName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid-2">
                        <div class="field">
                            <label>Check In</label>
                            <input type="date" name="check_in" value="{{ old('check_in') }}" required>
                        </div>
                        <div class="field">
                            <label>Check Out</label>
                            <input type="date" name="check_out" value="{{ old('check_out') }}" required>
                        </div>
                    </div>

                    <div class="field">
                        <label>Special Request</label>
                        <textarea name="note" rows="3" placeholder="Optional notes">{{ old('note') }}</textarea>
                    </div>

                    <div class="actions">
                        <a class="btn btn-outline" href="{{ route('home') }}">Back Home</a>
                        <button type="submit" class="btn btn-primary">Confirm Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Booking Confirmed',
                text: @json(session('success')),
                confirmButtonColor: '#c9a66b'
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Please check your input',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonColor: '#c9a66b'
            });
        </script>
    @endif
</body>

</html>
