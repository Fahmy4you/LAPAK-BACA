<!DOCTYPE html>
<html>
<head>
    <title>LapakBaca | QR Code {{ ucwords($type)}} </title>

    <style>
        h2 {
            margin-bottom: 20px;
            font-size: 25px;
            text-align: center;
        }

        body {
            text-align: center;
            font-family: sans-serif;
        }
        img {
            margin: 20px 0;
        }
        ul {
            list-style: none;
            padding: 0;
        }


    </style>
</head>
<body>
    <div>
        <h2>QR {{ ucwords($type) }} LapakBaca</h2>

        <img src="{{ $qr }}" alt="QR Code">

        <div class="detail">
            <ul>
                @if($type == 'buku')
                    <li><strong>Buku ID :</strong> {{ $data->id_buku }}</li>
                    <li><strong>Buku :</strong> {{ $data->judul_buku }}</li>
                    <li><strong>Kategori :</strong> {{ $data->kategori->nama_kategori }}</li>
                @elseif($type == 'transaksi')
                    <li><strong>Transaksi ID :</strong> {{ $data->id_transaksi }}</li>
                    <li><strong>Buku :</strong> {{ $data->buku->judul_buku }}</li>
                    <li><strong>Kategori Buku :</strong> {{ $data->buku->kategori->nama_kategori }}</li>
                    <li><strong>Peminjam (username) :</strong> {{ $data->user->username }}</li>
                    <li><strong>Tgl. Pinjam :</strong> {{ $data->tanggal_pinjam }}</li>
                    <li><strong>Tgl. Kembali :</strong> {{ $data->tanggal_kembali }}</li>
                    <li><strong>Total Pinjam :</strong> {{ $data->total_pinjam }}</li>
                    <li><strong>Transaksi Dibuat :</strong> {{ $data->created_at }}</li>

                @endif
            </ul>
        </div>
    </div>
</body>
</html>
