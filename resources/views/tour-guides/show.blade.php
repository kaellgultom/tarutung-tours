
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $guide->name }} | Tarutung Tours</title>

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

        .profile-container {
            max-width: 1050px;
            margin: 70px auto;
            padding: 0 25px;
        }

        .profile-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(16, 63, 47, 0.08);
            display: grid;
            grid-template-columns: 380px 1fr;
        }

        .profile-photo {
            min-height: 450px;
            background: #E5EDE3;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #718078;
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            min-height: 450px;
            object-fit: cover;
        }

        .profile-info {
            padding: 45px;
        }

        .status {
            display: inline-block;
            background: #E7F2E9;
            color: #267044;
            padding: 7px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            margin-bottom: 12px;
        }

        .location {
            color: #F09A32;
            margin-bottom: 25px;
        }

        .description {
            color: #718078;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .detail-item {
            padding: 16px 0;
            border-top: 1px solid #E9EDE8;
            color: #52675C;
            font-size: 14px;
        }

        .detail-item strong {
            color: #103F2F;
        }

        .booking-button {
            display: block;
            margin-top: 30px;
            background: #103F2F;
            color: white;
            text-align: center;
            text-decoration: none;
            padding: 15px;
            border-radius: 8px;
            font-weight: 700;
        }

        .booking-button:hover {
            background: #1D5A40;
        }

        footer {
            background: #103F2F;
            color: #D5E2D8;
            text-align: center;
            padding: 30px;
            font-size: 13px;
        }

        @media (max-width: 750px) {
            .profile-card {
                grid-template-columns: 1fr;
            }

            .profile-photo,
            .profile-photo img {
                min-height: 280px;
            }

            .profile-info {
                padding: 30px 25px;
            }

            h1 {
                font-size: 30px;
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

        <a href="{{ route('guides.index') }}" class="back-link">
            ← Kembali
        </a>
    </nav>

    <main class="profile-container">

        <div class="profile-card">

            <div class="profile-photo">
                @if ($guide->photo)
                    <img src="{{ asset('storage/' . $guide->photo) }}"
                         alt="{{ $guide->name }}">
                @else
                    Foto Tour Guide
                @endif
            </div>

            <div class="profile-info">

                <span class="status">Tersedia</span>

                <h1>{{ $guide->name }}</h1>

                <div class="location">
                    📍 {{ $guide->location ?? 'Tarutung, Tapanuli Utara' }}
                </div>

                <p class="description">
                    {{ $guide->bio ?? 'Belum ada deskripsi.' }}
                </p>

                <div class="detail-item">
                    <strong>Nomor Telepon:</strong>
                    {{ $guide->phone ?? 'Belum tersedia' }}
                </div>

                <div class="detail-item">
                    <strong>Email:</strong>
                    {{ $guide->email ?? 'Belum tersedia' }}
                </div>

                <div class="detail-item">
                    <strong>Bahasa:</strong>
                    {{ $guide->languages ?? 'Belum dicantumkan' }}
                </div>

                <div class="detail-item">
                    <strong>Pengalaman:</strong>
                    {{ $guide->experience_years }} tahun
                </div>

                <div class="detail-item">
                    <strong>Harga per Hari:</strong>
                    @if ($guide->price_per_day !== null)
                        Rp {{ number_format((float) $guide->price_per_day, 0, ',', '.') }}
                    @else
                        Hubungi pemandu
                    @endif
                </div>

                <a href="{{ route('bookings.create', $guide->id) }}" class="booking-button">
                    Pesan Tour Guide →
                </a>

            </div>
        </div>

    </main>

    <footer>
        © {{ date('Y') }} Tarutung Tours. All Rights Reserved.
    </footer>

</body>
</html>
