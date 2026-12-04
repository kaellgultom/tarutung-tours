
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tour Guide | Tarutung Tours</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #FFF9EC;
            color: #103F2F;
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            position: fixed;
            width: 270px;
            height: 100vh;
            background: #103F2F;
            padding: 30px 22px;
            color: white;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 55px;
        }

        .logo span {
            color: #F6A23B;
        }

        .menu-label {
            font-size: 11px;
            letter-spacing: 2px;
            color: #C5D8CE;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #247A4B;
        }

        .main {
            margin-left: 270px;
            padding: 45px;
        }

        h1, h2 {
            font-family: 'Playfair Display', serif;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .admin-label {
            background: #E7F2E9;
            color: #247A4B;
            padding: 12px 22px;
            border-radius: 30px;
            font-weight: 700;
        }

        .form-card {
            background: white;
            padding: 32px;
            border-radius: 16px;
            max-width: 950px;
            box-shadow: 0 8px 25px rgba(0,0,0,.04);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 600;
            font-size: 14px;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #D9E1DA;
            border-radius: 7px;
            font: inherit;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, textarea:focus, select:focus {
            outline: 2px solid #247A4B;
            border-color: transparent;
        }

        .error {
            color: #B42318;
            font-size: 13px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .save-button {
            background: #247A4B;
            color: white;
            border: 0;
            padding: 13px 22px;
            border-radius: 7px;
            font-weight: 700;
            cursor: pointer;
        }

        .back-button {
            background: #EEF2EE;
            color: #103F2F;
            padding: 13px 22px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: 600;
        }

        @media(max-width: 900px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">Tarutung<span>Tours.</span></div>

    <div class="menu-label">ADMIN MENU</div>

    <a href="{{ route('admin.dashboard') }}">▦ Dashboard</a>
    <a href="{{ route('admin.dashboard') }}">▣ Bookings</a>
    <a href="{{ route('admin.tour-guides.index') }}" class="active">♧ Tour Guides</a>
    <a href="{{ route('home') }}">← View Website</a>
</aside>

<main class="main">

    <div class="top">
        <h1>Edit Tour Guide</h1>
        <div class="admin-label">Administrator</div>
    </div>

    <section class="form-card">

        <h2>Update Tour Guide Information</h2>

        @if ($errors->any())
            <div style="background:#FCE8E6;color:#B42318;padding:15px;border-radius:8px;margin-bottom:20px;">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.tour-guides.update', $guide->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="field">
                    <label>Full Name *</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $guide->name) }}"
                        required>
                </div>

                <div class="field">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $guide->email) }}">
                </div>

                <div class="field">
                    <label>Phone Number</label>
                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone', $guide->phone) }}">
                </div>

                <div class="field">
                    <label>Location *</label>
                    <input
                        type="text"
                        name="location"
                        value="{{ old('location', $guide->location) }}"
                        required>
                </div>

                <div class="field">
                    <label>Languages</label>
                    <input
                        type="text"
                        name="languages"
                        value="{{ old('languages', $guide->languages) }}"
                        placeholder="Indonesia, Batak, English">
                </div>

                <div class="field">
                    <label>Experience (Years) *</label>
                    <input
                        type="number"
                        name="experience_years"
                        min="0"
                        max="255"
                        value="{{ old('experience_years', $guide->experience_years) }}"
                        required>
                </div>

                <div class="field">
                    <label>Price per Day (Rupiah) *</label>
                    <input
                        type="number"
                        name="price_per_day"
                        min="0"
                        step="1000"
                        value="{{ old('price_per_day', $guide->price_per_day) }}"
                        required>
                </div>

                <div class="field">
                    <label>Availability *</label>
                    <select name="is_available" required>

                        <option value="1"
                            {{ old('is_available', $guide->is_available ? '1' : '0') == '1' ? 'selected' : '' }}>
                            Available
                        </option>

                        <option value="0"
                            {{ old('is_available', $guide->is_available ? '1' : '0') == '0' ? 'selected' : '' }}>
                            Unavailable
                        </option>

                    </select>
                </div>

                <div class="field full">
                    <label>Biography</label>
                    <textarea
                        name="bio"
                        placeholder="Write a short description about the tour guide...">{{ old('bio', $guide->bio) }}</textarea>
                </div>

            </div>

            <div class="actions">

                <button type="submit" class="save-button">
                    Update Tour Guide
                </button>

                <a href="{{ route('admin.tour-guides.index') }}" class="back-button">
                    Cancel
                </a>

            </div>

        </form>

    </section>

</main>

</body>
</html>
