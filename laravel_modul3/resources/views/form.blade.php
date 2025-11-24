<!DOCTYPE html>
<html>
<head>
    <title>Form Biodata</title>
</head>
<body>
    <h2>Input Biodata</h2>
    <form action="/proses" method="post">
        @csrf
        <label>Nama:</label>
        <input type="text" name="Riris"><br><br>

        <label>Umur:</label>
        <input type="number" name="19"><br><br>

        <label>Alamat:</label>
        <textarea name="pga"></textarea><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>