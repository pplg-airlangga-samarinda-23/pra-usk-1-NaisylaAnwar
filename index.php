<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir Girly 🎀</title>
    <link rel="stylesheet" href="assets/style.css">
    <!-- Font Awesome for cute icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div id="app" class="glass-container">
        
        <!-- Navbar -->
        <nav class="navbar" id="navbar" style="display: none;">
            <div class="nav-brand">
                <i class="fa-solid fa-store"></i> Kasir Cantik 🌸
            </div>
            <div class="nav-links">
                <div class="nav-item" onclick="app.navigate('dashboard')" id="nav-dashboard">Dashboard</div>
                <div class="nav-item" onclick="app.navigate('barang')" id="nav-barang">Barang 🛍️</div>
                <div class="nav-item" onclick="app.navigate('kasir')" id="nav-kasir">Kasir ✨</div>
                <div class="nav-item" onclick="app.logout()">Logout <i class="fa-solid fa-sign-out-alt"></i></div>
            </div>
        </nav>

        <!-- Toast Notifications -->
        <div id="toast-container" class="toast-container"></div>

        <!-- ========== PAGES ========== -->

        <!-- Page: Login -->
        <div id="page-login" class="page active">
            <div class="login-wrapper">
                <div class="login-icon">🎀</div>
                <h2 style="color: var(--primary); margin-bottom: 20px;">Selamat Datang!</h2>
                <form id="form-login" onsubmit="event.preventDefault(); app.login();">
                    <div class="input-group">
                        <input type="text" id="login-username" class="input-control" placeholder="Username Kamu..." required>
                    </div>
                    <div class="input-group">
                        <input type="password" id="login-password" class="input-control" placeholder="Password rahasia..." required>
                    </div>
                    <button type="submit" class="btn" style="width: 100%; justify-content: center;">
                        Masuk Yuk! ✨
                    </button>
                    <p class="mt-1" style="font-size: 0.9em; color: var(--text-dark);">
                        Masuk sebagai Admin (admin / 123456)
                    </p>
                </form>
            </div>
        </div>

        <!-- Page: Dashboard -->
        <div id="page-dashboard" class="page">
            <h2 class="mb-1" style="color: var(--primary);">Halo, <span id="user-name-display"></span>! 🌸</h2>
            <div class="glass-container" style="background: rgba(255,255,255,0.8);">
                <h3>Selamat datang di Sistem Kasir Kita!</h3>
                <p class="mt-1">Pilih menu di atas untuk mulai mendata barang atau melakukan transaksi jualan yaa~</p>
                
                <div class="pos-grid mt-1" style="grid-template-columns: 1fr 1fr;">
                    <div class="product-card" onclick="app.navigate('barang')">
                        <div class="product-icon">📦</div>
                        <h3>Kelola Barang</h3>
                        <p>Tambah/Edit stok produk lucu kita</p>
                    </div>
                    <div class="product-card" onclick="app.navigate('kasir')">
                        <div class="product-icon">💰</div>
                        <h3>Mulai Jualan</h3>
                        <p>Catat transaksi pelanggan di sini</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page: Manajemen Barang -->
        <div id="page-barang" class="page">
            <div class="d-flex justify-between mb-1" style="align-items: center;">
                <h2 style="color: var(--primary);">Data Barang 🛍️</h2>
                <button class="btn" onclick="app.openModalBox('modal-barang')" id="btn-tambah-barang">
                    <i class="fa-solid fa-plus"></i> Tambah Barang
                </button>
            </div>
            
            <div class="table-wrapper">
                <table id="tabel-barang">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data barang akan dirender di sini via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Page: Kasir (POS) -->
        <div id="page-kasir" class="page">
            <h2 class="mb-1" style="color: var(--primary);">Mesin Kasir ✨</h2>
            
            <div class="pos-grid">
                <!-- Left: Catalog -->
                <div class="glass-container" style="padding: 1rem; background: rgba(255,255,255,0.7);">
                    <div class="input-group mb-1">
                        <input type="text" id="search-produk" class="input-control" placeholder="Cari barang lucu di sini..." onkeyup="app.filterProduk()">
                    </div>
                    <div class="product-list" id="pos-product-list">
                        <!-- Product cards rendered via JS -->
                    </div>
                </div>

                <!-- Right: Cart -->
                <div class="glass-container cart-container" style="padding: 1rem; background: rgba(255,255,255,0.9);">
                    <h3 style="border-bottom: 2px dashed var(--secondary); padding-bottom: 10px; margin-bottom: 10px;">Keranjang Belanja 🛒</h3>
                    
                    <div class="input-group" style="margin-bottom: 10px;">
                        <input type="text" id="nama-pelanggan" class="input-control" style="padding: 8px;" placeholder="Nama Pelanggan / Umum">
                    </div>

                    <div class="cart-items" id="cart-items">
                        <!-- Cart items rendered via JS -->
                    </div>

                    <div class="cart-totals">
                        <div class="total-row">
                            <span>Total:</span>
                            <span id="cart-total-price">Rp 0</span>
                        </div>
                        <button class="btn" style="width: 100%; justify-content: center; font-size: 1.2rem;" onclick="app.prosesTransaksi()">
                            Bayar Sekarang 💖
                        </button>
                        <button class="btn btn-outline mt-1" style="width: 100%; justify-content: center;" onclick="app.kosongkanKeranjang()">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- End App -->

    <!-- Modal Form Barang -->
    <div id="modal-barang" class="modal-overlay">
        <div class="glass-container modal-content">
            <div class="modal-header">
                <h3 style="color: var(--primary);" id="modal-barang-title">Tambah Barang Lucu</h3>
                <button class="close-btn" onclick="app.closeModalBox('modal-barang')"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form id="form-barang" onsubmit="event.preventDefault(); app.simpanBarang();">
                <input type="hidden" id="barang-id" value="0">
                <div class="input-group">
                    <label>Kode Barang</label>
                    <input type="text" id="barang-kode" class="input-control" required placeholder="B00X">
                </div>
                <div class="input-group">
                    <label>Nama Barang / Produk</label>
                    <input type="text" id="barang-nama" class="input-control" required placeholder="Nama barang yang cute...">
                </div>
                <div class="input-group d-flex" style="gap: 15px;">
                    <div style="flex: 1;">
                        <label>Harga (Rp)</label>
                        <input type="number" id="barang-harga" class="input-control" required min="1">
                    </div>
                    <div style="flex: 1;">
                        <label>Stok</label>
                        <input type="number" id="barang-stok" class="input-control" required min="0">
                    </div>
                </div>
                <button type="submit" class="btn" style="width: 100%; justify-content: center;">Simpan Data 💕</button>
            </form>
        </div>
    </div>

    <script src="assets/app.js"></script>
</body>
</html>
