<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Blog (CMS)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        header {
            background-color: #2c3e50;
            color: white;
            padding: 15px 20px;
        }

        .container {
            display: flex;
            flex: 1;
        }

        .sidebar {
            width: 250px;
            background-color: #f4f6f9;
            padding: 20px;
            border-right: 1px solid #ddd;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        .sidebar li {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #ddd;
        }

        .sidebar li:hover {
            background-color: #e2e6ea;
        }

        .content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        .btn-tambah {
            background-color: #28a745;
            color: white;
            padding: 8px 12px;
            border: none;
            cursor: pointer;
            float: right;
            margin-bottom: 10px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 400px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .modal-content label {
            font-weight: bold;
            font-size: 14px;
        }

        .modal-content input,
        .modal-content textarea {
            width: 95%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .btn-batal {
            background-color: #999;
            color: white;
            padding: 8px 15px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-simpan {
            background-color: #4CAF50;
            color: white;
            padding: 8px 15px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            margin-left: 5px;
        }
    </style>
</head>

<body>

    <header>
        <h2>Sistem Manajemen Blog (CMS)</h2>
        <p style="margin: 0; font-size: 14px;">Blog Keren</p>
    </header>

    <div class="container">
        <div class="sidebar">
            <h4 style="color: gray;">MENU UTAMA</h4>
            <ul>
                <li onclick="loadMenu('penulis')">Kelola Penulis</li>
                <li onclick="loadMenu('artikel')">Kelola Artikel</li>
                <li onclick="loadMenu('kategori')">Kelola Kategori</li>
            </ul>
        </div>
        <div class="content" id="main-content">
            <h3>Selamat Datang!</h3>
            <p>Silakan pilih menu di sebelah kiri untuk mengelola data.</p>
        </div>
    </div>

    <div id="modal-kategori" class="modal">
        <div class="modal-content">
            <h3 id="modal-title">Tambah Kategori</h3>
            <form id="form-kategori">
                <input type="hidden" id="id_kategori">
                <label>Nama Kategori</label><br>
                <input type="text" id="nama_kategori" placeholder="Nama kategori..."><br>
                <label>Keterangan</label><br>
                <textarea id="keterangan" placeholder="Deskripsi kategori..." style="height: 80px;"></textarea><br>
                <div style="text-align: right;">
                    <button type="button" class="btn-batal" onclick="tutupModal()">Batal</button>
                    <button type="button" class="btn-simpan" onclick="simpanKategori()">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-penulis" class="modal">
        <div class="modal-content">
            <h3 id="modal-title-penulis">Tambah Penulis</h3>
            <form id="form-penulis">
                <input type="hidden" id="id_penulis">
                <label>Nama Depan</label><br>
                <input type="text" id="nama_depan" placeholder="Nama Depan"><br>
                <label>Nama Belakang</label><br>
                <input type="text" id="nama_belakang" placeholder="Nama Belakang"><br>
                <label>Username</label><br>
                <input type="text" id="user_name" placeholder="Username"><br>
                <label id="label_password">Password</label><br>
                <input type="password" id="password" placeholder="Password"><br>
                <label id="label_foto">Foto Profil</label><br>
                <input type="file" id="foto" accept="image/jpeg, image/png, image/jpg"><br>
                <div style="text-align: right; margin-top: 10px;">
                    <button type="button" class="btn-batal" onclick="tutupModalPenulis()">Batal</button>
                    <button type="button" class="btn-simpan" onclick="simpanPenulis()">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-artikel" class="modal">
        <div class="modal-content" style="width: 500px;">
            <h3 id="modal-title-artikel">Tambah Artikel</h3>
            <form id="form-artikel">
                <input type="hidden" id="id_artikel">
                <label>Judul</label><br>
                <input type="text" id="judul" placeholder="Judul artikel..."><br>
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <div style="width: 48%;">
                        <label>Penulis</label><br>
                        <select id="select_penulis"
                            style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                            <option value="">-- Sedang memuat... --</option>
                        </select>
                    </div>
                    <div style="width: 48%;">
                        <label>Kategori</label><br>
                        <select id="select_kategori"
                            style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                            <option value="">-- Sedang memuat... --</option>
                        </select>
                    </div>
                </div>
                <label>Isi Artikel</label><br>
                <textarea id="isi" placeholder="Tulis isi artikel di sini..."
                    style="height: 100px; width: 95%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 15px;"></textarea><br>
                <label id="label_gambar_artikel">Gambar</label><br>
                <input type="file" id="gambar" accept="image/jpeg, image/png, image/jpg"><br>
                <div style="text-align: right; margin-top: 10px;">
                    <button type="button" class="btn-batal" onclick="tutupModalArtikel()">Batal</button>
                    <button type="button" class="btn-simpan" onclick="simpanArtikel()">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ------------------ MENU NAVIGATION ------------------
        function loadMenu(menu) {
            const contentDiv = document.getElementById('main-content');
            if (menu === 'kategori') {
                contentDiv.innerHTML = `<button class="btn-tambah" onclick="tampilModalTambahKategori()">+ Tambah Kategori</button><h3>Data Kategori Artikel</h3><div id="tabel-container">Loading data...</div>`;
                fetch('ambil_kategori.php').then(res => res.json()).then(data => {
                    let html = `<table><tr><th>NAMA KATEGORI</th><th>KETERANGAN</th><th>AKSI</th></tr>`;
                    data.forEach(item => {
                        html += `<tr><td>${item.nama_kategori}</td><td>${item.keterangan}</td><td><button onclick="editKategori(${item.id})" style="background: #007bff; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Edit</button> <button onclick="hapusKategori(${item.id})" style="background: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Hapus</button></td></tr>`;
                    });
                    html += `</table>`;
                    document.getElementById('tabel-container').innerHTML = html;
                }).catch(err => console.error('Error:', err));
            } else if (menu === 'penulis') {
                contentDiv.innerHTML = `<button class="btn-tambah" onclick="tampilModalTambahPenulis()">+ Tambah Penulis</button><h3>Data Penulis</h3><div id="tabel-container-penulis">Loading data...</div>`;
                fetch('ambil_penulis.php').then(res => res.json()).then(data => {
                    let html = `<table><tr><th>FOTO</th><th>NAMA</th><th>USERNAME</th><th>PASSWORD</th><th>AKSI</th></tr>`;
                    data.forEach(item => {
                        let fotoUrl = item.foto ? `uploads_penulis/${item.foto}` : `uploads_penulis/default.png`;
                        let passTampil = item.password ? item.password.substring(0, 15) + '...' : '********';
                        html += `<tr><td><img src="${fotoUrl}" width="50" height="50" style="object-fit: cover; border-radius: 4px; background: #eee;"></td><td>${item.nama_depan} ${item.nama_belakang}</td><td><span style="background: #e2eefd; color: #0d6efd; padding: 2px 8px; border-radius: 4px; font-size: 14px;">${item.user_name}</span></td><td style="color: #888;">${passTampil}</td><td><button onclick="editPenulis(${item.id})" style="background: #007bff; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Edit</button> <button onclick="hapusPenulis(${item.id})" style="background: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Hapus</button></td></tr>`;
                    });
                    html += `</table>`;
                    document.getElementById('tabel-container-penulis').innerHTML = html;
                }).catch(err => console.error('Error:', err));
            } else if (menu === 'artikel') {
                contentDiv.innerHTML = `<button class="btn-tambah" onclick="tampilModalTambahArtikel()">+ Tambah Artikel</button><h3>Data Artikel</h3><div id="tabel-container-artikel">Loading data...</div>`;
                fetch('ambil_artikel.php').then(res => res.json()).then(data => {
                    let html = `<table><tr><th>GAMBAR</th><th>JUDUL</th><th>KATEGORI</th><th>PENULIS</th><th>TANGGAL</th><th>AKSI</th></tr>`;
                    data.forEach(item => {
                        html += `<tr><td><img src="uploads_artikel/${item.gambar}" width="50" height="35" style="object-fit: cover; border-radius: 4px; background: #eee;"></td><td>${item.judul}</td><td><span style="background: #e2eefd; color: #0d6efd; padding: 2px 8px; border-radius: 4px; font-size: 12px;">${item.nama_kategori}</span></td><td>${item.nama_depan} ${item.nama_belakang}</td><td style="color: #666; font-size: 13px;">${item.hari_tanggal}</td><td><button onclick="editArtikel(${item.id})" style="background: #007bff; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Edit</button> <button onclick="hapusArtikel(${item.id})" style="background: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Hapus</button></td></tr>`;
                    });
                    html += `</table>`;
                    document.getElementById('tabel-container-artikel').innerHTML = html;
                }).catch(err => console.error('Error:', err));
            }
        }

        // ------------------ LOGIKA KATEGORI ------------------
        function tampilModalTambahKategori() { document.getElementById('modal-title').innerText = "Tambah Kategori"; document.getElementById('form-kategori').reset(); document.getElementById('id_kategori').value = ""; document.getElementById('modal-kategori').style.display = "block"; }
        function tutupModal() { document.getElementById('modal-kategori').style.display = "none"; }
        function editKategori(id) { fetch(`ambil_satu_kategori.php?id=${id}`).then(res => res.json()).then(data => { document.getElementById('modal-title').innerText = "Edit Kategori"; document.getElementById('id_kategori').value = data.id; document.getElementById('nama_kategori').value = data.nama_kategori; document.getElementById('keterangan').value = data.keterangan; document.getElementById('modal-kategori').style.display = "block"; }); }
        function hapusKategori(id) { if (confirm("Hapus data ini?")) { fetch(`hapus_kategori.php?id=${id}`).then(res => res.json()).then(data => { if (data.status === 'sukses') { loadMenu('kategori'); } else { alert(data.pesan); } }); } }
        function simpanKategori() {
            const id = document.getElementById('id_kategori').value; const nama = document.getElementById('nama_kategori').value; const ket = document.getElementById('keterangan').value;
            if (!nama) { alert("Nama kategori wajib diisi!"); return; }
            const formData = new FormData(); if (id) formData.append('id', id); formData.append('nama_kategori', nama); formData.append('keterangan', ket);
            fetch(id ? 'update_kategori.php' : 'simpan_kategori.php', { method: 'POST', body: formData }).then(res => res.json()).then(data => { if (data.status === 'sukses') { tutupModal(); loadMenu('kategori'); } else { alert(data.pesan); } });
        }

        // ------------------ LOGIKA PENULIS ------------------
        function tampilModalTambahPenulis() { document.getElementById('modal-title-penulis').innerText = "Tambah Penulis"; document.getElementById('form-penulis').reset(); document.getElementById('id_penulis').value = ""; document.getElementById('label_password').innerText = "Password"; document.getElementById('modal-penulis').style.display = "block"; }
        function tutupModalPenulis() { document.getElementById('modal-penulis').style.display = "none"; }
        function editPenulis(id) { fetch(`ambil_satu_penulis.php?id=${id}`).then(res => res.json()).then(data => { document.getElementById('modal-title-penulis').innerText = "Edit Penulis"; document.getElementById('id_penulis').value = data.id; document.getElementById('nama_depan').value = data.nama_depan; document.getElementById('nama_belakang').value = data.nama_belakang; document.getElementById('user_name').value = data.user_name; document.getElementById('password').value = ""; document.getElementById('foto').value = ""; document.getElementById('label_password').innerText = "Password Baru (kosongkan jika tidak diganti)"; document.getElementById('label_foto').innerText = "Foto Profil (kosongkan jika tidak diganti)"; document.getElementById('modal-penulis').style.display = "block"; }); }
        function hapusPenulis(id) { if (confirm("Hapus data ini?")) { fetch(`hapus_penulis.php?id=${id}`).then(res => res.json()).then(data => { if (data.status === 'sukses') { loadMenu('penulis'); } else { alert(data.pesan); } }); } }
        function simpanPenulis() {
            const id = document.getElementById('id_penulis').value; const nd = document.getElementById('nama_depan').value; const nb = document.getElementById('nama_belakang').value; const un = document.getElementById('user_name').value; const pass = document.getElementById('password').value; const foto = document.getElementById('foto').files[0];
            if (!nd || !nb || !un) { alert("Nama dan Username wajib diisi!"); return; }
            const formData = new FormData(); if (id) formData.append('id', id); formData.append('nama_depan', nd); formData.append('nama_belakang', nb); formData.append('user_name', un); formData.append('password', pass); if (foto) formData.append('foto', foto);
            fetch(id ? 'update_penulis.php' : 'simpan_penulis.php', { method: 'POST', body: formData }).then(res => res.json()).then(data => { if (data.status === 'sukses') { tutupModalPenulis(); loadMenu('penulis'); } else { alert(data.pesan); } });
        }

        // ------------------ LOGIKA ARTIKEL ------------------
        function muatDropdown() {
            fetch('ambil_penulis.php').then(res => res.json()).then(data => {
                let opsi = '<option value="">-- Pilih Penulis --</option>';
                data.forEach(p => { opsi += `<option value="${p.id}">${p.nama_depan} ${p.nama_belakang}</option>`; });
                document.getElementById('select_penulis').innerHTML = opsi;
            }).catch(err => console.error("Error Penulis:", err));

            fetch('ambil_kategori.php').then(res => res.json()).then(data => {
                let opsi = '<option value="">-- Pilih Kategori --</option>';
                data.forEach(k => { opsi += `<option value="${k.id}">${k.nama_kategori}</option>`; });
                document.getElementById('select_kategori').innerHTML = opsi;
            }).catch(err => console.error("Error Kategori:", err));
        }

        function tampilModalTambahArtikel() { document.getElementById('modal-title-artikel').innerText = "Tambah Artikel"; document.getElementById('form-artikel').reset(); document.getElementById('id_artikel').value = ""; document.getElementById('label_gambar_artikel').innerText = "Gambar (Wajib)"; muatDropdown(); document.getElementById('modal-artikel').style.display = "block"; }
        function tutupModalArtikel() { document.getElementById('modal-artikel').style.display = "none"; }
        function simpanArtikel() {
            const id = document.getElementById('id_artikel').value;
            const judul = document.getElementById('judul').value;
            const id_penulis = document.getElementById('select_penulis').value;
            const id_kategori = document.getElementById('select_kategori').value;
            const isi = document.getElementById('isi').value;
            const gambarInput = document.getElementById('gambar').files[0];

            if (!judul || !id_penulis || !id_kategori || !isi) { alert("Semua kolom teks wajib diisi!"); return; }
            if (!id && !gambarInput) { alert("Gambar artikel wajib diunggah!"); return; }

            const formData = new FormData();
            if (id) formData.append('id', id);
            formData.append('judul', judul);
            formData.append('id_penulis', id_penulis);
            formData.append('id_kategori', id_kategori);
            formData.append('isi', isi);
            if (gambarInput) formData.append('gambar', gambarInput);

            // MENGGUNAKAN TEKNIK DEBUGGING KHUSUS
            fetch(id ? 'update_artikel.php' : 'simpan_artikel.php', { method: 'POST', body: formData })
                .then(res => res.text()) // Baca sebagai teks biasa dulu
                .then(text => {
                    try {
                        const data = JSON.parse(text); // Coba ubah ke JSON
                        if (data.status === 'sukses') {
                            tutupModalArtikel();
                            loadMenu('artikel');
                        } else {
                            alert("Peringatan: " + data.pesan);
                        }
                    } catch (e) {
                        // JIKA ADA ERROR PHP TERSEMBUNYI, AKAN MUNCUL DI SINI
                        alert("ERROR DARI SERVER:\n" + text);
                    }
                }).catch(err => alert("Gagal koneksi ke server: " + err));
        }
        // --- FITUR EDIT ARTIKEL ---
        function editArtikel(id) {
            fetch(`ambil_satu_artikel.php?id=${id}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('modal-title-artikel').innerText = "Edit Artikel";
                    document.getElementById('id_artikel').value = data.id;
                    document.getElementById('judul').value = data.judul;
                    document.getElementById('isi').value = data.isi;

                    // Muat dropdown dulu, lalu set nilainya setelah data terisi
                    muatDropdown();

                    // Beri sedikit jeda agar dropdown selesai memuat data dari server
                    setTimeout(() => {
                        document.getElementById('select_penulis').value = data.id_penulis;
                        document.getElementById('select_kategori').value = data.id_kategori;
                    }, 500);

                    document.getElementById('label_gambar_artikel').innerText = "Gambar (kosongkan jika tidak diganti)";
                    document.getElementById('modal-artikel').style.display = "block";
                })
                .catch(err => alert("Gagal mengambil data: " + err));
        }

        // --- FITUR HAPUS ARTIKEL ---
        function hapusArtikel(id) {
            if (confirm("Hapus artikel ini?\nGambar juga akan dihapus dari server.")) {
                fetch(`hapus_artikel.php?id=${id}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'sukses') {
                            loadMenu('artikel'); // Refresh tabel
                        } else {
                            alert(data.pesan);
                        }
                    })
                    .catch(err => alert("Gagal menghapus: " + err));
            }
        }
    </script>
</body>

</html>