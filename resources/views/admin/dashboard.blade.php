<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Tarutung Tours</title>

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

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #103F2F;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 30px 20px;
        }

        .logo {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 45px;
        }

        .logo span {
            color: #F6A23B;
        }

        .sidebar-label {
            color: #AFC5B5;
            font-size: 11px;
            letter-spacing: 2px;
            margin-bottom: 18px;
        }

        .sidebar a {
            display: block;
            color: #D5E2D8;
            text-decoration: none;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #247A4B;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .topbar h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
        }

        .admin-label {
            background: #E7F2E9;
            color: #267044;
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 700;
        }

        .welcome {
            background: #103F2F;
            color: white;
            padding: 30px;
            border-radius: 13px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #D5E2D8;
            font-size: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(16, 63, 47, 0.05);
        }

        .stat-card p {
            color: #718078;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .stat-card h2 {
            font-size: 32px;
            color: #103F2F;
        }

        .table-section {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 5px 20px rgba(16, 63, 47, 0.05);
            overflow-x: auto;
        }

        .table-section h2 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 25px;
            font-size: 23px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #E9EDE8;
            font-size: 13px;
        }

        th {
            color: #718078;
            font-weight: 700;
            background: #F8FAF6;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .pending {
            background: #FFF0D8;
            color: #A66A16;
        }

        .confirmed {
            background: #E7F2E9;
            color: #267044;
        }

        .cancelled {
            background: #FCE8E6;
            color: #B42318;
        }

        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="logo">
            Tarutung<span>Tours.</span>
        </div>

        <div class="sidebar-label">ADMIN MENU</div>

        <a href="{{ route('admin.dashboard') }}" class="active">
            ▦ Dashboard
        </a>

        <a href="#bookings">
            ▣ Bookings
        </a>

        <a href="{{ route('guides.index') }}">
            ♧ Tour Guides
        </a>

        <a href="{{ route('home') }}">
            ← View Website
        </a>

    </aside>

    <main class="main-content">

        <div class="topbar">
            <h1>Admin Dashboard</h1>
            <div class="admin-label">Administrator</div>
        </div>

        <section class="welcome">
            <h2>Welcome to Tarutung Tours!</h2>
            <p>
                Kelola data Tour Guide dan pemesanan wisata
                melalui dashboard administrasi.
            </p>
        </section>

        <section class="stats-grid">

            <div class="stat-card">
                <p>Total Tour Guides</p>
                <h2>{{ $totalGuides }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Bookings</p>
                <h2>{{ $totalBookings }}</h2>
            </div>

            <div class="stat-card">
                <p>Pending Bookings</p>
                <h2>{{ $pendingBookings }}</h2>
            </div>

            <div class="stat-card">
                <p>Confirmed Bookings</p>
                <h2>{{ $confirmedBookings }}</h2>
            </div>

        </section>

        <section class="table-section" id="bookings">

            <h2>Recent Bookings</h2>

            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Tour Guide</th>
                        <th>Travel Date</th>
                        <th>People</th>
                        <th>Total Price</th>
                        <th>Status</th>
                         <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($recentBookings as $booking)

                        <tr>
                            <td>{{ $booking->customer_name }}</td>

                            <td>{{ $booking->tourGuide->name ?? 'Tidak tersedia' }}</td>

                            <td>{{ $booking->booking_date->format('d M Y') }}</td>

                            <td>{{ $booking->number_of_people }}</td>

                            <td>
                                Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}
                            </td>

                            
<td>
    <span class="status {{ $booking->status }}">
        {{ ucfirst($booking->status) }}
    </span>
</td>

<td>
    @if ($booking->status === 'pending')

        <form action="{{ route('admin.bookings.confirm', $booking->id) }}"
              method="POST" style="display:inline;">
            @csrf
            @method('PATCH')
            <button type="submit"
                style="background:#247A4B;color:white;border:0;padding:8px 12px;border-radius:5px;cursor:pointer;">
                Confirm
            </button>
        </form>

        <form action="{{ route('admin.bookings.cancel', $booking->id) }}"
              method="POST" style="display:inline;">
            @csrf
            @method('PATCH')
            <button type="submit"
                style="background:#B42318;color:white;border:0;padding:8px 12px;border-radius:5px;cursor:pointer;">
                Cancel
            </button>
        </form>

    @else
        <span>-</span>
    @endif
</td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                Belum ada pemesanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </section>

    </main>

</body>
</html>

