const app = {
    state: {
        user: null,
        barang: [],
        cart: [],
        currentPage: 'login'
    },

    // --- UTILS ---
    formatRupiah: (number) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    },

    showToast: (message, type = 'success') => {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        const icon = type === 'success' ? '<i class="fa-solid fa-check-circle"></i>' : '<i class="fa-solid fa-exclamation-circle"></i>';
        toast.innerHTML = `${icon} <span>${message}</span>`;
        
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    },

    navigate: (pageId) => {
        if (!app.state.user && pageId !== 'login') {
            pageId = 'login';
        }

        // Hide all pages
        document.querySelectorAll('.page').forEach(page => page.classList.remove('active'));
        // Show target page
        document.getElementById(`page-${pageId}`).classList.add('active');
        app.state.currentPage = pageId;

        // Update nav styling
        document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
        if (pageId !== 'login') {
            document.getElementById(`nav-${pageId}`)?.classList.add('active');
            document.getElementById('navbar').style.display = 'flex';
        } else {
            document.getElementById('navbar').style.display = 'none';
        }

        // Execute page specific init
        if (pageId === 'barang') app.loadBarang();
        if (pageId === 'kasir') app.loadPosItems();
    },

    openModalBox: (id) => {
        document.getElementById(id).classList.add('active');
    },
    
    closeModalBox: (id) => {
        document.getElementById(id).classList.remove('active');
        if(id === 'modal-barang') document.getElementById('form-barang').reset();
    },

    // --- AUTHENTICATION ---
    checkSession: async () => {
        try {
            const res = await fetch('api/auth.php?action=check_session');
            const data = await res.json();
            if (data.status === 'success') {
                app.state.user = data.data;
                document.getElementById('user-name-display').innerText = data.data.nama;
                
                // RBAC UI Control
                if(data.data.role !== 'administrator') {
                    document.getElementById('nav-barang').style.display = 'none';
                    document.getElementById('btn-tambah-barang').style.display = 'none';
                } else {
                    document.getElementById('nav-barang').style.display = 'block';
                    document.getElementById('btn-tambah-barang').style.display = 'block';
                }

                app.navigate('dashboard');
            } else {
                app.navigate('login');
            }
        } catch (e) {
            console.error(e);
            app.navigate('login');
        }
    },

    login: async () => {
        const formData = new FormData();
        formData.append('username', document.getElementById('login-username').value);
        formData.append('password', document.getElementById('login-password').value);

        try {
            const res = await fetch('api/auth.php?action=login', {
                method: 'POST',
                body: formData
            });
            const result = await res.json();
            
            if (result.status === 'success') {
                app.showToast('Berhasil Login! Yeaay 🎉');
                document.getElementById('form-login').reset();
                app.checkSession();
            } else {
                app.showToast(result.message, 'error');
            }
        } catch (e) {
            app.showToast('Terjadi kesalahan jaringan', 'error');
        }
    },

    logout: async () => {
        await fetch('api/auth.php?action=logout');
        app.state.user = null;
        app.showToast('Berhasil Logout! Sampai jumpa 👋');
        app.navigate('login');
    },

    // --- BARANG MANAGEMENT ---
    loadBarang: async () => {
        const res = await fetch('api/barang.php?action=read');
        const data = await res.json();
        app.state.barang = data.data || [];
        app.renderTableBarang();
    },

    renderTableBarang: () => {
        const tbody = document.querySelector('#tabel-barang tbody');
        tbody.innerHTML = '';
        
        if(app.state.barang.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Belum ada data barang 🥺</td></tr>';
            return;
        }

        app.state.barang.forEach((item, index) => {
            const isKasir = app.state.user?.role !== 'administrator';
            const actionBtns = isKasir ? `<span style="color:#aaa;">Read Only</span>` : `
                <button class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem;" onclick='app.editBarang(${JSON.stringify(item)})'><i class="fa-solid fa-pen"></i></button>
                <button class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;" onclick="app.hapusBarang(${item.id})"><i class="fa-solid fa-trash"></i></button>
            `;

            tbody.innerHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td><b>${item.kode_barang}</b></td>
                    <td>${item.nama_barang}</td>
                    <td>${app.formatRupiah(item.harga)}</td>
                    <td>${item.stok}</td>
                    <td>${actionBtns}</td>
                </tr>
            `;
        });
    },

    simpanBarang: async () => {
        const id = document.getElementById('barang-id').value;
        const kode = document.getElementById('barang-kode').value;
        const nama = document.getElementById('barang-nama').value;
        const harga = document.getElementById('barang-harga').value;
        const stok = document.getElementById('barang-stok').value;

        const formData = new FormData();
        formData.append('kode_barang', kode);
        formData.append('nama_barang', nama);
        formData.append('harga', harga);
        formData.append('stok', stok);

        let action = 'create';
        if (id !== '0') {
            action = 'update';
            formData.append('id', id);
        }

        const res = await fetch(`api/barang.php?action=${action}`, { method: 'POST', body: formData });
        const result = await res.json();

        if (result.status === 'success') {
            app.showToast(result.message);
            app.closeModalBox('modal-barang');
            app.loadBarang();
        } else {
            app.showToast(result.message, 'error');
        }
    },

    editBarang: (item) => {
        document.getElementById('modal-barang-title').innerText = 'Edit Barang Lucu';
        document.getElementById('barang-id').value = item.id;
        document.getElementById('barang-kode').value = item.kode_barang;
        document.getElementById('barang-nama').value = item.nama_barang;
        document.getElementById('barang-harga').value = item.harga;
        document.getElementById('barang-stok').value = item.stok;
        app.openModalBox('modal-barang');
    },

    hapusBarang: async (id) => {
        if (!confirm('Yakin ingin menghapus barang ini? 🥺')) return;
        
        const formData = new FormData();
        formData.append('id', id);
        
        const res = await fetch('api/barang.php?action=delete', { method: 'POST', body: formData });
        const result = await res.json();
        
        if (result.status === 'success') {
            app.showToast(result.message);
            app.loadBarang();
        } else {
            app.showToast(result.message, 'error');
        }
    },

    // --- KASIR (POS) ---
    loadPosItems: async () => {
        const res = await fetch('api/barang.php?action=read');
        const data = await res.json();
        app.state.barang = data.data || [];
        app.renderPosProducts();
    },

    renderPosProducts: (filterQuery = '') => {
        const container = document.getElementById('pos-product-list');
        container.innerHTML = '';
        
        const filtered = app.state.barang.filter(val => 
            val.nama_barang.toLowerCase().includes(filterQuery.toLowerCase()) ||
            val.kode_barang.toLowerCase().includes(filterQuery.toLowerCase())
        );

        filtered.forEach(item => {
            const isOutOfStock = item.stok <= 0;
            container.innerHTML += `
                <div class="product-card" ${!isOutOfStock ? `onclick="app.addToCart(${item.id})"` : 'style="opacity:0.5; cursor:not-allowed;"'}>
                    <div class="product-icon">🛍️</div>
                    <div style="font-size: 0.8rem; color:#888;">${item.kode_barang}</div>
                    <div style="font-weight: bold; margin: 5px 0;">${item.nama_barang}</div>
                    <div class="product-price">${app.formatRupiah(item.harga)}</div>
                    <div style="font-size: 0.8rem; margin-top:5px; color:${isOutOfStock ? 'red' : 'green'}">
                        Sisa Stok: ${item.stok}
                    </div>
                </div>
            `;
        });
    },

    filterProduk: () => {
        const q = document.getElementById('search-produk').value;
        app.renderPosProducts(q);
    },

    addToCart: (id) => {
        const product = app.state.barang.find(p => p.id == id);
        if (!product) return;

        const cartItem = app.state.cart.find(c => c.id == id);
        
        if (cartItem) {
            if (cartItem.qty >= product.stok) {
                app.showToast('Oops, stok tidak cukup! 🥺', 'error');
                return;
            }
            cartItem.qty += 1;
            cartItem.subtotal = cartItem.qty * cartItem.harga;
        } else {
            if (product.stok <= 0) return;
            app.state.cart.push({
                id: product.id,
                nama: product.nama_barang,
                harga: product.harga,
                qty: 1,
                subtotal: product.harga
            });
        }
        
        app.renderCart();
    },

    updateCartQty: (id, change) => {
        const item = app.state.cart.find(c => c.id == id);
        if (!item) return;
        
        const product = app.state.barang.find(p => p.id == id);

        item.qty += change;
        if (item.qty <= 0) {
            // Remove
            app.state.cart = app.state.cart.filter(c => c.id != id);
        } else if (item.qty > product.stok) {
            item.qty = product.stok;
            app.showToast('Oops, stok mentok! 🥺', 'error');
        }
        
        if (item) item.subtotal = item.qty * item.harga;
        app.renderCart();
    },

    renderCart: () => {
        const container = document.getElementById('cart-items');
        container.innerHTML = '';
        let total = 0;

        app.state.cart.forEach(item => {
            total += item.subtotal;
            container.innerHTML += `
                <div class="cart-item">
                    <div>
                        <div style="font-weight: bold;">${item.nama}</div>
                        <div style="font-size: 0.9em; color: var(--primary);">${app.formatRupiah(item.harga)}</div>
                    </div>
                    <div class="qty-control">
                        <button class="qty-btn" onclick="app.updateCartQty(${item.id}, -1)">-</button>
                        <span>${item.qty}</span>
                        <button class="qty-btn" onclick="app.updateCartQty(${item.id}, 1)">+</button>
                    </div>
                </div>
            `;
        });

        document.getElementById('cart-total-price').innerText = app.formatRupiah(total);
    },

    kosongkanKeranjang: () => {
        app.state.cart = [];
        document.getElementById('nama-pelanggan').value = '';
        app.renderCart();
    },

    prosesTransaksi: async () => {
        if (app.state.cart.length === 0) {
            app.showToast('Keranjang masih kosong nih! 😭', 'error');
            return;
        }

        const total = app.state.cart.reduce((sum, item) => sum + item.subtotal, 0);
        const pelanggan = document.getElementById('nama-pelanggan').value || 'Umum';

        const payload = {
            nama_pelanggan: pelanggan,
            total_harga: total,
            items: app.state.cart
        };

        try {
            const res = await fetch('api/transaksi.php?action=create', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            const result = await res.json();

            if (result.status === 'success') {
                app.showToast('Hore! Transaksi Berhasil! 💖 🎉');
                app.kosongkanKeranjang();
                app.loadPosItems(); // refresh catalog stok
            } else {
                app.showToast(result.message, 'error');
            }
        } catch (e) {
            app.showToast('Terjadi kesalahan sistem', 'error');
        }
    }
};

// INITIALIZATION
document.addEventListener('DOMContentLoaded', () => {
    app.checkSession();
    
    // Setup modal background closing
    document.getElementById('modal-barang').addEventListener('click', (e) => {
        if(e.target.id === 'modal-barang') app.closeModalBox('modal-barang');
    });
});
