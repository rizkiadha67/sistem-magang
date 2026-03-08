<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Pengantar Magang</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; margin: 40px; }
        .header { text-align: center; border-bottom: 3px solid black; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1, .header h2, .header h3 { margin: 0; padding: 0; }
        .header h2 { font-size: 16pt; font-weight: bold; text-transform: uppercase; }
        .header h3 { font-size: 14pt; font-weight: normal; }
        .header p { margin: 5px 0 0 0; font-size: 10pt; }
        .info-panel { width: 100%; margin-bottom: 20px; }
        .info-panel td { vertical-align: top; }
        .content { text-align: justify; }
        .signature-box { float: right; width: 250px; text-align: center; margin-top: 50px; }
        .signature-box .name { font-weight: bold; text-decoration: underline; margin-top: 80px; }
        .mb-2 { margin-bottom: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>UNIVERSITAS TEKNOLOGI MERDEKA</h2>
        <h3>Fakultas Ilmu Komputer & Sistem Informasi</h3>
        <p>Jl. Pendidikan No. 123, Kampus Terpadu, Kota Maju 40123</p>
        <p>Telp: (021) 1234567 | Email: dekanat@utm.ac.id | Web: www.utm.ac.id</p>
    </div>

    <table class="info-panel">
        <tr>
            <td width="100">Nomor</td>
            <td width="10">:</td>
            <td>123/UTM/FIKSI/MAGANG/{{ date('Y') }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>1 (Satu) Berkas Proposal</td>
        </tr>
        <tr>
            <td>Hal</td>
            <td>:</td>
            <td><b>Permohonan Pengantar Magang / Praktik Kerja Lapangan</b></td>
        </tr>
    </table>

    <div class="mb-2">
        <p>Kepada Yth.,<br>
        <b>Pimpinan / HRD {{ $lamaran->lowongan->mitra->nama_perusahaan }}</b><br>
        di tempat
        </p>
    </div>

    <div class="content">
        <p>Dengan hormat,</p>
        <p>Sehubungan dengan pelaksanaan program Merdeka Belajar Kampus Merdeka (MBKM) yang mewajibkan mahasiswa untuk melaksanakan Praktik Kerja Lapangan / Magang Industri guna membekali keterampilan dan pengalaman kerja praktis, maka bersama surat ini kami mohon kesediaan Bapak/Ibu untuk menerima mahasiswa kami:</p>

        <table style="margin-left: 20px; margin-bottom: 20px; margin-top: 10px;">
            <tr>
                <td width="150">Nama</td>
                <td width="10">:</td>
                <td><b>{{ $lamaran->mahasiswa->user->name }}</b></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>:</td>
                <td>{{ $lamaran->mahasiswa->nim }}</td>
            </tr>
            <tr>
                <td>Program Studi</td>
                <td>:</td>
                <td>{{ $lamaran->mahasiswa->prodi }}</td>
            </tr>
            <tr>
                <td>Semester</td>
                <td>:</td>
                <td>{{ $lamaran->mahasiswa->semester }}</td>
            </tr>
        </table>

        <p>Untuk melaksanakan kegiatan Magang di perusahaan yang Bapak/Ibu pimpin berdasarkan pendaftaran mandiri yang telah disetujui melalui Portal Karir Pusat kami pada posisi <b>{{ $lamaran->lowongan->judul }}</b>.</p>
        
        <p>Kami sangat berharap Bapak/Ibu berkenan menempatkan mahasiswa bersangkutan di bawah bimbingan Supervisor Industri dan memberikan evaluasi kinerja (Logbook dan Penilaian Akhir) yang formatnya telah tersedia dalam portal kami.</p>

        <p>Demikian surat permohonan ini kami sampaikan. Atas perhatian dan kerja sama yang baik, kami ucapkan terima kasih.</p>
    </div>

    <div class="signature-box">
        <p>Kota Maju, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
        Wakil Dekan Bidang Akademik & Kemahasiswaan,</p>
        
        <div class="name">Dr. Budi Santoso, M.Kom.</div>
        <div class="nip">NIP. 19800101 200501 1 001</div>
    </div>

</body>
</html>
