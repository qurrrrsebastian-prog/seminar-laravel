<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sertifikat {{ $nomor }}</title>
    <style>
        body { font-family: Georgia, 'Times New Roman', serif; background:#f1f5f9; margin:0; padding:40px; }
        .cert { max-width:800px; margin:0 auto; background:#fff; border:12px solid #1e40af; padding:60px 50px; text-align:center; }
        .cert h1 { font-size:36px; color:#1e3a8a; letter-spacing:4px; margin:0; }
        .sub { color:#64748b; letter-spacing:2px; margin-top:6px; }
        .nama { font-size:30px; color:#0f172a; margin:30px 0 8px; border-bottom:2px solid #f59e0b; display:inline-block; padding:0 20px 6px; }
        .judul { font-size:20px; color:#1e293b; margin-top:24px; font-style:italic; }
        .meta { margin-top:40px; color:#64748b; font-size:14px; }
        .nomor { margin-top:30px; font-size:12px; color:#94a3b8; letter-spacing:1px; }
    </style>
</head>
<body>
    <div class="cert">
        <h1>SERTIFIKAT</h1>
        <p class="sub">UNIVERSITAS BUDI LUHUR</p>
        <p style="margin-top:30px;color:#475569;">Diberikan kepada</p>
        <div class="nama">{{ $nama }}</div>
        <p style="color:#64748b;">NIM. {{ $nim }}</p>
        <p class="judul">atas partisipasinya dalam seminar<br>"{{ $judul }}"</p>
        <p class="meta">Pembicara: {{ $pembicara }} &middot; {{ \Illuminate\Support\Carbon::parse($tanggal)->format('d F Y') }}</p>
        <p class="nomor">No. {{ $nomor }}</p>
    </div>
</body>
</html>
