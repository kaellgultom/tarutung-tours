
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Tour Guide | Tarutung Tours</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #FFF9EC;
            color: #173F30;
        }

        .navbar {
            height: 85px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
        }

        .logo {
            font-size: 25px;
            font-weight: 700;
            color: #103F2F;
            text-decoration: none;
        }

        .logo span {
            color: #F6A23B;
        }

        .back-link {
            color: #103F2F;
            text-decoration: none;
            font-weight: 600;
        }

        .page-header {
            background: #103F2F;
            color: #FFF9EC;
            padding: 65px 8%;
            text-align: center;
        }

        .page-header .label {
            color: #F6A23B;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 4px;
            margin-bottom: 15px;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            margin-bottom: 12px;
        }

        .page-header p {
            color: #D5E2D8;
        }

        .booking-container {
            max-width: 1000px;
            margin: 60px auto;
            padding: 0 25px;
            display: grid;
            grid-template-columns: 0.8fr 1.2fr;
            gap: 30px;
            align-items: start;
        }

        .guide-summary,
        .booking-form {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(16, 63, 47, 0.07);
        }

        .guide-summary h2,
        .booking-form h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            margin-bottom: 22px;
        }

        .guide-summary p {
            color: #718078;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .guide-summary strong {
            color: #103F2F;
        }

        .price {
            color: #F09A32;
            font-size: 24px;
            font-weight: 700;
            margin-top: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #DDE5DC;
            border-radius: 7px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #247A4B;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #C0392B;
            font-size: 12px;
            margin-top: 5px;
        }

        .submit-button {
            width: 100%;
            border: none;
            background: #103F2F;
            color: white;
            padding: 15px;
            border-radius: 7px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #1D5A40;
        }

        .notice {
            background: #FFF4DF;
            padding: 13px;
            border-radius: 7px;
            font-size: 12px;
            color: #77551E;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        footer {
            background: #103F2F;
            color: #D5E2D8;
            padding: 30px;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 750px) {
            .booking-container {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 32px;
            }

            .navbar {
                padding: 0 5%;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ route('home') }}" class="logo">
            Tarutung<span>Tours.</span>
        </a>

        <a href="{{ route('guides.show', $guide->id) }}" class="back-link">
            ← Kembali
        </a>
    </nav>

    <header class="page-header">
        <div class="label">PLAN YOUR JOURNEY</div>
        <h1>Book Your Local Guide.</h1>
        <p>Lengkapi informasi berikut untuk mengajukan pemesanan.</p>
    </header>

    <main class="booking-container">

        <section class="guide-summary">
            <h2>Tour Guide Details</h2>

            <p><strong>Nama:</strong><br>{{ $guide->name }}</p>

            <p><strong>Lokasi:</strong><br>{{ $guide->location }}</p>

            <p><strong>Bahasa:</strong><br>{{ $guide->languages }}</p>

            <p><strong>Pengalaman:</strong><br>{{ $guide->experience_years }} tahun</p>

            <div class="price">
                Rp {{ number_format((float) $guide->price_per_day, 0, ',', '.') }}
                <span style="font-size: 12px; color: #718078;">/ hari</span>
            </div>
        </section>

        <section class="booking-form">
            <h2>Booking Information</h2>

            <div class="notice">
                Silakan isi data dengan benar. Pemesanan akan menunggu konfirmasi dari pihak pengelola.
            </div>

            <form action="{{ route('bookings.store', $guide->id) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="customer_name"
                        value="{{ old('customer_name') }}"
                        placeholder="Masukkan nama lengkap" required>
                    @error('customer_name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="customer_email"
                        value="{{ old('customer_email') }}"
                        placeholder="contoh@email.com" required>
                    @error('customer_email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="tel" name="customer_phone"
                        value="{{ old('customer_phone') }}"
                        placeholder="Masukkan nomor telepon" required>
                    @error('customer_phone')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Perjalanan</label>
                    <input type="date" name="booking_date"
                        value="{{ old('booking_date') }}"
                        min="{{ date('Y-m-d') }}" required>
                    @error('booking_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Jumlah Wisatawan</label>
                    <input type="number" name="number_of_people"
                        value="{{ old('number_of_people', 1) }}"
                        min="1" max="100" required>
                    @error('number_of_people')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Catatan Tambahan (Opsional)</label>
                    <textarea name="notes"
                        placeholder="Tuliskan kebutuhan atau permintaan khusus">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="submit-button">
                    Kirim Pemesanan →
                </button>
            </form>
        </section>

    </main>

    <footer>
        © {{ date('Y') }} Tarutung Tours. All Rights Reserved.
    </footer>

</body>
</html>
