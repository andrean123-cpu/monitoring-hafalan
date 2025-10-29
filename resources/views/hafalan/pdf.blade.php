<!DOCTYPE html>
<html>
<head>
    <title>Laporan Point Halangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .kop {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            padding: 20px 0;
            border-bottom: 2px solid #000;
        }
        .kop img {
            position: absolute;
            top: 0;
            width: 80px;
            height: auto;
        }
        .logo-kiri {
            left: 0;
        }
        .logo-kanan {
            right: 0;
        }
        .kop h2 {
            margin: 10px 80px;
            font-size: 16px;
            line-height: 1.4;
        }
        .kop p {
            margin: 5px 0;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-size: 12px;
        }
        th {
            background-color: #f2b705;
            font-weight: bold;
        }
        .judul {
            text-align: center;
            margin-top: 25px;
            margin-bottom: 15px;
        }
        .judul h3 {
            margin: 5px 0;
            font-size: 14px;
            font-weight: bold;
        }
        .judul p {
            margin: 5px 0;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <!-- Kop Surat -->
    <div class="kop">
        <img src="{{ public_path('storage/images/logo-kiri.png') }}" alt="Logo Kiri" class="logo-kiri">
        <img src="{{ public_path('storage/images/logo-kanan.png') }}" alt="Logo Kanan" class="logo-kanan">

        <h2>KAMPUS YAYASAN IZHARULHAQ INDONESIA SMP INSAN KARIM QURANIC BOARDING SCHOOL</h2>
        <p>Alamat : Kp.Nangewer RT 03 RW 005 Kersamenak Tarogong Kidul</p>
    </div>

    <!-- Judul Tabel -->
    <div class="judul">
        <h3>DAFTAR HALANGAN</h3>
        @if(isset($week))
            <h3>MINGGU KE-{{ $week }}</h3>
        @endif
        <p>( {{ $gender == 'Laki-laki' ? 'IKHWAN' : 'AKHWAT' }} )</p>
    </div>

    <!-- Tabel -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Juz</th>
                <th>Nama Surah</th>
                <th>Ayat</th>
                <th>Jenis Setoran</th>
                <th>Catatan</th>
                <th> Waktu Rekap</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hafalans as $index => $hafalan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $hafalan->nama }}</td>
                <td>{{ $hafalan->kelas }}</td>
                <td>{{ $hafalan->juz }}</td>
                <td>{{ $hafalan->nama_surah }}</td>
                <td>{{ $hafalan->ayat_dari }} - {{ $hafalan->ayat_ke }}</td>
                <td>{{ $hafalan->jenis_setoran }}</td>
                <td>{{ $hafalan->catatan }}</td>
                <td>{{ $hafalan->tanggal_rekap->format('Y-m-d, H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
