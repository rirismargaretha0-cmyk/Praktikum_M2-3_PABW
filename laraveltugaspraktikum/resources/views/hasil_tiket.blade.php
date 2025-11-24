<!DOCTYPE html>
<html>
<head>
    <title>Hasil Pemesanan Tiket</title>
    <style>
        /* CSS yang sudah kita buat sebelumnya */
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f7f6;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #1a73e8;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }
        p {
            margin-bottom: 10px;
            line-height: 1.5;
        }
        .label {
            display: inline-block;
            width: 150px;
            color: #333;
        }
        hr {
            margin: 20px 0;
            border: 0;
            border-top: 1px dashed #ccc;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px dotted #eee;
        }
        .detail-row span {
            font-weight: bold;
        }
        .subtotal {
            background-color: #f7e6e6; /* Warna latar belakang untuk subtotal */
            padding: 8px 0;
            margin-top: 10px;
            border-radius: 4px;
            border: 1px solid #f0cccc;
            font-weight: bold;
        }
        .total {
            background-color: #e6f7ff;
            padding: 15px;
            border-radius: 4px;
            text-align: center;
            margin-top: 20px;
        }
        h1 {
            color: #d90000;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Rincian Pemesanan Tiket</h2>

        <p><span class="label">Nama Pemesan:</span> {{ $nama_pemesan }}</p>
        <p>
            <span class="label">Tujuan Wisata:</span> 
            @if ($tujuan == 'Ujung Kulon Nasional Park')
                Taman Nasional Ujung Kulon
            @elseif ($tujuan == 'Pulau Oar')
                Pulau Oar
            @elseif ($tujuan == 'Gunung Pulosari')
                Pegunungan Pulosari
            @else
                Tujuan Tidak Dikenal
            @endif
        </p>
        
        <hr>
        
        <h3>Detail Perhitungan:</h3>
        
        <div class="detail-row">
            <span class="label">Harga Satuan:</span>
            <span>Rp {{ number_format($harga_satuan, 0, ',', '.') }}</span>
        </div>
        
        <div class="detail-row">
            <span class="label">Jumlah Tiket:</span>
            <span>{{ $jumlah_tiket }} Tiket</span>
        </div>
        
        <div class="detail-row subtotal">
            <span class="label">SUBTOTAL:</span>
            <span>Rp {{ number_format($harga_satuan * $jumlah_tiket, 0, ',', '.') }}</span>
        </div>
        
        <hr>
        
        <div class="total">
            <h3>Total Pembayaran Akhir:</h3>
            <h1>Rp {{ number_format($total_bayar, 0, ',', '.') }}</h1>
        </div>
    </div>
</body>
</html>