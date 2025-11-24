<!DOCTYPE html>
<html>
<head>
    <title>Pesan Tiket Wisata</title>
</head>
<body>
    <h2>Form Pemesanan Tiket Wisata Pandeglang Banten</h2>
    
    <form action="/proses-pesan" method="post">
        @csrf

        <label for="nama">Nama Pemesan:</label><br>
        <input type="text" id="nama" name="nama_pemesan" required><br><br>

        <label for="tujuan">Tujuan Wisata:</label><br>
        <select id="tujuan" name="tujuan" required>
            <option value="">-- Pilih Tujuan --</option>
            <option value="Ujung Kulon Nasional Park">Taman Nasional (Rp 500.000)</option>
            <option value="Pulau Oar">Pulau (Rp 950.000)</option>
            <option value="Gunung Pulosari">Pegunungan (Rp 150.000)</option>
        </select><br><br>

        <label for="jumlah">Jumlah Tiket:</label><br>
        <input type="number" id="jumlah" name="jumlah_tiket" min="1" required><br><br>

        <button type="submit">Pesan & Hitung</button>
    </form>
</body>
</html>