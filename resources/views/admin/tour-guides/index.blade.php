
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tour Guides | Tarutung Tours</title>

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
            margin-bottom: 35px;
        }

        .admin-label {
            background: #E7F2E9;
            color: #247A4B;
            padding: 12px 22px;
            border-radius: 30px;
            font-weight: 700;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,.04);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .add-button {
            background: #247A4B;
            color: white;
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: 600;
        }

        .add-button:hover {
            background: #103F2F;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 17px 14px;
            text-align: left;
            border-bottom: 1px solid #E8ECE8;
        }

        th {
            background: #F7F9F5;
            color: #52665D;
        }

        .status-available {
            display: inline-block;
            background: #E7F2E9;
            color: #247A4B;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }

        .status-unavailable {
            display: inline-block;
            background: #FDE8E7;
            color: #B83A32;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .edit-button,
        .delete-button {
            border: none;
            padding: 9px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .edit-button {
            background: #F6A23B;
            color: #103F2F;
        }

        .edit-button:hover {
            background: #E58D22;
        }

        .delete-button {
            background: #D64545;
            color: white;
        }

        .delete-button:hover {
            background: #B83232;
        }

        .delete-form {
            margin: 0;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .alert-success {
            background: #E7F2E9;
            color: #247A4B;
            border: 1px solid #B9D9C2;
        }

        .alert-error {
            background: #FDE8E7;
            color: #B83A32;
            border: 1px solid #F2C1BD;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        @media(max-width: 1100px) {
            .main {
                padding: 25px;
            }

            .content {
                overflow-x: auto;
            }

            table {
                min-width: 950px;
            }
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
        <h1>Manage Tour Guides</h1>
        <div class="admin-label">Administrator</div>
    </div>

    <section class="content">

        {{-- Success notification --}}
        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        {{-- Error notification --}}
        @if(session('error'))
            <div class="alert alert-error">
                ⚠ {{ session('error') }}
            </div>
        @endif

        <div class="content-header">
            <h2>Tour Guide List</h2>

            <a href="{{ route('admin.tour-guides.create') }}" class="add-button">
                + Add Tour Guide
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Experience</th>
                    <th>Price / Day</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($guides as $guide)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $guide->name }}</td>

                        <td>{{ $guide->location ?? '-' }}</td>

                        <td>{{ $guide->experience_years }} years</td>

                        <td>
                            Rp {{ number_format($guide->price_per_day, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($guide->is_available)
                                <span class="status-available">
                                    Available
                                </span>
                            @else
                                <span class="status-unavailable">
                                    Unavailable
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">

                                {{-- Edit button --}}
                                <a href="{{ route('admin.tour-guides.edit', $guide->id) }}"
                                   class="edit-button">
                                    Edit
                                </a>

                                {{-- Delete button --}}
                                <form action="{{ route('admin.tour-guides.delete', $guide->id) }}"
                                      method="POST"
                                      class="delete-form"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus Tour Guide {{ addslashes($guide->name) }}?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-button">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada data Tour Guide.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </section>

</main>

</body>
</html>
