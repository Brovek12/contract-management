{{-- =========================================================
PDF PRINT VIEW — Perjanjian Kerja Harian (DomPDF)
DIKUNCI UNTUK 1 HALAMAN A4
========================================================== --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $contract->title }}</title>
    <style>
        /* 1. Margin A4: Atas 10mm, Kanan 15mm, Bawah 15mm, Kiri 15mm */
        @page {
            size: A4 portrait;
            margin: 10mm 15mm 15mm 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            color: #000;
            font-family: "Times New Roman", "times", serif;
            /* Font dikecilkan ke 10.5pt agar semua teks pasti muat 1 halaman */
            font-size: 10.5pt;
            line-height: 1.2;
        }

        /* 2. KUNCI 1 HALAMAN: Kalkulasi tinggi presisi */
        /* A4 (297mm) - margin atas (10mm) - margin bawah (15mm) = 272mm */
        .page-wrapper {
            width: 100%;
            height: 272mm;
            position: relative;
        }

        /* ---- Header perusahaan ---- */
        table.doc-header {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1.5px solid #000;
            margin-bottom: 12px;
        }

        table.doc-header td {
            vertical-align: middle;
        }

        .doc-header .logo-cell {
            width: 40%;
            padding: 0 0 5px 0;
        }

        .doc-header .logo-cell img {
            width: 140px;
        }

        .doc-header .info-cell {
            width: 60%;
            text-align: right;
            font-family: "helvetica", "Arial", sans-serif;
            line-height: 1.2;
            padding: 0 0 5px 0;
        }

        .doc-header .company {
            font-size: 13px;
            font-weight: bold;
            color: #1685c7;
        }

        .doc-header .info-text {
            font-size: 8.5pt;
            color: #222;
        }

        /* ---- Isi dokumen ---- */
        h4 {
            font-size: 11pt;
            font-weight: bold;
            margin: 0 0 2px 0;
            line-height: 1.15;
        }

        .doc-title {
            text-align: center;
            margin-bottom: 10px;
        }

        p {
            font-size: 10.5pt;
            margin: 0 0 5px 0;
            text-align: justify;
        }

        table.data {
            width: 75%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        table.data td {
            padding: 0.5px 2px;
            vertical-align: top;
            font-size: 10.5pt;
            line-height: 1.2;
        }

        table.ketentuan {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        table.ketentuan td {
            padding: 1.5px 3px;
            /* Spasi vertikal dirapatkan */
            vertical-align: top;
            font-size: 10.5pt;
            line-height: 1.2;
        }

        .closing {
            margin-top: 8px;
            margin-bottom: 8px;
        }

        /* ---- Tanda tangan ---- */
        table.signature {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-top: 8px;
            page-break-inside: avoid;
        }

        table.signature td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .sig-label {
            font-weight: bold;
            margin-bottom: 3px;
            font-size: 10.5pt;
        }

        .sig-area {
            height: 50px;
            margin-bottom: 3px;
            line-height: 50px;
        }

        .sig-area img {
            max-height: 50px;
            max-width: 150px;
            vertical-align: middle;
        }

        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            font-size: 10.5pt;
        }

        .sig-title {
            font-size: 9pt;
        }

        .sig-company-img {
            width: 20px;
            height: 12px;
            vertical-align: middle;
            margin-left: 5px;
        }

        /* ---- Footer (Dikunci di paling bawah) ---- */
        .doc-footer {
            position: absolute;
            bottom: 0;
            /* Nempel di ujung bawah tinggi 272mm */
            left: 0;
            right: 0;
            border-top: 1px solid #000;
            padding-top: 4px;
        }

        table.footer-table {
            width: 100%;
            border-collapse: collapse;
            font-family: "helvetica", "Arial", sans-serif;
            font-size: 8pt;
            line-height: 1.2;
        }

        table.footer-table td {
            vertical-align: bottom;
        }

        .footer-info {
            width: 65%;
            text-align: left;
        }

        .footer-branch {
            font-style: italic;
            font-weight: bold;
        }

        .footer-logos {
            width: 35%;
            text-align: right;
        }

        .footer-logos img {
            height: 10mm;
        }
    </style>
</head>

<body>

    <!-- Wrapper dengan tinggi pasti 272mm -->
    <div class="page-wrapper">

        {{-- Header perusahaan --}}
        <table class="doc-header">
            <tr>
                <td class="logo-cell"><img src="{{ $images['logo'] }}" alt="BUKAKA"></td>
                <td class="info-cell">
                    <div class="company">PT BUKAKA TEKNIK UTAMA Tbk</div>
                    <div class="info-text">Bukaka Industrial Estate - Jl. Raya Narogong – Bekasi km 19,5</div>
                    <div class="info-text">Cileungsi, Kab. Bogor 16820, Jawa Barat – Indonesia</div>
                    <div class="info-text">Phone: +62 21 8232323 | Website: www.bukaka.com</div>
                </td>
            </tr>
        </table>

        {{-- Judul dokumen --}}
        <div class="doc-title">
            <h4>PERJANJIAN KERJA KARYAWAN HARIAN</h4>
            <h4>No. {{ $contract->contract_number }}</h4>
        </div>

        <p>
            Pada hari ini,
            <strong>{{ $contract->created_at ? $contract->created_at->locale('id')->translatedFormat('l') : '................' }}</strong>,
            tanggal
            <strong>{{ $contract->created_at ? $contract->created_at->locale('id')->translatedFormat('d F Y') : '................' }}</strong>
            diadakan perjanjian kerja harian antara:
        </p>

        {{-- Data Perusahaan --}}
        <table class="data">
            <tr>
                <td width="25%">Nama</td>
                <td width="2%">:</td>
                <td>I.T Anasya</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>Pjs. HRD Coordinator</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>Jl. Mulawarman KM 21 Manggar Balikpapan</td>
            </tr>
        </table>

        <p>Pihak Kedua (disebut pihak Karyawan)</p>

        {{-- Data Karyawan --}}
        <table class="data">
            <tr>
                <td width="25%">Nama</td>
                <td width="2%">:</td>
                <td>{{ $contract->employee_name }}</td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>:</td>
                <td>{{ $contract->nik ?? '................' }}</td>
            </tr>
            <tr>
                <td>TTL</td>
                <td>:</td>
                <td>
                    {{ $contract->birth_place ?? '........' }},
                    {{ $contract->birth_date ? \Carbon\Carbon::parse($contract->birth_date)->format('d-m-Y') : '........' }}
                </td>
            </tr>
            <tr>
                <td>Umur</td>
                <td>:</td>
                <td>{{ $contract->age_at_contract ?? '........' }} Tahun</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>{{ $contract->gender ?? '........' }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>{{ $contract->address ?? '................' }}</td>
            </tr>
        </table>

        <p>Kedua belah pihak sepakat untuk mengadakan perjanjian kerja, dengan ketentuan sebagai berikut :</p>

        {{-- Ketentuan-Ketentuan --}}
        <table class="ketentuan">
            <tr>
                <td width="4%">1.</td>
                <td width="20%">Waktu</td>
                <td width="2%">:</td>
                <td>{{ $contract->start_date?->format('d M Y') }} sampai {{ $contract->end_date?->format('d M Y') }}
                </td>
            </tr>
            <tr>
                <td>2.</td>
                <td>Upah Kerja</td>
                <td>:</td>
                <td>
                    Per hari Rp {{ number_format($contract->basic_salary, 0, ',', '.') }} ( {{ $workHours }} jam kerja
                    dan {{ $contract->break_hours ?? '1' }} jam istirahat).
                    <br>a. Perhitungan kelebihan jam kerja adalah (Upah Kerja / {{ $workHours }}) x Jumlah jam lembur.
                    <br>b. Apabila karyawan tidak hadir, maka upah kerja tidak dibayarkan.
                </td>
            </tr>
            <tr>
                <td>3.</td>
                <td>Jabatan</td>
                <td>:</td>
                <td>{{ $contract->position }}</td>
            </tr>
            <tr>
                <td>4.</td>
                <td>Hari &amp; Jam Kerja</td>
                <td>:</td>
                <td>
                    {{ $contract->work_days ?? '6' }} hari kerja banding {{ $contract->off_days ?? '1' }} hari libur,
                    dengan ketentuan sebagai berikut :
                    <br>Jam datang {{ $startTime }} dan jam pulang {{ $endTime }}. Mengikuti aturan yang berlaku.
                </td>
            </tr>
            <tr>
                <td>5.</td>
                <td>Waktu Istirahat</td>
                <td>:</td>
                <td>Mengikuti aturan yang berlaku di perusahaan.</td>
            </tr>
            <tr>
                <td>6.</td>
                <td>Tata tertib</td>
                <td>:</td>
                <td>Mengikuti Tata tertib Kedisiplinan yang berlaku di Perusahaan</td>
            </tr>
            <tr>
                <td>7.</td>
                <td>Lokasi kerja</td>
                <td>:</td>
                <td>{{ $contract->work_location }}</td>
            </tr>
            <tr>
                <td>8.</td>
                <td>Pembayaran</td>
                <td>:</td>
                <td>
                    Dilaksanakan 1 kali dalam sebulan yaitu tanggal {{ $contract->payment_date ?? '05' }} (Transfer
                    Bank).
                    Apabila tanggal pembayaran jatuh pada hari Sabtu maka dibayarkan 1 hari sebelumnya, dan apabila
                    jatuh pada hari Minggu maka dibayarkan 1 hari setelahnya.
                    <br>Dihitung berdasarkan absensi / Timesheet kehadiran.
                </td>
            </tr>
            <tr>
                <td>9.</td>
                <td>Fasilitas</td>
                <td>:</td>
                <td>{{ ($contract->has_bpjs ?? true) ? 'BPJS' : '-' }}</td>
            </tr>
        </table>

        <p class="closing">
            Perusahaan sewaktu-waktu dapat memutuskan perjanjian kerja secara sepihak apabila kinerja karyawan tidak
            sesuai dengan standar penilaian, melanggar disiplin dan tata tertib perusahaan.<br>
            Kontrak Harian ini dapat berakhir sebelum tanggal akhir perjanjian jika pekerjaan telah selesai/proyek
            berakhir.<br>
            Demikian perjanjian ini dibuat secara sadar dan tidak ada paksaan dari siapapun serta ditandatangani oleh
            kedua belah pihak.
        </p>

        {{-- Tanda Tangan --}}
        <table class="signature">
            <tr>
                {{-- KOLOM KIRI (Pekerja) --}}
                <td>
                    <div class="sig-label">Pekerja</div>
                    <div class="sig-area">
                        @if ($images['employee'])
                            <img src="{{ $images['employee'] }}" alt="Employee Signature">
                        @endif
                    </div>
                    <div class="sig-name">{{ $contract->employee_name ?? '........................' }}</div>
                    <div class="sig-title">&nbsp;</div>
                </td>

                {{-- KOLOM KANAN (Perusahaan) --}}
                <td>
                    <div class="sig-label">Pihak Perusahaan<img class="sig-company-img" src="{{ $images['algy'] }}"
                            alt=""></div>
                    <div class="sig-area">
                        @if ($images['qr'])
                            <img src="{{ $images['qr'] }}" alt="QR Head Approval">
                        @endif
                    </div>
                    <div class="sig-name">I.T Anasya</div>
                    <div class="sig-title">PJS. HRD Coordinator</div>
                </td>
            </tr>
        </table>

        {{-- Footer Nempel Bawah --}}
        <div class="doc-footer">
            <table class="footer-table">
                <tr>
                    <td class="footer-info">
                        <div class="footer-branch">Cabang Balikpapan | Office &amp; Workshop :</div>
                        <div>Jl. Mulawarman Km 21 Manggar</div>
                        <div>Balikpapan 76116, Kalimantan Timur – INDONESIA</div>
                        <div>Phone : +62 542 743 312 (hunting) | Fax: +62 542 743 319</div>
                    </td>
                    <td class="footer-logos"><img src="{{ $images['footer'] }}" alt="NQA"></td>
                </tr>
            </table>
        </div>

    </div><!-- End page-wrapper -->

</body>

</html>