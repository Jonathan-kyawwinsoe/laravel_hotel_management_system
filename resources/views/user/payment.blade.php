<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WATI CAW | Secure Payment</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            --gold: #c9a66b;
            --ivory: #f7f3ed;
            --muted: rgba(247, 243, 237, 0.7);
            --glass: rgba(255, 255, 255, 0.06);
            --border: rgba(201, 166, 107, 0.25);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Manrope', sans-serif;
            color: var(--ivory);
            background: radial-gradient(circle at 12% 18%, #2c241a 0%, #14110d 38%, #0b0a08 100%);
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 48px 20px;
        }

        .shell {
            width: min(980px, 100%);
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 26px;
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 32px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(12px);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            margin: 0 0 10px;
            font-size: clamp(26px, 3vw, 40px);
        }

        p {
            margin: 0 0 16px;
            color: var(--muted);
        }

        .summary {
            background: rgba(12, 10, 8, 0.7);
            border: 1px solid rgba(201, 166, 107, 0.2);
            border-radius: 18px;
            padding: 18px;
            display: grid;
            gap: 10px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: var(--muted);
        }

        .summary-total {
            font-size: 22px;
            font-weight: 600;
            color: var(--ivory);
        }

        form {
            display: grid;
            gap: 16px;
        }

        label {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: var(--muted);
        }

        input,
        select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(12, 10, 8, 0.85);
            color: var(--ivory);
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

        @media (max-width: 900px) {
            .shell {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="shell">
        <div>
            <h1>Luxury Payment</h1>
            <p>Complete your reservation with a secure payment. Our concierge team will verify your payment shortly.</p>

            <div class="summary">
                <div class="summary-row"><span>Booking ID</span><span>#{{ $booking->id }}</span></div>
                <div class="summary-row"><span>Room Type</span><span>{{ optional($booking->roomType)->name }}</span></div>
                <div class="summary-row"><span>Check In</span><span>{{ $booking->check_in }}</span></div>
                <div class="summary-row"><span>Check Out</span><span>{{ $booking->check_out }}</span></div>
                <div class="summary-row summary-total"><span>Total</span><span>${{ number_format($amount, 2) }}</span></div>
            </div>
        </div>

        <div>
            <form method="POST" action="{{ route('user.payment.store', $booking->id) }}" enctype="multipart/form-data">
                @csrf
                <div>
                    <label>Payment Method</label>
                    <select name="payment_method" required>
                        <option value="">Select Method</option>
                        <option value="kbzpay">KBZPay</option>
                        <option value="cbpay">CB Pay</option>
                        <option value="wavepay">WavePay</option>
                        <option value="cash">Cash at Counter</option>
                        <option value="card">Credit / Debit Card</option>
                    </select>
                </div>

                <div>
                    <label>Transaction ID (Optional)</label>
                    <input type="text" name="transaction_id" placeholder="e.g. 123456789">
                </div>

                <div>
                    <label>Upload Payment Slip (Optional)</label>
                    <input type="file" name="payment_slip">
                </div>

                <div class="actions">
                    <a class="btn btn-outline" href="{{ route('user.booking.create') }}">Back</a>
                    <button class="btn btn-primary" type="submit">Submit Payment</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
