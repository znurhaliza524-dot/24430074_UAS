<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Panggilan Orang Tua — {{ $surat->nomor_surat }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; margin: 36px 48px; color: #000; font-size: 13pt; line-height: 1.5; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop h2, .kop h3, .kop p { margin: 2px 0; }
        .no-print { margin-bottom: 16px; }
        @media print { .no-print { display: none; } body { margin: 20px; } }
        table.meta td { padding: 2px 6px; vertical-align: top; }
        .ttd { width: 100%; margin-top: 36px; text-align: center; }
    </style>
</head>
<body>
<div class="no-print">
    <button onclick="window.print()" style="padding:8px 14px; cursor:pointer;">Cetak Surat</button>
</div>

<div class="kop">
    <h3>YAYASAN XAVERIUS TANJUNGKARANG</h3>
    <h2>SEKOLAH MENENGAH PERTAMA XAVERIUS METRO</h2>
    <p style="font-size:10pt;">TERAKREDITASI : "PREDIKAT A"</p>
    <p style="font-size:10pt;">Jalan Krakatau 21 Yosorejo, Metro Timur, Kota Metro 34112 • Telp (0725) 42034</p>
</div>

<table class="meta" style="width:100%;">
    <tr>
        <td style="width:110px;">Nomor</td><td>: {{ $surat->nomor_surat }}</td>
        <td style="text-align:right;">Metro, {{ $surat->tanggal_surat->format('d F Y') }}</td>
    </tr>
    <tr><td>Lamp.</td><td>: -</td><td></td></tr>
    <tr><td>Hal</td><td>: <strong>Surat Panggilan Orang Tua / Wali Siswa</strong></td><td></td></tr>
</table>

<p>Kepada<br>
Yth. Bapak/Ibu Orang Tua dari <strong>{{ $surat->detailLaporan->anggotaKelas->siswa->user->name }}</strong>
({{ $surat->detailLaporan->anggotaKelas->rombonganBelajar->kelas->nama_kelas }})<br>
di tempat</p>

<p>Dengan hormat,<br>
Sehubungan dengan adanya permasalahan yang harus diselesaikan bersama terkait <em>{{ $surat->tujuan_pemanggilan }}</em>, maka dengan ini kami mengharapkan kehadiran Bapak/Ibu peserta didik pada:</p>

<table class="meta" style="margin-left: 36px;">
    <tr><td style="width:140px;">Hari, Tanggal</td><td>: {{ $surat->jadwal_pertemuan->format('l, d F Y') }}</td></tr>
    <tr><td>Waktu</td><td>: {{ $surat->jadwal_pertemuan->format('H:i') }} WIB</td></tr>
    <tr><td>Tempat</td><td>: {{ $surat->tempat_pertemuan }}</td></tr>
</table>

<p>Mengingat pentingnya hal tersebut maka kami mengharapkan Bapak/Ibu untuk datang tepat pada waktu yang telah ditentukan.</p>
<p>Demikian surat panggilan ini kami sampaikan, atas perhatian Bapak/Ibu kami ucapkan terima kasih.</p>

<table class="ttd">
    <tr>
        <td style="width:50%;">
            Guru BK,<br><br><br><br>
            <u><strong>{{ $surat->guruBk->name }}</strong></u>
        </td>
        <td style="width:50%;">
            Wali Kelas,<br><br><br><br>
            <u><strong>{{ $surat->detailLaporan->anggotaKelas->rombonganBelajar->waliKelas->name }}</strong></u>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding-top:24px;">
            Mengetahui,<br>Kepala Sekolah<br><br><br><br>
            <u><strong>ROBERTUS BAYU WIBOWO, S.Pd.</strong></u>
        </td>
    </tr>
</table>
</body>
</html>
