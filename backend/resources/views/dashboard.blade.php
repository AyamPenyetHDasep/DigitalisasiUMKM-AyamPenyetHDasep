<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ayam Penyet H Dasep</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #F4F9FD;
            color: #0F172A;
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Kiri (Desktop) */
        .sidebar {
            width: 250px;
            background: #FFFFFF;
            border-right: 1px solid #E2EDF6;
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 20;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 6px 24px;
            border-bottom: 1px solid #EFF5FB;
            margin-bottom: 20px;
        }
        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #E8F3FC;
            color: #0B5E8E;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .brand-text strong {
            display: block;
            font-size: 14px;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.2;
        }
        .brand-text span {
            font-size: 11px;
            color: #64748B;
            font-weight: 500;
        }
        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            transition: all 0.2s ease;
        }
        .nav-link:hover {
            background: #F1F7FC;
            color: #0B5E8E;
        }
        .nav-link.active {
            background: #E8F3FC;
            color: #0B5E8E;
            font-weight: 700;
        }
        .logout-form button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid #FEE2E2;
            background: #FEF2F2;
            color: #B91C1C;
            font-size: 13.5px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .logout-form button:hover { background: #FEE2E2; }

        /* Area Konten Utama */
        .main-wrapper {
            margin-left: 250px;
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            background: #FFFFFF;
            border-bottom: 1px solid #E2EDF6;
            padding: 18px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .topbar-left small {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #64748B;
            margin-bottom: 2px;
        }
        .topbar-left h1 {
            font-size: 22px;
            font-weight: 800;
            color: #0F172A;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #E6F2FC;
            color: #0B5E8E;
            font-size: 12.5px;
            font-weight: 700;
            padding: 7px 14px;
            border-radius: 999px;
        }
        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #0B5E8E;
        }
        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            font-weight: 600;
            color: #1E293B;
        }
        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #0B5E8E;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Content */
        .content {
            padding: 28px 32px 48px;
            max-width: 1200px;
            width: 100%;
        }
        .alert-success {
            background: #DCFCE7;
            color: #166534;
            border: 1px solid #BBF7D0;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .greeting-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 16px;
            flex-wrap: wrap;
        }
        .greeting-bar h2 {
            font-size: 24px;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 4px;
        }
        .greeting-bar span {
            font-size: 13.5px;
            color: #64748B;
        }
        .quick-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-primary {
            background: #33B6F2;
            color: #0F172A;
            border: none;
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 13.5px;
            font-weight: 800;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s ease, transform 0.15s ease;
        }
        .btn-primary:hover {
            background: #1DA9EB;
            transform: translateY(-1px);
        }
        .btn-secondary {
            background: #FFFFFF;
            border: 1px solid #DCE7F2;
            border-radius: 10px;
            padding: 11px 16px;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            color: #0F172A;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-secondary:hover { background: #F8FBFF; }
        .icon-red { color: #DC2626; }
        .icon-blue { color: #0B5E8E; }

        /* 3 KPI Cards Sejajar */
        .stats-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr 1fr;
            gap: 18px;
            margin-bottom: 24px;
        }
        .hero-card {
            background: linear-gradient(135deg, #E2F1FC 0%, #EAF4FC 100%);
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #D3E7F7;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .hero-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .hero-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #1E293B;
        }
        .tx-pill {
            background: #FFFFFF;
            color: #0F172A;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 999px;
        }
        .hero-bottom {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .hero-amount {
            font-size: 30px;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.02em;
        }
        .trend-up {
            font-size: 13px;
            font-weight: 700;
            color: #0284C7;
        }
        .stat-card {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #E2EDF6;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .stat-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 12px;
        }
        .stat-val-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 6px;
        }
        .stat-val {
            font-size: 24px;
            font-weight: 800;
            color: #0F172A;
        }
        .badge-warn {
            background: #FEF3C7;
            color: #B45309;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 999px;
            white-space: nowrap;
        }
        .stat-sub {
            font-size: 12.5px;
            color: #64748B;
        }

        /* Grid Bawah: Grafik + Menu Terlaris */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 18px;
        }
        .card {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #E2EDF6;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
        }
        .card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }
        .card-head h3 {
            font-size: 16.5px;
            font-weight: 800;
            color: #0F172A;
        }
        .card-head small {
            display: block;
            font-size: 12.5px;
            color: #64748B;
            margin-top: 2px;
        }
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 14px;
            align-items: end;
            height: 200px;
            padding-top: 24px;
        }
        .bar-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
            justify-content: flex-end;
            gap: 8px;
        }
        .bar-val { font-size: 12px; color: #475569; font-weight: 600; }
        .bar {
            width: 100%;
            max-width: 52px;
            border-radius: 8px;
            background: #D6EBF9;
        }
        .bar.active { background: #33B6F2; }
        .bar-day { font-size: 12.5px; color: #475569; font-weight: 500; }
        .bar-day.active { color: #0F172A; font-weight: 800; }

        .best-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 12px;
            border-radius: 12px;
            margin-bottom: 8px;
        }
        .best-item:last-child { margin-bottom: 0; }
        .best-item.highlight { background: #F1F6FC; }
        .rank-box {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #E8F3FC;
            color: #0B5E8E;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .item-info { flex: 1; }
        .item-info strong { display: block; font-size: 14px; color: #0F172A; }
        .item-info span { font-size: 12px; color: #64748B; }
        .item-right { text-align: right; }
        .item-right strong { display: block; font-size: 14px; color: #0F172A; }
        .item-right span { font-size: 12px; color: #64748B; }

        /* Responsif untuk layar kecil */
        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: 1fr; }
            .bottom-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; }
            .topbar, .content { padding-left: 18px; padding-right: 18px; }
        }
    </style>
</head>
<body>
    <!-- Sidebar Kiri -->
    <aside class="sidebar">
        <div>
            <div class="brand">
                <div class="brand-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l1-5h16l1 5"></path>
                        <path d="M4 9v10a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V9"></path>
                        <path d="M9 20v-6h6v6"></path>
                    </svg>
                </div>
                <div class="brand-text">
                    <strong>Ayam Penyet<br>H Dasep</strong>
                    <span>Sistem Kasir Warung</span>
                </div>
            </div>

            <nav class="nav-menu">
                <a href="{{ route('dashboard') }}" class="nav-link active">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l1-5h16l1 5"></path><path d="M4 9v10a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V9"></path></svg>
                    Beranda
                </a>
                <a href="{{ url('/transaksi') }}" class="nav-link">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"></rect><line x1="7" y1="9" x2="17" y2="9"></line></svg>
                    Transaksi / Jual
                </a>
                <a href="#" class="nav-link" onclick="event.preventDefault();">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path></svg>
                    Stok Bahan
                </a>
                <a href="#" class="nav-link" onclick="event.preventDefault();">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Laporan
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Keluar (Logout)
            </button>
        </form>
    </aside>

    <!-- Area Konten -->
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <small>AYAM PENYET H DASEP</small>
                <h1>Dashboard</h1>
            </div>
            <div class="topbar-right">
                <div class="status-badge">
                    <span class="status-dot"></span>
                    Warung Buka
                </div>
                <div class="user-pill">
                    <span>{{ auth()->user()->name ?? 'Pak Dani' }}</span>
                    <div class="avatar">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            @if(session('success'))
                <div class="alert-success">✓ {{ session('success') }}</div>
            @endif

            <div class="greeting-bar">
                <div>
                    <h2>Halo, {{ auth()->user()->name ?? 'Pak Dani' }}</h2>
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>
                <div class="quick-actions">
                    <a href="{{ url('/transaksi') }}" class="btn-primary">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        + CATAT PENJUALAN
                    </a>
                    <button type="button" class="btn-secondary"><span class="icon-red">⊖</span> + PENGELUARAN</button>
                    <button type="button" class="btn-secondary"><span class="icon-blue">⊞</span> + STOK BAHAN</button>
                </div>
            </div>

            <!-- 3 Kartu KPI Sejajar -->
            <section class="stats-grid">
                <div class="hero-card">
                    <div class="hero-top">
                        <div class="hero-label">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle></svg>
                            Penjualan hari ini
                        </div>
                        <span class="tx-pill">62 transaksi</span>
                    </div>
                    <div class="hero-bottom">
                        <div class="hero-amount">Rp 1.250.000</div>
                        <div class="trend-up">↗ +14%</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-head">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V4a2 2 0 0 0-2-2z"></path></svg>
                        Pengeluaran
                    </div>
                    <div class="stat-val-row">
                        <div class="stat-val">Rp 710.000</div>
                    </div>
                    <div class="stat-sub">Bahan &amp; minyak</div>
                </div>

                <div class="stat-card">
                    <div class="stat-head">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path></svg>
                        Stok menipis
                    </div>
                    <div class="stat-val-row">
                        <div class="stat-val">3 item</div>
                        <span class="badge-warn">Perlu restok</span>
                    </div>
                    <div class="stat-sub">Cabai, paha ayam, kecap</div>
                </div>
            </section>

            <!-- Grafik & Menu Terlaris -->
            <section class="bottom-grid">
                <div class="card">
                    <div class="card-head">
                        <div>
                            <h3>Tren Penjualan 7 Hari</h3>
                            <small>Rata-rata: Rp 1,1 jt / hari</small>
                        </div>
                    </div>
                    <div class="chart-grid">
                        <div class="bar-col"><span class="bar-val">0.9</span><div class="bar" style="height: 50%"></div><span class="bar-day">Sen</span></div>
                        <div class="bar-col"><span class="bar-val">1.1</span><div class="bar" style="height: 62%"></div><span class="bar-day">Sel</span></div>
                        <div class="bar-col"><span class="bar-val" style="color:#0F172A;font-weight:800;">1.25</span><div class="bar active" style="height: 70%"></div><span class="bar-day active">Rab</span></div>
                        <div class="bar-col"><span class="bar-val">1.0</span><div class="bar" style="height: 56%"></div><span class="bar-day">Kam</span></div>
                        <div class="bar-col"><span class="bar-val">1.3</span><div class="bar" style="height: 72%"></div><span class="bar-day">Jum</span></div>
                        <div class="bar-col"><span class="bar-val">1.5</span><div class="bar" style="height: 84%"></div><span class="bar-day">Sab</span></div>
                        <div class="bar-col"><span class="bar-val">1.4</span><div class="bar" style="height: 78%"></div><span class="bar-day">Min</span></div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-head">
                        <div>
                            <h3>Menu Terlaris Hari Ini</h3>
                            <small>Berdasarkan porsi terjual</small>
                        </div>
                    </div>
                    <div class="best-item">
                        <div class="rank-box">1</div>
                        <div class="item-info">
                            <strong>Ayam Penyet Paha</strong>
                            <span>Paling diminati makan siang</span>
                        </div>
                        <div class="item-right">
                            <strong>28 porsi</strong>
                            <span>Rp 560.000</span>
                        </div>
                    </div>
                    <div class="best-item highlight">
                        <div class="rank-box">2</div>
                        <div class="item-info">
                            <strong>Ayam Penyet Dada</strong>
                            <span>Favorit sambal ijo</span>
                        </div>
                        <div class="item-right">
                            <strong>19 porsi</strong>
                            <span>Rp 380.000</span>
                        </div>
                    </div>
                    <div class="best-item">
                        <div class="rank-box">3</div>
                        <div class="item-info">
                            <strong>Es Teh Manis</strong>
                            <span>Pelengkap wajib</span>
                        </div>
                        <div class="item-right">
                            <strong>35 gelas</strong>
                            <span>Rp 175.000</span>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
