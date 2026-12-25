<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Penjualan - Ayam Penyet H Dasep</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background: #F4F9FD;
            color: #0F172A;
        }

        .header {
            background: #FFFFFF;
            color: #0F172A;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #E2EDF6;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .header h2 {
            font-size: 18px;
            font-weight: 800;
            color: #0B5E8E;
        }

        .menu-icon {
            font-size: 22px;
            color: #0B5E8E;
        }

        .container {
            max-width: 680px;
            margin: auto;
            padding: 25px 18px 100px;
        }

        .page-title {
            margin-bottom: 22px;
        }

        .page-title h1 {
            font-size: 24px;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 6px;
        }

        .page-title p {
            color: #64748B;
            font-size: 14px;
        }

        .card {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #E2EDF6;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .card-title {
            font-size: 17px;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 18px;
        }

        .datetime {
            display: flex;
            justify-content: space-between;
            background: #EFF4FA;
            color: #0B5E8E;
            font-weight: 600;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 13px;
            border: 1px solid #E2EDF6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #1E293B;
            margin-bottom: 10px;
        }

        select {
            width: 100%;
            padding: 13px 14px;
            border: 1.5px solid #E2EDF6;
            border-radius: 10px;
            background: #EFF4FA;
            color: #0F172A;
            font-size: 14px;
        }

        .quantity {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .quantity button {
            width: 38px;
            height: 38px;
            border: none;
            border-radius: 9px;
            background: #E8F3FC;
            color: #0B5E8E;
            font-size: 22px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .quantity button:hover {
            background: #D6EBF9;
        }

        #jumlah {
            font-weight: 700;
            min-width: 65px;
            text-align: center;
            color: #0F172A;
        }

        .payment-options {
            display: flex;
            gap: 12px;
        }

        .payment-btn {
            flex: 1;
            padding: 13px;
            border: 1.5px solid #E2EDF6;
            background: #FFFFFF;
            color: #475569;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .payment-btn:hover {
            background: #F4F9FD;
        }

        .payment-btn.active {
            border: 2px solid #33B6F2;
            background: #E8F3FC;
            color: #0B5E8E;
            font-weight: 700;
        }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #EFF4FA;
            border: 1px solid #D3E7F7;
            border-radius: 12px;
            padding: 16px 18px;
            margin-top: 10px;
            margin-bottom: 22px;
        }

        .total span {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .total strong {
            font-size: 22px;
            font-weight: 800;
            color: #0B5E8E;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .actions button {
            flex: 1;
            padding: 14px 10px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-cancel {
            border: 1.5px solid #CBD5E1;
            background: #FFFFFF;
            color: #475569;
        }

        .btn-cancel:hover {
            background: #F8FAFC;
        }

        .btn-save {
            border: none;
            background: #33B6F2;
            color: #0F172A;
            font-weight: 800;
        }

        .btn-save:hover {
            background: #1DA9EB;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #FFFFFF;
            border-top: 1px solid #E2EDF6;
            display: flex;
            justify-content: space-around;
            padding: 12px 5px;
            box-shadow: 0 -3px 12px rgba(15, 23, 42, 0.04);
        }

        .nav-item {
            text-align: center;
            color: #64748B;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            padding: 6px 16px;
            border-radius: 10px;
        }

        .nav-item.active {
            background: #E8F3FC;
            color: #0B5E8E;
            font-weight: 700;
        }

        .success {
            background: #DCFCE7;
            color: #166534;
            border: 1px solid #BBF7D0;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .error {
            background: #FEF2F2;
            color: #B91C1C;
            border: 1px solid #FECACA;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 14px;
        }

        @media (max-width: 400px) {
            .card {
                padding: 16px;
            }

            .datetime {
                font-size: 11px;
            }
        }

        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 15px;
            background: #F8FBFF;
            border: 1px solid #E2EDF6;
            border-radius: 12px;
        }

        .menu-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .menu-info strong {
            font-size: 14px;
            color: #0F172A;
        }

        .menu-info span {
            font-size: 13px;
            font-weight: 600;
            color: #0B5E8E;
        }

        .menu-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .menu-quantity button {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 8px;
            background: #E8F3FC;
            color: #0B5E8E;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .menu-quantity button:hover {
            background: #33B6F2;
            color: #0F172A;
        }

        .menu-quantity span {
            min-width: 24px;
            text-align: center;
            font-weight: 700;
            color: #0F172A;
        }
    </style>
</head>

<body>

    <header class="header">
        <h2>Ayam Penyet H Dasep</h2>
        <span class="menu-icon">☰</span>
    </header>

    <main class="container">

        <div class="page-title">
            <h1>Catat Penjualan</h1>
            <p>Kelola transaksi penjualan dengan mudah</p>
        </div>

        @if (session('sukses'))
            <div class="success">
                {{ session('sukses') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                Periksa kembali data transaksi yang kamu masukkan.
            </div>
        @endif

        <section class="card">

            <div class="card-title">
                🎟️ Nota Pesanan Baru
            </div>

            <div class="datetime">
                <span id="tanggal"></span>
                <span id="waktu"></span>
            </div>

            <form action="/transaksi" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama_menu">Pilih Menu</label>

                    <div class="menu-list">
                        @foreach ($menus as $menu)
                            <div class="menu-item">
                                <div class="menu-info" data-harga="{{ $menu->harga }}">
                                    <strong>{{ $menu->nama_menu }}</strong>

                                    <span>
                                        Rp{{ number_format($menu->harga, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="menu-quantity">
                                    <button
                                        type="button"
                                        onclick="ubahJumlahMenu({{ $menu->id }}, -1)">
                                        −
                                    </button>

                                    <span id="jumlah-{{ $menu->id }}">0</span>

                                    <button
                                        type="button"
                                        onclick="ubahJumlahMenu({{ $menu->id }}, 1)">
                                        +
                                    </button>
                                </div>

                                <input
                                    type="hidden"
                                    name="items[{{ $menu->id }}]"
                                    id="input-{{ $menu->id }}"
                                    value="0"
                                >
                            </div>
                        @endforeach
                    </div>

                    @error('nama_menu')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <input type="hidden" name="harga_satuan" id="harga_satuan">

                <div class="form-group">
                    <label>Jumlah Porsi</label>

                    <div class="quantity">
                        <button type="button" onclick="ubahJumlahPorsi(-1)">−</button>

                        <span id="jumlah">1</span>

                        <button type="button" onclick="ubahJumlahPorsi(1)">+</button>
                    </div>

                    <input type="hidden" name="jumlah" id="input_jumlah" value="1">
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran</label>

                    <div class="payment-options">
                        <button
                            type="button"
                            class="payment-btn active"
                            onclick="pilihPembayaran('Tunai', this)"
                        >
                            Tunai
                        </button>

                        <button
                            type="button"
                            class="payment-btn"
                            onclick="pilihPembayaran('QRIS', this)"
                        >
                            QRIS
                        </button>
                    </div>

                    <input
                        type="hidden"
                        name="metode_pembayaran"
                        id="metode_pembayaran"
                        value="Tunai"
                    >
                </div>

                <div class="total">
                    <span>Total Pembayaran</span>
                    <strong id="total">Rp0</strong>
                </div>

                <div class="actions">
                    <button
                        type="reset"
                        class="btn-cancel"
                        onclick="resetForm()"
                    >
                        Batalkan
                    </button>

                    <button type="submit" class="btn-save">
                        Simpan Transaksi
                    </button>
                </div>

            </form>
        </section>
    </main>

    <nav class="bottom-nav">
        <a href="{{ route('dashboard') }}" class="nav-item">⌂<br>Beranda</a>
        <a href="/transaksi" class="nav-item active">＋<br>Jual</a>
        <a href="#" class="nav-item">▤<br>Stok</a>
        <a href="#" class="nav-item">▥<br>Laporan</a>
    </nav>

    <script>
        function formatRupiah(angka) {
            return 'Rp' + Number(angka).toLocaleString('id-ID');
        }

        // Khusus daftar menu (minimal 0)
        function ubahJumlahMenu(menuId, perubahan) {
            const input = document.getElementById('input-' + menuId);
            const tampilan = document.getElementById('jumlah-' + menuId);
            if (!input || !tampilan) return;

            let jumlah = (Number(input.value) || 0) + perubahan;
            if (jumlah < 0) jumlah = 0;

            input.value = jumlah;
            tampilan.textContent = jumlah;

            hitungTotal();
        }

        // Khusus jumlah porsi (minimal 1)
        function ubahJumlahPorsi(perubahan) {
            const input = document.getElementById('input_jumlah');
            const tampilan = document.getElementById('jumlah');
            if (!input || !tampilan) return;

            let porsi = (Number(input.value) || 1) + perubahan;
            if (porsi < 1) porsi = 1;

            input.value = porsi;
            tampilan.textContent = porsi;

            hitungTotal();
        }

        // Total menu * jumlah porsi (hapus `* porsi` jika backend tidak mengalikannya)
        function hitungTotal() {
            let subtotalMenu = 0;

            document.querySelectorAll('.menu-item').forEach(item => {
                const input = item.querySelector('input[type="hidden"]');
                const harga = Number(item.querySelector('.menu-info').dataset.harga) || 0;
                const jumlah = Number(input.value) || 0;

                subtotalMenu += harga * jumlah;
            });

            const porsi = Number(document.getElementById('input_jumlah').value) || 1;
            const total = subtotalMenu * porsi;

            document.getElementById('total').textContent = formatRupiah(total);
        }

        function pilihPembayaran(metode, tombol) {
            document.getElementById('metode_pembayaran').value = metode;

            document.querySelectorAll('.payment-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            tombol.classList.add('active');
        }

        function resetForm() {
            setTimeout(() => {
                document.querySelectorAll('.menu-item').forEach(item => {
                    const input = item.querySelector('input[type="hidden"]');
                    const id = input.id.replace('input-', '');
                    const span = document.getElementById('jumlah-' + id);

                    input.value = 0;
                    if (span) span.textContent = 0;
                });

                document.getElementById('input_jumlah').value = 1;
                document.getElementById('jumlah').textContent = 1;
                document.getElementById('metode_pembayaran').value = 'Tunai';

                const btns = document.querySelectorAll('.payment-btn');
                btns.forEach(btn => btn.classList.remove('active'));
                if (btns[0]) btns[0].classList.add('active');

                hitungTotal();
            }, 0);
        }

        function perbaruiWaktu() {
            const sekarang = new Date();

            document.getElementById('tanggal').textContent =
                sekarang.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    timeZone: 'Asia/Jakarta'
                });

            document.getElementById('waktu').textContent =
                sekarang.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    timeZone: 'Asia/Jakarta'
                }) + ' WIB';
        }

        perbaruiWaktu();
        setInterval(perbaruiWaktu, 1000);

        document.addEventListener('DOMContentLoaded', function () {
            hitungTotal();
        });
    </script>

</body>
</html>
