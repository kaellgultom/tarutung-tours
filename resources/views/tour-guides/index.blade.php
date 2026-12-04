
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Local Tour Guides | Tarutung Tours</title>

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

        /* NAVBAR */
        .navbar {
            height: 80px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
            border-bottom: 1px solid #edf0e9;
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
            text-decoration: none;
            color: #103F2F;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #F6A23B;
        }

        /* HERO */
        .page-header {
            background:
                linear-gradient(135deg, #103F2F, #1D5A40);
            color: #FFF9EC;
            padding: 90px 8% 85px;
            text-align: center;
        }

        .page-label {
            color: #F6A23B;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 4px;
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 5vw, 58px);
            margin-bottom: 20px;
        }

        .page-header p {
            color: #D5E2D8;
            max-width: 700px;
            margin: auto;
            line-height: 1.8;
            font-size: 15px;
        }

        /* CONTENT */
        .guide-container {
            max-width: 1250px;
            margin: auto;
            padding: 75px 25px 100px;
        }

        .section-heading {
            margin-bottom: 35px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            margin-bottom: 12px;
        }

        .section-heading p {
            color: #718078;
            line-height: 1.7;
        }

        /* GRID */
        .guide-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 28px;
            align-items: stretch;
        }

        /* CARD */
        .guide-card {
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(16, 63, 47, 0.08);
            border: 1px solid #edf0e9;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .guide-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 18px 45px rgba(16, 63, 47, 0.13);
        }

        /* PHOTO */
        .guide-photo {
            width: 100%;
            height: 320px;
            overflow: hidden;
            background: #E5EDE3;
            position: relative;
        }

        .guide-photo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            transition: transform 0.5s ease;
        }

        .guide-card:hover .guide-photo img {
            transform: scale(1.04);
        }

        /* INFORMATION */
        .guide-info {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .guide-status {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            background: #E7F2E9;
            color: #267044;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .guide-status::before {
            content: "";
            width: 7px;
            height: 7px;
            background: #39A56A;
            border-radius: 50%;
            margin-right: 7px;
        }

        .guide-info h3 {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #103F2F;
        }

        .guide-location {
            color: #D88B28;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 16px;
        }

        .guide-description {
            color: #718078;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 22px;
            min-height: 75px;
        }

        /* DETAILS */
        .guide-details {
            margin-top: auto;
            border-top: 1px solid #EDF0E9;
        }

        .detail-item {
            padding: 14px 0;
            border-bottom: 1px solid #EDF0E9;
            font-size: 13px;
            color: #52675C;
            line-height: 1.7;
        }

        .detail-item strong {
            color: #173F30;
            font-weight: 600;
        }

        /* BUTTON */
        .guide-button {
            display: block;
            margin-top: 22px;
            background: #103F2F;
            color: white;
            text-align: center;
            text-decoration: none;
            padding: 15px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .guide-button:hover {
            background: #247A4B;
            transform: translateY(-2px);
        }

        /* SUCCESS MESSAGE */
        .success-message {
            background: #E7F2E9;
            color: #267044;
            padding: 16px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            font-weight: 600;
        }

        /* EMPTY */
        .empty-message {
            background: white;
            padding: 30px;
            border-radius: 12px;
            color: #718078;
        }

        /* FOOTER */
        footer {
            background: #103F2F;
            color: #D5E2D8;
            padding: 30px 8%;
            text-align: center;
            font-size: 13px;
        }

        /* TABLET */
        @media (max-width: 950px) {
            .guide-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .guide-photo {
                height: 300px;
            }
        }

        /* MOBILE */
        @media (max-width: 600px) {
            .guide-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .navbar {
                padding: 0 5%;
                height: 70px;
            }

            .logo {
                font-size: 21px;
            }

            .back-link {
                font-size: 12px;
            }

            .page-header {
                padding: 65px 6%;
            }

            .guide-container {
                padding: 50px 18px 70px;
            }

            .section-heading h2 {
                font-size: 30px;
            }

            .guide-photo {
                height: 350px;
            }

            .guide-info {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ route('home') }}" class="logo">
            Tarutung<span>Tours.</span>
        </a>

        <a href="{{ route('home') }}" class="back-link">
            ← Kembali ke Beranda
        </a>
    </nav>

    <header class="page-header">
        <div class="page-label">MEET OUR LOCAL EXPERTS</div>

        <h1>Find Your Local Guide.</h1>

        <p>
            Kenali pemandu wisata lokal yang siap menemani perjalananmu,
            memperkenalkan budaya Batak, dan membantu menjelajahi
            keindahan Tarutung serta Tapanuli Utara.
        </p>
    </header>

    <main class="guide-container">

        @if (session('success'))
            <div class="success-message">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="section-heading">
            <h2>Our Tour Guides</h2>
            <p>
                Temukan pendamping perjalanan terbaik untuk pengalaman wisatamu.
            </p>
        </div>

        <div class="guide-grid">

            @forelse ($guides as $guide)

                <article class="guide-card">

                    <div class="guide-photo">
                        @if ($guide->photo)
                            <img
                                src="{{ asset('storage/' . $guide->photo) }}"
                                alt="{{ $guide->name }}"
                            >
                        @else
                            <span>Foto Tour Guide</span>
                        @endif
                    </div>

                    <div class="guide-info">

                        <span class="guide-status">
                            Tersedia
                        </span>

                        <h3>{{ $guide->name }}</h3>

                        <div class="guide-location">
                            📍 {{ $guide->location ?? 'Tarutung, Tapanuli Utara' }}
                        </div>

                        <p class="guide-description">
                            {{ $guide->bio ?? 'Pemandu wisata lokal Tarutung.' }}
                        </p>

                        <div class="guide-details">

                            <div class="detail-item">
                                <strong>Bahasa:</strong>
                                {{ $guide->languages ?? 'Belum dicantumkan' }}
                            </div>

                            <div class="detail-item">
                                <strong>Pengalaman:</strong>
                                {{ $guide->experience_years }} tahun
                            </div>

                            <div class="detail-item">
                                <strong>Harga:</strong>
                                @if ($guide->price_per_day !== null)
                                    Rp {{ number_format((float) $guide->price_per_day, 0, ',', '.') }} / hari
                                @else
                                    Hubungi pemandu
                                @endif
                            </div>

                        </div>

                        <a href="{{ route('guides.show', $guide->id) }}" class="guide-button">
                            Lihat Profil & Booking →
                        </a>

                    </div>
                </article>

            @empty

                <div class="empty-message">
                    Belum ada Tour Guide yang tersedia saat ini.
                </div>

            @endforelse

        </div>

    </main>

    <footer>
        © {{ date('Y') }} Tarutung Tours. All Rights Reserved.
    </footer>

</body>
</html>
