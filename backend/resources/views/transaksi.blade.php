
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Penjualan - Ayam Penyet H Dasep</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5fc;
            color: #29283b;
        }

        .header {
            background: #29234f;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            font-size: 18px;
        }

        .menu-icon {
            font-size: 25px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            padding: 25px 18px 100px;
        }

        .page-title {
            margin-bottom: 22px;
        }

        .page-title h1 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #888;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);
        }

        .card-title {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .datetime {
            display: flex;
            justify-content: space-between;
            background: #f6f6fb;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        select {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 9px;
            background: white;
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
            background: #eeeefe;
            color: #5145a5;
            font-size: 22px;
            cursor: pointer;
        }

        #jumlah {
            font-weight: bold;
            min-width: 65px;
            text-align: center;
        }

        .payment-options {
            display: flex;
            gap: 12px;
        }

        .payment-btn {
            flex: 1;
            padding: 13px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 9px;
            cursor: pointer;
            font-size: 14px;
        }

        .payment-btn.active {
            border: 2px solid #5145c5;
            background: #f0efff;
            color: #5145c5;
            font-weight: bold;
        }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #eee;
            padding-top: 20px;
            margin-top: 10px;
            margin-bottom: 22px;
        }

        .total strong {
            font-size: 21px;
            color: #5145c5;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .actions button {
            flex: 1;
            padding: 14px 8px;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-cancel {
            border: 1px solid #ccc;
            background: white;
            color: #555;
        }

        .btn-save {
            border: none;
            background: #5145c5;
            color: white;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: white;
            display: flex;
            justify-content: space-around;
            padding: 14px 5px;
            box-shadow: 0 -3px 12px rgba(0, 0, 0, 0.06);
        }

        .nav-item {
            text-align: center;
            color: #999;
            font-size: 12px;
            text-decoration: none;
        }

        .nav-item.active {
            color: #5145c5;
            font-weight: bold;
        }

        .success {
            background: #e5f8e9;
            color: #24743b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .error {
            color: #d32f2f;
            font-size: 13px;
            margin-top: 7px;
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
            background: #ffffff;
            border-radius: 10px;
        }

        .menu-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .menu-info strong {
            font-size: 14px;
        }

        .menu-info span {
            font-size: 13px;
            color: #777;
        }

        .menu-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .menu-quantity button {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 7px;
            background: #eeeeff;
            color: #5145cd;
            font-size: 18px;
            cursor: pointer;
        }

        .menu-quantity span {
            min-width: 20px;
            text-align: center;
            font-weight: 600;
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
                                onclick="ubahJumlah({{ $menu->id }}, -1)">
                                −
                            </button>

                            <span id="jumlah-{{ $menu->id }}">0</span>

                            <button
                                type="button"
                                onclick="ubahJumlah({{ $menu->id }}, 1)">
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
                        <button type="button" onclick="ubahJumlah(-1)">−</button>

                        <span id="jumlah">1</span>

                        <button type="button" onclick="ubahJumlah(1)">+</button>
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
        <a href="#" class="nav-item">⌂<br>Beranda</a>
        <a href="/transaksi" class="nav-item active">＋<br>Jual</a>
        <a href="#" class="nav-item">▤<br>Stok</a>
        <a href="#" class="nav-item">▥<br>Laporan</a>
    </nav>


    <script>
        // Format angka menjadi Rupiah
        function formatRupiah(angka) {
            return 'Rp' + Number(angka).toLocaleString('id-ID');
        }

        // Mengubah jumlah menu
        function ubahJumlah(menuId, perubahan) {
            const input = document.getElementById('input-' + menuId);
            const tampilan = document.getElementById('jumlah-' + menuId);

            let jumlah = Number(input.value) || 0;

            jumlah += perubahan;

            // Jumlah tidak boleh kurang dari 0
            if (jumlah < 0) {
                jumlah = 0;
            }

            input.value = jumlah;
            tampilan.textContent = jumlah;

            hitungTotal();
        }

        // Menghitung total seluruh menu yang dipilih
        function hitungTotal() {
            let total = 0;

            document.querySelectorAll('.menu-item').forEach(item => {
                const input = item.querySelector('input[type="hidden"]');
                const harga = Number(
                    item.querySelector('.menu-info').dataset.harga
                ) || 0;

                const jumlah = Number(input.value) || 0;

                total += harga * jumlah;
            });

            document.getElementById('total').textContent =
                formatRupiah(total);
        }

        // Memilih metode pembayaran
        function pilihPembayaran(metode, tombol) {
            document.getElementById('metode_pembayaran').value = metode;

            document.querySelectorAll('.payment-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            tombol.classList.add('active');
        }

        // Memperbarui tanggal dan waktu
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

        // Menjalankan tanggal dan waktu
        perbaruiWaktu();
        setInterval(perbaruiWaktu, 1000);

        // Menghitung total saat halaman pertama dibuka
        document.addEventListener('DOMContentLoaded', function () {
            hitungTotal();
        });
    </script>

</body>
</html>
