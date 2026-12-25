<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ayam Penyet H.Dasep</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(180deg, #f0f9ff 0%, #f8fafc 100%);
            min-height: 100vh;
            color: #0f172a;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff;
            padding: 16px 24px;
            box-shadow: 0 4px 20px rgba(2, 132, 199, 0.18);
        }
        .navbar-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }
        .brand-text h1 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.01em;
        }
        .brand-text span {
            font-size: 12px;
            color: #e0f2fe;
        }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .user-pill {
            font-size: 13px;
            background: rgba(255, 255, 255, 0.15);
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-logout {
            background: #ef4444;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
        }
        .btn-logout:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        /* Main Container */
        .container {
            max-width: 1100px;
            margin: 28px auto;
            padding: 0 24px 48px;
        }

        /* Alert Sukses */
        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
        }

        /* KPI Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #ffffff;
            padding: 20px 22px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .icon-blue { background: #e0f2fe; color: #0284c7; }
        .icon-indigo { background: #e0e7ff; color: #4f46e5; }
        .icon-green { background: #dcfce7; color: #16a34a; }
        .stat-info span {
            display: block;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 4px;
        }
        .stat-info strong {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }

        /* Card Section */
        .card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            padding: 24px;
            margin-bottom: 24px;
        }
        .card-header {
            margin-bottom: 18px;
        }
        .card-header h2 {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }
        .card-header p {
            font-size: 13px;
            color: #64748b;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: #0f172a;
            background: #f8fafc;
            transition: all 0.2s ease;
        }
        input:focus {
            outline: none;
            background: #ffffff;
            border-color: #0284c7;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.12);
        }
        .btn-save {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff;
            border: none;
            padding: 11px 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.22);
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }
        .btn-save:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(2, 132, 199, 0.28);
        }

        /* Table */
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background: #f0f9ff;
            color: #0369a1;
            font-weight: 600;
            font-size: 13px;
            white-space: nowrap;
        }
        tbody tr:hover {
            background: #f8fafc;
        }
        .total-cell {
            color: #0284c7;
            font-weight: 700;
        }
        .empty-state {
            text-align: center;
            color: #94a3b8;
            padding: 28px 16px;
        }

        /* Responsif */
        @media (max-width: 900px) {
            .stats-grid { grid-template-columns: 1fr; }
            .form-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 600px) {
            .navbar-inner { flex-direction: column; align-items: flex-start; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-inner">
            <div class="brand">
                <div class="brand-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </div>
                <div class="brand-text">
                    <h1>Ayam Penyet H.Dasep</h1>
                    <span>Portal Manajemen Penjualan</span>
                </div>
            </div>
            <div class="nav-right">
                <span class="user-pill">Halo, <b>{{ auth()->user()->name }}</b></span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="container">
        @if(session('success'))
            <div class="alert-success">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Kartu Ringkasan (KPI) -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                </div>
                <div class="stat-info">
                    <span>Total Transaksi</span>
                    <strong>{{ $penjualans->count() }}</strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-indigo">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                </div>
                <div class="stat-info">
                    <span>Total Porsi Terjual</span>
                    <strong>{{ $penjualans->sum('jumlah') }} Porsi</strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                </div>
                <div class="stat-info">
                    <span>Total Pendapatan</span>
                    <strong>Rp {{ number_format($penjualans->sum('total'), 0, ',', '.') }}</strong>
                </div>
            </div>
        </section>

        <!-- Form Input Penjualan -->
        <section class="card">
            <div class="card-header">
                <h2>Input Data Penjualan</h2>
                <p>Masukkan transaksi baru agar langsung tersimpan ke database MySQL.</p>
            </div>
            <form action="{{ route('penjualan.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div>
                        <label for="nama_menu">Nama Menu</label>
                        <input type="text" id="nama_menu" name="nama_menu" placeholder="Ayam Penyet Komplit" required>
                    </div>
                    <div>
                        <label for="tanggal">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label for="jumlah">Jumlah (Porsi)</label>
                        <input type="number" id="jumlah" name="jumlah" min="1" placeholder="2" required>
                    </div>
                    <div>
                        <label for="harga">Harga Satuan (Rp)</label>
                        <input type="number" id="harga" name="harga" min="0" placeholder="20000" required>
                    </div>
                </div>
                <button type="submit" class="btn-save">Simpan ke Database</button>
            </form>
        </section>

        <!-- Tabel Riwayat Penjualan -->
        <section class="card">
            <div class="card-header">
                <h2>Riwayat Penjualan Tersimpan</h2>
                <p>Daftar transaksi terbaru yang sudah masuk ke database.</p>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Menu</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penjualans as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $item->nama_menu }}</td>
                                <td>{{ $item->jumlah }} porsi</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="total-cell">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">Belum ada data penjualan. Silakan input transaksi pertama di atas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
