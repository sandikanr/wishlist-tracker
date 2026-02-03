<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist Tracker - Pengelola Tabungan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 12px; }
        .progress { border-radius: 10px; overflow: hidden; }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="mb-4 text-center fw-bold">💰 My Wishlist Tracker</h2>
        
        <div class="row mb-4">
            <div class="col-md-4 mb-2">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-uppercase small">Total Tabungan</h6>
                        <h4 id="sum-tabungan" class="fw-bold text-white">Rp 0</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="card bg-warning text-dark shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-uppercase small">Sisa Kekurangan</h6>
                        <h4 id="sum-kurang" class="fw-bold">Rp 0</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-uppercase small">Progres Barang</h6>
                        <h4 id="sum-terbeli" class="fw-bold text-white">0</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-5 shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Tambah Barang Impian Baru</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" id="nama" class="form-control" placeholder="Contoh: MacBook M3">
                    </div>
                    <div class="col-md-3">
                        <input type="number" id="harga" class="form-control" placeholder="Harga Target (Rp)">
                    </div>
                    <div class="col-md-3">
                        <select id="kategori" class="form-select">
                            <option value="Elektronik">Elektronik</option>
                            <option value="Fashion">Fashion</option>
                            <option value="Hobi">Hobi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button onclick="tambahWishlist()" class="btn btn-primary w-100 fw-bold">Simpan</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="wishlist-container" class="row">
            </div>
    </div>

    <script>
        // FUNGSI 1: AMBIL DATA SUMMARY (FITUR 5)
        function loadSummary() {
            fetch('/api/summary')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('sum-tabungan').innerText = 'Rp ' + data.total_tabungan.toLocaleString('id-ID');
                    document.getElementById('sum-kurang').innerText = 'Rp ' + data.sisa_kekurangan.toLocaleString('id-ID');
                    document.getElementById('sum-terbeli').innerText = data.terbeli + ' / ' + data.jumlah_barang + ' Barang';
                });
        }

        // FUNGSI 2: AMBIL DATA WISHLIST (READ)
        function loadWishlist() {
            fetch('/api/wishlist')
                .then(res => res.json())
                .then(data => {
                    let container = document.getElementById('wishlist-container');
                    container.innerHTML = ''; // Kosongkan container sebelum isi ulang
                    
                    data.forEach(item => {
                        let persen = Math.round((item.tabungan_saat_ini / item.harga_target) * 100);
                        if (persen > 100) persen = 100; // Supaya bar tidak melebihi 100%

                        // Format angka ke Rupiah
                        let tabunganFmt = item.tabungan_saat_ini.toLocaleString('id-ID');
                        let targetFmt = item.harga_target.toLocaleString('id-ID');

                        container.innerHTML += `
                            <div class="col-md-6 mb-4">
                                <div class="card shadow-sm h-100 border-start border-4 ${persen >= 100 ? 'border-success' : 'border-primary'}">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="card-title fw-bold mb-0">${item.nama_barang}</h5>
                                            <span class="badge bg-light text-dark border">${item.kategori}</span>
                                        </div>
                                        
                                        <p class="text-muted small mb-1">
                                            Terkumpul: <span class="text-dark fw-bold">Rp ${tabunganFmt}</span> 
                                            <span class="mx-1">/</span> Rp ${targetFmt}
                                        </p>

                                        <div class="progress mb-3" style="height: 20px;">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated ${persen >= 100 ? 'bg-success' : 'bg-primary'}" 
                                                 style="width: ${persen}%">${persen}%</div>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <input type="number" id="input-${item.id}" class="form-control form-control-sm" placeholder="Nominal Rp">
                                            <button onclick="nabung(${item.id})" class="btn btn-sm btn-success px-3">Nabung</button>
                                            <button onclick="hapus(${item.id})" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                });
        }

        // FUNGSI 3: TAMBAH DATA (CREATE)
        function tambahWishlist() {
            let data = {
                nama_barang: document.getElementById('nama').value,
                harga_target: document.getElementById('harga').value,
                kategori: document.getElementById('kategori').value
            };

            if(!data.nama_barang || !data.harga_target) return alert("Isi nama dan harga dulu!");

            fetch('/api/wishlist', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(data)
            }).then(() => {
                document.getElementById('nama').value = '';
                document.getElementById('harga').value = '';
                loadWishlist();
                loadSummary();
            });
        }

        // FUNGSI 4: UPDATE TABUNGAN (UPDATE)
        function nabung(id) {
            let inputField = document.getElementById(`input-${id}`);
            let nominal = inputField.value;

            if(!nominal || nominal <= 0) return alert("Masukkan nominal tabungan!");

            fetch(`/api/wishlist/${id}/add-saving`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ nominal: nominal })
            }).then(() => {
                inputField.value = '';
                loadWishlist();
                loadSummary();
            });
        }

        // FUNGSI 5: HAPUS DATA (DELETE)
        function hapus(id) {
            if(confirm('Hapus impian ini dari daftar?')) {
                fetch(`/api/wishlist/${id}`, { 
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' }
                })
                .then(() => {
                    loadWishlist();
                    loadSummary();
                });
            }
        }

        // JALANKAN FUNGSI SAAT HALAMAN DIBUKA
        window.onload = function() {
            loadWishlist();
            loadSummary();
        }
    </script>
</body>
</html>