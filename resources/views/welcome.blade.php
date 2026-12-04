
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarutung Tours - Explore The Beauty of North Sumatra</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --forest: #123D2B;
            --green: #247A4B;
            --orange: #F4A340;
            --cream: #FFF8E9;
            --white: #FFFFFF;
            --text: #26382D;
            --muted: #718075;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--cream);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            height: 82px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--white);
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: var(--forest);
        }

        .logo span {
            color: var(--orange);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: var(--green);
        }

        .nav-button {
            background: var(--forest);
            color: white;
            padding: 12px 22px;
            border-radius: 30px;
        }

        .hero {
    min-height: 650px;
    display: flex;
    align-items: center;
    padding: 80px 8%;
    color: white;
    background:
        linear-gradient(90deg, rgba(10,35,24,.88), rgba(10,35,24,.25)),
        url('/images/destinations/hutaginjang.jpg')
        center/cover no-repeat;
}

        .hero-content {
            max-width: 700px;
        }

        .hero-label {
            color: var(--orange);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 6vw, 76px);
            line-height: 1.12;
            margin-bottom: 24px;
        }

        .hero h1 span {
            color: var(--orange);
        }

        .hero p {
            max-width: 560px;
            color: #F1F1F1;
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 34px;
        }

        .primary-button {
            display: inline-block;
            background: var(--orange);
            color: var(--forest);
            padding: 15px 27px;
            border-radius: 30px;
            font-weight: 800;
            transition: .3s;
        }

        .primary-button:hover {
            background: white;
            transform: translateY(-3px);
        }

        .section {
            padding: 90px 8%;
        }

        .section-label {
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 13px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--forest);
            font-size: clamp(30px, 4vw, 43px);
            margin-bottom: 16px;
        }

        .section-description {
            color: var(--muted);
            line-height: 1.8;
            max-width: 650px;
        }

        .destination-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 40px;
        }

        .destination-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(18,61,43,.07);
            transition: .3s;
        }

        .destination-card:hover {
            transform: translateY(-7px);
        }

        .destination-card img {
            width: 100%;
            height: 235px;
            object-fit: cover;
        }

        .destination-info {
            padding: 24px;
        }

        .destination-info h3 {
            color: var(--forest);
            font-size: 19px;
            margin-bottom: 10px;
        }

        .destination-info p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .about {
            background: #EAF1E8;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-image {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 20px;
        }

        .about-text p {
            color: var(--muted);
            line-height: 1.9;
            margin-bottom: 20px;
        }

        .guide-section {
            text-align: center;
        }

        .guide-box {
            margin-top: 35px;
            background: var(--forest);
            color: white;
            padding: 55px 30px;
            border-radius: 22px;
        }

        .guide-box h2 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            margin-bottom: 15px;
        }

        .guide-box p {
            color: #D7E4D9;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        footer {
            background: #0D2E20;
            color: white;
            padding: 35px 8%;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }

        footer p {
            color: #B9C9BE;
            font-size: 13px;
        }

        @media(max-width: 850px) {
            .navbar {
                padding: 0 5%;
            }

            .nav-links {
                gap: 13px;
                font-size: 12px;
            }

            .destination-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .about {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .navbar {
                height: auto;
                padding: 20px 5%;
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .nav-links {
                flex-wrap: wrap;
            }

            .hero {
                min-height: 550px;
                padding: 65px 6%;
            }

            .hero p {
                font-size: 15px;
            }

            .section {
                padding: 65px 6%;
            }

            .destination-grid {
                grid-template-columns: 1fr;
            }

            .about-image {
                height: 280px;
            }

            footer {
                flex-direction: column;
            }
        }

/* ==============================
   TOUR GUIDE SECTION
============================== */

.guide-section {
    background: #103F2F;
    color: #FFF9EC;
    padding: 110px 8%;
}

.guide-content {
    max-width: 1100px;
    margin: 0 auto;
}

.guide-label {
    color: #F6A23B;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 4px;
    margin-bottom: 25px;
}

.guide-content h2 {
    font-family: Georgia, serif;
    font-size: clamp(38px, 5vw, 64px);
    line-height: 1.15;
    max-width: 700px;
    margin-bottom: 25px;
}

.guide-content h2 span {
    color: #F6A23B;
    display: block;
}

.guide-description {
    color: #D5E2D8;
    font-size: 16px;
    line-height: 1.9;
    max-width: 650px;
    margin-bottom: 45px;
}

.guide-benefits {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin-bottom: 40px;
}

.guide-benefit {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 25px 20px;
    background: #194C39;
    border: 1px solid #35664F;
    border-radius: 12px;
}

.benefit-icon {
    color: #F6A23B;
    font-size: 22px;
    font-weight: bold;
}

.guide-benefit h3 {
    color: #FFF9EC;
    font-size: 16px;
    margin-bottom: 10px;
}

.guide-benefit p {
    color: #C4D5C9;
    font-size: 13px;
    line-height: 1.7;
}

.guide-button {
    display: inline-block;
    background: #F6A23B;
    color: #103F2F;
    text-decoration: none;
    padding: 16px 28px;
    border-radius: 50px;
    font-weight: 700;
    transition: 0.3s;
}

.guide-button:hover {
    background: #FFC16D;
    transform: translateY(-3px);
}

.guide-note {
    margin-top: 35px;
    color: #A9C0AE;
    font-size: 10px;
    letter-spacing: 3px;
}

/* RESPONSIVE TOUR GUIDE */

@media (max-width: 768px) {
    .guide-section {
        padding: 75px 7%;
    }

    .guide-benefits {
        grid-template-columns: 1fr;
    }

    .guide-content h2 {
        font-size: 40px;
    }
}

    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="#" class="logo">Tarutung<span>Tours.</span></a>

        <div class="nav-links">
            <a href="#">Beranda</a>
            <a href="#destinasi">Destinasi</a>
            <a href="#tentang">Tentang</a>
            <a href="{{ route('guides.index') }}">Tour Guide</a>
        </div>
    </nav>

    <!-- HERO -->
    <header class="hero">
        <div class="hero-content">
            <div class="hero-label">EXPLORE NORTH SUMATRA</div>

            <h1>
                Discover The
                <span>Beauty</span> of
                Tarutung.
            </h1>

            <p>
                Temukan keindahan alam, kekayaan budaya, dan
                pengalaman wisata yang tak terlupakan di Tarutung,
                Tapanuli Utara, Sumatera Utara.
            </p>

            <a href="#destinasi" class="primary-button">
                Explore Destinations →
            </a>
        </div>
    </header>

    <!-- DESTINATIONS -->
    <section class="section" id="destinasi">
        <div class="section-label">EXPLORE THE AREA</div>

        <h2 class="section-title">
            Discover Amazing Destinations
        </h2>

        <p class="section-description">
            Jelajahi berbagai destinasi menarik di Tarutung dan
            sekitarnya. Nikmati keindahan alam dan pengalaman
            budaya khas Sumatera Utara.
        </p>


<div class="destination-grid">

    <!-- SALIB KASIH -->
    <article class="destination-card">
        <img
            src="{{ asset('images/destinations/salib-kasih.jpg') }}"
            alt="Salib Kasih Siatas Barita"
        >

        <div class="destination-info">
            <h3>Salib Kasih</h3>

            <p>
                Destinasi wisata rohani di Siatas Barita
                dengan panorama perbukitan dan suasana alam
                yang menenangkan.
            </p>
        </div>
    </article>

    <!-- AIR SODA -->
    <article class="destination-card">
        <img
            src="{{ asset('images/destinations/air-soda.jpg') }}"
            alt="Pemandian Air Soda Parbubu Tarutung"
        >

        <div class="destination-info">
            <h3>Pemandian Air Soda</h3>

            <p>
                Nikmati pengalaman unik berendam di mata air soda
                alami yang menjadi salah satu daya tarik
                wisata Tarutung.
            </p>
        </div>
    </article>

    <!-- SIPOHOLON -->
    <article class="destination-card">
        <img
            src="{{ asset('images/destinations/sipoholon.jpg') }}"
            alt="Pemandian Air Panas Sipoholon"
        >

        <div class="destination-info">
            <h3>Air Panas Sipoholon</h3>

            <p>
                Nikmati pemandian air panas alami dengan
                panorama bukit kapur dan bentang alam
                yang unik di Sipoholon.
            </p>
        </div>
    </article>

    <!-- HUTAGINJANG -->
    <article class="destination-card">
        <img
            src="{{ asset('images/destinations/hutaginjang.jpg') }}"
            alt="Panorama Hutaginjang Danau Toba"
        >

        <div class="destination-info">
            <h3>Panorama Hutaginjang</h3>

            <p>
                Nikmati pemandangan Danau Toba dari kawasan
                dataran tinggi dengan panorama alam
                yang menakjubkan.
            </p>
        </div>
    </article>

</div>

    </section>

    <!-- ABOUT -->
    <section class="section about" id="tentang">

        <div>
            <img
                    class="about-image"
                    src="{{ asset('images/destinations/tarutung-panorama.jpg') }}"
                    alt="Panorama alam Tarutung dan Tapanuli Utara">
        </div>

        <div class="about-text">
            <div class="section-label">ABOUT TARUTUNG</div>

            <h2 class="section-title">
                A Journey Into Nature & Culture
            </h2>

            <p>
                Tarutung merupakan salah satu daerah di Kabupaten
                Tapanuli Utara, Sumatera Utara, yang memiliki
                kekayaan alam dan budaya Batak.
            </p>

            <p>
                Melalui Tarutung Tours, kami ingin membantu wisatawan
                menemukan destinasi menarik serta mengenal pengalaman
                wisata lokal bersama pemandu wisata.
            </p>

            <a href="#guide" class="primary-button">
                Meet Our Tour Guides →
            </a>
        </div>

    </section>

    <!-- TOUR GUIDE -->
  
<!-- TOUR GUIDE -->
<section class="guide-section" id="guide">

    <div class="guide-content">

        <div class="guide-label">
            DISCOVER WITH LOCAL EXPERTS
        </div>

        <h2>
            Make Your Journey
            <span>More Meaningful.</span>
        </h2>

        <p class="guide-description">
            Perjalanan yang berkesan dimulai dengan pengalaman
            yang tepat. Temukan pemandu wisata lokal yang mengenal
            Tarutung, budaya Batak, dan keindahan Tapanuli Utara.
        </p>

        <div class="guide-benefits">

            <div class="guide-benefit">
                <div class="benefit-icon">01</div>
                <div>
                    <h3>Local Knowledge</h3>
                    <p>Mengenal destinasi dan budaya lokal.</p>
                </div>
            </div>

            <div class="guide-benefit">
                <div class="benefit-icon">02</div>
                <div>
                    <h3>Personal Experience</h3>
                    <p>Pengalaman perjalanan lebih personal.</p>
                </div>
            </div>

            <div class="guide-benefit">
                <div class="benefit-icon">03</div>
                <div>
                    <h3>Easy Booking</h3>
                    <p>Temukan dan pesan pemandu dengan mudah.</p>
                </div>
            </div>

        </div>

        <a href="{{ route('guides.index') }}" class="guide-button">
            
        
        Find Your Local Guide →
        </a>

        <div class="guide-note">
            EXPLORE TARUTUNG WITH LOCAL PEOPLE
        </div>

    </div>

</section>


    <!-- FOOTER -->
    <footer>
        <div>
            <strong>Tarutung Tours.</strong>
            <p>Explore the beauty of North Sumatra.</p>
        </div>

        <p>© {{ date('Y') }} Tarutung Tours. All Rights Reserved.</p>
    </footer>

</body>
</html>
