{{-- =========================================================
PDF VIEW — Perjanjian Kerja Project (DomPDF)
Multi-page, header & footer fixed di setiap halaman.
========================================================== --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $contract->title }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 30mm 15mm 25mm 15mm;
            /* top: 30mm (header), bottom: 25mm (footer) */
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", "times", serif;
            font-size: 10.5pt;
            line-height: 1.3;
            color: #000;
        }

        /* ============ HEADER — FIXED di setiap halaman ============ */
        .page-header {
            position: fixed;
            top: -20mm;
            left: 0;
            right: 0;
            height: 20mm;
            border-bottom: 1px solid #000;
        }

        .page-header table {
            width: 100%;
            border-collapse: collapse;
        }

        .page-header td {
            vertical-align: middle;
        }

        .page-header .logo-cell {
            width: 40%;
        }

        .page-header .logo-cell img {
            width: 130px;
        }

        .page-header .info-cell {
            width: 60%;
            text-align: right;
            font-family: "Helvetica", "Arial", sans-serif;
            font-size: 8.5pt;
            line-height: 1.25;
        }

        .page-header .company {
            font-size: 12px;
            font-weight: bold;
            color: #1685c7;
        }

        /* ============ FOOTER — FIXED di setiap halaman ============ */
        .page-footer {
            position: fixed;
            bottom: -18mm;
            left: 0;
            right: 0;
            height: 15mm;
            border-top: 1px solid #000;
            padding-top: 3px;
            font-family: "Helvetica", "Arial", sans-serif;
            font-size: 8pt;
            line-height: 1.25;
        }

        .page-footer table {
            width: 100%;
            border-collapse: collapse;
        }

        .page-footer .footer-info {
            width: 65%;
            text-align: left;
        }

        .page-footer .footer-branch {
            font-style: italic;
            font-weight: bold;
        }

        .page-footer .footer-logos {
            width: 35%;
            text-align: right;
        }

        .page-footer .footer-logos img {
            height: 10mm;
        }

        /* ============ KONTEN ============ */
        .doc-title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .doc-no {
            text-align: center;
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 12px;
        }

        p {
            font-size: 10.5pt;
            margin: 0 0 6px 0;
            text-align: justify;
            line-height: 1.3;
        }

        .pasal-title {
            font-weight: bold;
            font-size: 11pt;
            margin-top: 12px;
            margin-bottom: 2px;
            text-align: center;
        }

        .pasal-subtitle {
            font-weight: bold;
            font-size: 10.5pt;
            margin-bottom: 6px;
            text-align: center;
            text-transform: uppercase;
        }

        /* Tabel data karyawan/perusahaan */
        table.data-table {
            width: 80%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        table.data-table td {
            padding: 1px 2px;
            vertical-align: top;
            font-size: 10.5pt;
            line-height: 1.25;
        }

        .data-label {
            width: 25%;
        }

        .data-sep {
            width: 2%;
        }

        .data-value {
            width: 73%;
        }

        /* Indentasi paragraf */
        .indent {
            padding-left: 6mm;
        }

        .indent-2 {
            padding-left: 12mm;
        }

        /* ============ PARAF TABLE ============ */
        table.paraf-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: avoid;
        }

        table.paraf-table .paraf-title {
            text-align: center;
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding: 2px;
            background: #f0f0f0;
            font-size: 10pt;
        }

        table.paraf-table .paraf-box,
        table.paraf-table .paraf-box-hrd {
            width: 50%;
            height: 50px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #999;
        }

        table.paraf-table .signature-image,
        table.paraf-table .signature-image-3 {
            max-height: 45px;
            max-width: 150px;
        }

        /* ============ SIGNATURE AKHIR — pakai table (DomPDF tidak support flex) ============ */
        table.signature-final {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            page-break-inside: avoid;
        }

        table.signature-final td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 5px;
        }

        .signature-image-wrapper {
            height: 55px;
            line-height: 55px;
            margin: 4px 0;
        }

        .signature-image-wrapper img {
            max-height: 55px;
            max-width: 160px;
            vertical-align: middle;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            font-size: 10.5pt;
        }

        .signature-title {
            font-size: 9.5pt;
        }

        /* ============ DUA KOLOM LIST (BPJS) ============ */
        table.two-col-list {
            width: 80%;
            border-collapse: collapse;
            margin: 4px 0 6px 6mm;
        }

        table.two-col-list td {
            width: 50%;
            padding: 1px 0;
            font-size: 10.5pt;
        }

        /* ============ FORMULA ============ */
        .formula {
            font-family: "Courier New", monospace;
            font-weight: bold;
            padding-left: 6mm;
        }

        /* ============ PAGE BREAK KONTROL ============ */
        .avoid-break {
            page-break-inside: avoid;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>

<body>

    {{-- HEADER FIXED — muncul di setiap halaman --}}
    <div class="page-header">
        <table>
            <tr>
                <td class="logo-cell"><img src="{{ $images['logo'] }}" alt="BUKAKA"></td>
                <td class="info-cell">
                    <div class="company">PT BUKAKA TEKNIK UTAMA Tbk</div>
                    <div>Bukaka Industrial Estate - Jl. Raya Narogong – Bekasi km 19,5</div>
                    <div>Cileungsi, Kab. Bogor 16820, Jawa Barat – Indonesia</div>
                    <div>Phone: +62 21 8232323 | Website: www.bukaka.com</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- FOOTER FIXED — muncul di setiap halaman --}}
    <div class="page-footer">
        <table>
            <tr>
                <td class="footer-info">
                    <div class="footer-branch">Cabang Balikpapan | Office &amp; Workshop :</div>
                    <div>Jl. Mulawarman Km 21 Manggar – Balikpapan 76116, Kalimantan Timur – INDONESIA</div>
                    <div>Phone : +62 542 743 312 (hunting) | Fax: +62 542 743 319</div>
                </td>
                <td class="footer-logos"><img src="{{ $images['footer'] }}" alt="NQA"></td>
            </tr>
        </table>
    </div>

    {{-- =========================================================
    ISI KONTEN — semua pasal digabung, DomPDF auto-page-break
    ========================================================== --}}

    <div class="doc-title">{{ $contract->title }}</div>
    <div class="doc-no"><strong>NO : {{ $contract->contract_number }}</strong></div>

    <p>
        Pada hari ini <strong>
            {{ $contract->contract_date?->locale('id')->translatedFormat('l') ?? '................' }}
        </strong>
        tanggal <strong>{{ $contract->contract_date?->translatedFormat('d F Y') ?? '................' }}</strong>
        di <strong>Balikpapan</strong> telah diadakan dan disepakati perjanjian kerja antara :
    </p>

    <table class="data-table">
        <tr>
            <td class="data-label">Nama</td>
            <td class="data-sep">:</td>
            <td class="data-value"><strong>Muslimin</strong></td>
        </tr>
        <tr>
            <td class="data-label">Jabatan</td>
            <td class="data-sep">:</td>
            <td class="data-value">General Manager</td>
        </tr>
        <tr>
            <td class="data-label">Perusahaan</td>
            <td class="data-sep">:</td>
            <td class="data-value">PT Bukaka Teknik Utama Tbk. - Balikpapan</td>
        </tr>
        <tr>
            <td class="data-label">Jenis Usaha</td>
            <td class="data-sep">:</td>
            <td class="data-value">EPC (Engineering Procurement and Construction)</td>
        </tr>
        <tr>
            <td class="data-label">Alamat</td>
            <td class="data-sep">:</td>
            <td class="data-value">Jl. Mulawarman Km. 21 Manggar<br>Balikpapan – Kalimantan Timur</td>
        </tr>
    </table>

    <p style="text-align: center;"><strong>Balikpapan -- Kalimantan Timur</strong></p>

    <p>
        Dalam perjanjian kerja ini bertindak untuk dan atas nama Perusahaan PT. Bukaka Teknik Utama Tbk
        cabang Balikpapan yang berlokasi di Balikpapan, selanjutnya disebut sebagai pihak pertama,
        <strong>PERUSAHAAN.</strong>
    </p>

    <table class="data-table">
        <tr>
            <td class="data-label">Nama</td>
            <td class="data-sep">:</td>
            <td class="data-value"><strong>{{ $contract->employee_name ?? '................' }}</strong></td>
        </tr>
        <tr>
            <td class="data-label">NIK</td>
            <td class="data-sep">:</td>
            <td class="data-value">{{ $contract->nik ?? '................' }}</td>
        </tr>
        <tr>
            <td class="data-label">Dept.</td>
            <td class="data-sep">:</td>
            <td class="data-value">{{ $contract->department ?? '................' }}</td>
        </tr>
        <tr>
            <td class="data-label">No. KTP</td>
            <td class="data-sep">:</td>
            <td class="data-value">{{ $contract->ktp_number ?? '................' }}</td>
        </tr>
        <tr>
            <td class="data-label">T T L</td>
            <td class="data-sep">:</td>
            <td class="data-value">{{ $contract->birth_place ?? '................' }},
                {{ $contract->birth_date?->translatedFormat('d F Y') ?? '................' }}</td>
        </tr>
        <tr>
            <td class="data-label">Umur</td>
            <td class="data-sep">:</td>
            <td class="data-value">{{ $contract->age_at_contract ?? '................' }}</td>
        </tr>
        <tr>
            <td class="data-label">Jenis Kelamin</td>
            <td class="data-sep">:</td>
            <td class="data-value">{{ $contract->gender ?? '................' }}</td>
        </tr>
        <tr>
            <td class="data-label">Alamat</td>
            <td class="data-sep">:</td>
            <td class="data-value">{{ $contract->address ?? '................' }}</td>
        </tr>
    </table>

    <p>
        Dalam perjanjian kerja ini bertindak untuk dan atas namanya sendiri selanjutnya disebut sebagai
        pihak kedua, <strong>PEKERJA.</strong>
    </p>

    <p>
        Kedua belah pihak telah sepakat untuk mengadakan suatu perjanjian kerja yang mengatur dan memuat
        syarat -- syarat kerja sebagai berikut:
    </p>

    <div class="pasal-title">PASAL 1</div>
    <div class="pasal-subtitle">MASA BERLAKU</div>

    <p>
        Pihak Perusahaan mengadakan ikatan kerja dengan pihak pekerja untuk waktu tertentu terhitung dari
        tanggal <strong>{{ $contract->start_date?->translatedFormat('d F Y') ?? '................' }}</strong>
        sampai dengan tanggal
        <strong>{{ $contract->end_date?->translatedFormat('d F Y') ?? '................' }}</strong>
    </p>

    {{-- Partial pasal-pasal — tetap dipakai! Pastikan partial-partialnya pakai CSS class yang sama --}}
    @include('admin.hrd.contracts.partials.project.pasal2-hari-jam-kerja', ['contract' => $contract, 'type' => $type])
    @include('admin.hrd.contracts.partials.project.pasal3-status-pekerja', ['contract' => $contract, 'type' => $type])
    @include('admin.hrd.contracts.partials.project.pasal4-domisili', ['contract' => $contract, 'type' => $type])

    @if ($type !== 'phss-driver')
        <div class="pasal-title">PASAL 5</div>
        <div class="pasal-subtitle">PENDAPATAN DAN KESEJAHTERAAN PEKERJA</div>
        <p>1. Selama berlakunya Perjanjian Kerja Waktu Tertentu ini, pihak Perusahaan memberikan imbalan sebagai berikut :
        </p>
    @endif

    @include('admin.hrd.contracts.partials.project.pasal5-pendapatan', ['contract' => $contract, 'type' => $type])

    @if ($type === 'elis-phkt-5-2')
        <ol type="a" class="indent">
            <li>Uang makan dan uang transport diberikan apabila Pekerja bekerja di office/workshop, dan lokasi tertentu yang
                tidak disediakan fasilitas makan dan transport</li>
            <li>Uang makan dan transport tidak diberikan apabila fasilitas makan dan transport disediakan oleh Perusahaan
                atau user</li>
            <li>Tunjangan Laut hanya diberikan apabila Pekerja bekerja di Offshore.</li>
        </ol>
    @endif

    @if ($type === 'eni-civil-all-in' || $type === 'eni-muara-bakau-all-in' || $type === 'warlok-all-in')
        <ol type="a" class="indent">
            <li>Penggajian di atas sudah termasuk perhitungan apabila terjadi kelebihan jam kerja dan bekerja dihari libur.
            </li>
            <li>Apabila karyawan sedang stanby maka tidak mengurangi upah di atas.</li>
            <li>Apabila keryawan bekerja ke lokasi project maka tidak terhitung Dinas Luar, namun makan dan akomodasi akan
                disediakan.</li>
        </ol>
    @elseif (in_array($type, ['eni-smallcapital-all-in', 'lawe-lawe-all-in', 'phss-major-ai-1', 'phss-major-ai-2', 'phss-major-ai-3', 'phss-humas']))
        <p><strong>Catatan:</strong></p>
        <ol type="a" class="indent">
            <li>Penggajian di atas sudah termasuk perhitungan apabila terjadi kelebihan jam kerja (lembur) di hari kerja dan
                bekerja dihari off/ libur/ offday/ libur nasional.</li>
            <li>Pekerja bersedia bekerja jika diperintahkan oleh atasan/pimpinan saat hari kerja ataupun off/ libur/ libur
                nasional.</li>
            <li>Apabila Pekerja berada dalam status standby berdasarkan penugasan atau kebijakan Perusahaan, maka
                penghasilan (gaji all-in) tetap dibayarkan sesuai ketentuan dalam Perjanjian Kerja.</li>
        </ol>
    @endif

    @if ($type === 'eni-smallcapital-all-in' || $type === 'eni-smallcapital-reguler')
        <p>2. <strong>Pekerja</strong> yang telah bekerja selama 12 (dua belas) bulan berturut-turut mendapat cuti tahunan
            sebanyak 12 (dua belas) hari kerja. Hak cuti tahunan Pekerja berlaku setelah masa satu tahun masa kerja
            terhitung dari waktu Pekerja mulai masuk kerja</p>
    @else
        <p>2. Semua pekerja yang telah bekerja selama 12 (dua belas) bulan berturut-turut mendapat cuti tahunan sebanyak 12
            (dua belas) hari kerja. Hak cuti tahunan pekerja berlaku setelah masa satu tahun masa kerja terhitung dari waktu
            pekerja mulai masuk kerja. Cuti tahunan diatur sebagai berikut :</p>
        <p class="indent">a. Sebanyak-banyaknya 6 (enam) hari kerja atau sesuai ketentuan PT. Bukaka Teknik Utama Tbk.
            cabang Balikpapan ditetapkan sebagai cuti bersama (cuti masal) pada setiap Idul Fitri.</p>
        <p class="indent">b. Sisanya 6 (enam) hari kerja dapat dipergunakan menurut kepentingan pribadi masing-masing
            pekerja.</p>
        <p class="indent">c. Apabila pada saat cuti masal di Hari Raya Idul Fitri karena kondisi pekerjaan, pekerja wajib
            masuk maka kehadirannya dapat diperhitungkan sebagai lembur di hari libur atau menggeser cutinya.</p>
    @endif

    <p>3. <strong>Pekerja</strong> diikutsertakan dalam Program <strong>BPJS Ketenagakerjaan</strong> yang meliputi :
    </p>
    <table class="two-col-list">
        <tr>
            <td>a. Jaminan Kematian</td>
            <td>c. Jaminan Hari Tua</td>
        </tr>
        <tr>
            <td>b. Jaminan Kecelakaan Kerja</td>
            <td>d. Jaminan Pensiun</td>
        </tr>
    </table>
    <p><strong>Pekerja</strong> menanggung 2% untuk Jaminan Hari Tua dan 1% untuk Jaminan Pensiun yang perhitungannya
        berdasarkan gaji pokok (Sesuai dengan Undang -- Undang / Peraturan Pemerintah) dan dipotong saat pembayaran
        gaji.</p>
    <p>4. <strong>Pekerja</strong> diikutsertakan dalam Program <strong>BPJS Kesehatan</strong> untuk Jaminan
        Pemeliharaan Kesehatan dimana pekerja menanggung 1% dari gaji pokok (Sesuai dengan Undang -- Undang / Peraturan
        Pemerintah) dan dipotong saat pembayaran gaji.</p>
    <p>5. <strong>Pekerja</strong> mendapatkan Tunjangan Hari Raya dibayarkan dan dilaksanakan minimum sesuai dengan
        ketentuan perundang-undangan yang berlaku saat ini berdasarkan <strong>gaji pokok</strong>. Pekerja yang
        mempunyai masa kerja kurang dari 1 (satu) tahun, Tunjangan Hari Raya dihitung secara proporsional. Tunjangan
        Hari Raya dibayarkan dan dilaksanakan pada saat Hari Raya Idul Fitri berlaku untuk semua Pekerja yang Muslim /
        Non Muslim</p>

    @include('admin.hrd.contracts.partials.project.pasal5-attendance', ['contract' => $contract, 'type' => $type])

    <div class="pasal-title">PASAL 6</div>
    <div class="pasal-subtitle">KENAIKAN GAJI POKOK</div>

    <p>1. Kenaikan gaji pokok dilakukan sesuai dengan kondisi perusahaan pada bulan Januari tahun berjalan.</p>
    <p>2. Kenaikan gaji pokok berdasarkan pertimbangan kondisi perusahaan dan / atau melihat hasil penilaian dan
        evaluasi. Besarnya kenaikan gaji pokok sesuai dengan kemampuan perusahaan.</p>

    @include('admin.hrd.contracts.partials.project.pasal7-lembur', ['contract' => $contract, 'type' => $type])

    <div class="pasal-title">PASAL 8</div>
    <div class="pasal-subtitle">KETENTUAN UPAH WAKTU SAKIT</div>

    <p>1. Pekerja yang tidak dapat melaksanakan pekerjaannya karena sakit berhak memperoleh upah selama masa sakit,
        dengan ketentuan Pekerja wajib memberitahukan ketidakhadirannya kepada Perusahaan dan menyerahkan surat
        keterangan dokter yang sah sesuai dengan prosedur Perusahaan.</p>
    <p>2. Pembayaran upah selama Pekerja tidak dapat bekerja karena sakit dilakukan dengan ketentuan sebagai berikut:
    </p>
    <p class="indent">a. Untuk 4 (empat) bulan pertama, dibayarkan sebesar <strong>100% (seratus persen)</strong> dari
        upah.</p>
    <p class="indent">b. Untuk 4 (empat) bulan kedua, dibayarkan sebesar <strong>75% (tujuh puluh lima persen)</strong>
        dari upah.</p>
    <p class="indent">c. Untuk 4 (empat) bulan ketiga, dibayarkan sebesar <strong>50% (lima puluh persen)</strong> dari
        upah.</p>
    <p class="indent">d. Untuk bulan-bulan berikutnya sampai dengan dilakukannya Pemutusan Hubungan Kerja (PHK),
        dibayarkan sebesar <strong>25% (dua puluh lima persen)</strong> dari upah.</p>
    <p>3. Untuk sakit serius, menjalani rawat inap, sakit berkepanjangan, atau kondisi kesehatan tertentu, Pekerja
        menyerahkan surat keterangan dari dokter yang merawat yang menyatakan bahwa Pekerja telah dapat kembali bekerja.
    </p>
    <p>4. Dalam hal Pekerja mengalami sakit berkepanjangan, menjalani perawatan atau pengobatan dalam jangka waktu yang
        menyebabkan Pekerja tidak dapat melaksanakan pekerjaannya sampai dengan berakhirnya jangka waktu PKWT, maka
        hubungan kerja berakhir sesuai dengan tanggal berakhirnya PKWT sebagaimana tercantum dalam Perjanjian Kerja.
        Dalam hal tersebut, Perusahaan tidak berkewajiban untuk memperpanjang atau memperbarui PKWT</p>

    <div class="pasal-title">PASAL 9</div>
    <div class="pasal-subtitle">PENEGAKAN DISIPLIN</div>

    <p><strong>1. Ketidakhadiran Tanpa Izin dan Mangkir</strong></p>
    <p class="indent"><strong>a. Ketidakhadiran Tidak Berturut-turut (Akumulatif)</strong></p>
    <p class="indent">Pekerja dilarang tidak masuk kerja tanpa izin dari atasan langsung dan/atau pihak User. Setiap
        ketidakhadiran tanpa izin atau tanpa keterangan tertulis yang sah yang terjadi <strong>tidak secara
            berturut-turut</strong> dan <strong>terakumulasi dalam jangka waktu 1 (satu) bulan periode berjalan</strong>
        dikualifikasikan sebagai pelanggaran disiplin kerja.</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">- Pelanggaran pertama: Surat Peringatan Pertama (SP I)</p>
    <p class="indent-2">- Pelanggaran kedua: Surat Peringatan Kedua (SP II)</p>
    <p class="indent-2">- Pelanggaran ketiga: Surat Peringatan Ketiga (SP III)</p>
    <p class="indent"><strong>b. Ketidakhadiran Berturut-turut (Mangkir)</strong></p>
    <p class="indent">Dalam hal Pekerja tidak masuk kerja selama <strong>5 (lima) hari kerja atau lebih secara
            berturut-turut tanpa izin atau keterangan tertulis yang sah</strong>, dan setelah dilakukan pemanggilan
        secara patut dan tertulis <strong>sebanyak 2 (dua) kali</strong> kepada Pekerja (pemanggilan pertama minimal
        hari ke-3; pemanggilan kedua minimal hari ke-4), maka Perusahaan dapat melakukan Pemutusan Hubungan Kerja (PHK)
        dengan alasan mangkir (pelanggaran disiplin oleh Pekerja) sesuai ketentuan Pasal 51 Peraturan Pemerintah Nomor
        35 Tahun 2021.</p>

    @include('admin.hrd.contracts.partials.project.pasal9-kepatuhan-jam-kerja', ['contract' => $contract, 'type' => $type])

    <p>3. <strong>Keselamatan, Kesehatan Kerja (K3), dan Fasilitas</strong></p>
    <p class="indent">Setiap Pekerja Lapangan wajib mematuhi seluruh ketentuan keselamatan dan kesehatan kerja (K3),
        termasuk kewajiban menggunakan Alat Pelindung Diri (APD/PPE) secara lengkap dan benar serta mengenakan tanda
        pengenal (ID Card) resmi yang dikeluarkan oleh Perusahaan dan/atau User selama berada di area kerja.</p>
    <p>Sanksi :</p>
    <p class="indent-2">- Pelanggaran ke-1: Teguran tertulis</p>
    <p class="indent-2">- Pelanggaran ke-2: Surat Peringatan Pertama (SP I)</p>
    <p class="indent-2">- Pelanggaran ke-3: Surat Peringatan Kedua (SP II)</p>
    <p class="indent-2">- Pelanggaran ke-4: Surat Peringatan Ketiga (SP III)</p>

    <p>4. <strong>Ketertiban dan Keamanan Perusahaan</strong></p>
    <p class="indent">Pekerja bersedia dilakukan pemeriksaan barang bawaan oleh petugas keamanan (security) pada saat
        memasuki dan/atau meninggalkan lingkungan kerja sepanjang dilakukan secara wajar dan sesuai dengan standar
        operasional prosedur Perusahaan.</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">- Pelanggaran pertama: Surat Peringatan Pertama (SP I)</p>
    <p class="indent-2">- Pelanggaran kedua: Surat Peringatan Kedua (SP II)</p>
    <p class="indent-2">- Pelanggaran ketiga: Surat Peringatan Ketiga (SP III)</p>

    @if($type !== 'sched-5-2')
        <p>5. <strong>Larangan Tidur dan Kelalaian di Jam Kerja</strong></p>
        <p class="indent">Pekerja dilarang tidur pada jam kerja di luar waktu istirahat atau melakukan aktivitas pribadi
            yang melalaikan tugas dan tanggung jawab pekerjaan sehingga mengganggu produktivitas, keselamatan kerja,
            dan/atau operasional Perusahaan.</p>
        <p class="indent">Sanksi:</p>
        <p class="indent-2">- Pelanggaran pertama: Surat Peringatan Pertama (SP I)</p>
        <p class="indent-2">- Pelanggaran kedua: Surat Peringatan Kedua (SP II)</p>
        <p class="indent-2">- Pelanggaran ketiga: Surat Peringatan Ketiga (SP III)</p>
    @endif

    <p>6. <strong>Kewajiban Pemutakhiran Data Pekerja</strong></p>
    <p class="indent">Pekerja wajib memberikan keterangan tertulis kepada Perusahaan mengenai setiap perubahan data
        pribadi dan/atau data keluarga paling lambat 7 (tujuh) hari kalender sejak terjadinya perubahan disertai dengan
        dokumen pendukung yang sah berdampak pada administrasi ketenagakerjaan, termasuk namun tidak terbatas pada:</p>
    <p class="indent">1. Perubahan alamat tempat tinggal dan/atau domisili;</p>
    <p class="indent">2. Perubahan nomor telepon dan/atau alamat surat elektronik (email);</p>
    <p class="indent">3. Perubahan status perkawinan;</p>
    <p class="indent">4. Kelahiran anak;</p>
    <p class="indent">5. Kematian anggota keluarga inti;</p>
    <p class="indent">6. Perubahan identitas kependudukan (ktp, kk, atau dokumen sejenis);</p>
    <p class="indent">7. Perubahan data rekening bank untuk pembayaran upah;</p>
    <p class="indent">8. Perubahan pihak yang menjadi ahli waris atau penerima manfaat hak ketenagakerjaan.</p>
    <p><strong>Sanksi :</strong> Surat Peringatan Pertama (SP I)</p>

    <div class="pasal-title">PASAL 10</div>
    <div class="pasal-subtitle">PELANGGARAN TATA TERTIB</div>

    <p><strong>Ketentuan Umum:</strong></p>
    <p>1. Setiap Pekerja wajib mematuhi seluruh tata tertib, kode etik, serta standar prosedur kerja Perusahaan,
        termasuk kepatuhan penuh terhadap aturan <strong>HSE (<em>Health, Safety, and Environment</em>)</strong> demi
        menjamin keselamatan jiwa, keamanan aset, dan kelestarian lingkungan kerja.</p>
    <p>2. Pelanggaran terhadap ketentuan ini dikenakan sanksi sesuai tingkat kesalahan dan dampaknya, mulai dari
        <strong>Surat Peringatan (SP I, II, III), Skorsing, hingga Pemutusan Hubungan Kerja (PHK)</strong>, berdasarkan
        regulasi ketenagakerjaan yang berlaku serta kebijakan internal Perusahaan.</p>
    <p>3. Khusus untuk jenis pelanggaran yang diklasifikasikan sebagai <strong>Pelanggaran Mendesak</strong>, Perusahaan
        berhak menjatuhkan sanksi <strong>Pemutusan Hubungan Kerja (PHK)</strong> secara langsung tanpa melalui tahapan
        pemberian Surat Peringatan secara berturut-turut, sebagaimana diatur dalam <strong>Pasal 52 ayat (2) Peraturan
            Pemerintah No. 35 Tahun 2021</strong>.</p>
    <p>4. Khusus sanksi PHK atas pelanggaran berulang dan atau pelanggaran berat-mendesak, maka Perusahaan <strong>tidak
            berkewajiban membayarkan ganti rugi sisa masa kontrak</strong> sebagaimana dimaksud dalam Pasal 62
        Undang-Undang Nomor 13 Tahun 2003.</p>

    <p><strong>A. Ketertiban dan Kepatuhan Kerja</strong></p>
    <p>1. <strong>Standar Penampilan:</strong> Pekerja pria dilarang berambut panjang, gondrong, atau menguncir rambut
        yang tidak sesuai dengan ketentuan kerapian dan standar penampilan Perusahaan.</p>
    <p class="indent">Kategori Pelanggaran: Ringan</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Surat Peringatan Pertama (SP I)</p>
    <p class="indent-2">Pelanggaran ke-2: Surat Peringatan Kedua (SP II)</p>
    <p class="indent-2">Pelanggaran ke-3: Skorsing 1 (satu) minggu</p>

    <p>2. <strong>Penyalahgunaan Waktu Kerja:</strong> Pekerja dilarang berdagang bukan untuk kepentingan perusahaan dan
        tidak berkaitan dengan tugas dan tanggung jawab pekerjaan pada jam kerja.</p>
    <p class="indent">Kategori Pelanggaran: Sedang</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: SP I</p>
    <p class="indent-2">Pelanggaran ke-2: SP II</p>
    <p class="indent-2">Pelanggaran ke-3: SP III atau Skorsing</p>

    <p>3. <strong>Insubordinasi:</strong> Pekerja dilarang menolak atau mengabaikan perintah atasan yang sah dan
        berkaitan langsung dengan pelaksanaan tugas pekerjaan.</p>
    <p class="indent">Kategori Pelanggaran: Sedang</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: SP I</p>
    <p class="indent-2">Pelanggaran ke-2: SP II</p>
    <p class="indent-2">Pelanggaran ke-3: SP III atau Skorsing</p>

    <p>4. <strong>Mengabaikan Prosedur Kerja:</strong> Pekerja wajib mematuhi prosedur kerja sesuai surat edaran
        instruksi teknis, serta program kerja yang ditetapkan oleh Perusahaan atau User.</p>
    <p class="indent">Kategori Pelanggaran: Sedang - Berat</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>5. <strong>Keterangan Tidak Benar:</strong> Pekerja dilarang memberikan laporan, data, atau informasi yang tidak
        benar terkait aset, pekerjaan, atau kegiatan operasional Perusahaan.</p>
    <p class="indent">Kategori Pelanggaran: Berat</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Skorsing</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>6. <strong>Kerahasiaan Perusahaan:</strong> Pekerja terbukti membocorkan informasi atau rahasia internal
        Perusahaan tanpa izin yang sah.</p>
    <p class="indent">Kategori Pelanggaran: Mendesak</p>
    <p class="indent">Sanksi: PHK</p>

    <p>7. <strong>Kerusakan Materiil:</strong> Pekerja melakukan tindakan yang mengakibatkan kerusakan atau kerugian
        terhadap aset Perusahaan/User atau mempersulit kegiatan perusahaan dan atau menyebabkan kecelakaan kerja.</p>
    <p class="indent">Kategori Pelanggaran: <strong>Ringan / Berat / Mendesak</strong></p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">a. Apabila berdampak ringan dan tidak menimbulkan kerugian material yang signifikan: Surat
        Peringatan Pertama dan Terakhir</p>
    <p class="indent-2">b. Apabila menimbulkan kerugian material besar, kecelakaan serius, gangguan operasional, potensi
        fatalitas, kebakaran, ledakan, atau pelanggaran K3 berat: Pemutusan Hubungan Kerja (PHK)</p>

    <p>8. <strong>Senjata dan Minuman Keras:</strong> Pekerja dilarang membawa, menyimpan, menggunakan, atau mengancam
        dengan senjata tajam, senjata api, maupun minuman keras di lingkungan kerja.</p>
    <p class="indent">Kategori Pelanggaran: Berat / Mendesak</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">a. Apabila hanya membawa: Skorsing</p>
    <p class="indent-2">b. Apabila menimbulkan kerugian material besar, kecelakaan serius, gangguan operasional, potensi
        fatalitas, kebakaran, ledakan, atau pelanggaran K3 berat: Pemutusan Hubungan Kerja (PHK)</p>

    <p>9. <strong>Narkotika:</strong> Pekerja dilarang membawa, menyimpan, menjual, membeli, atau mengonsumsi narkotika
        dan zat adiktif terlarang di dalam maupun di luar lingkungan kerja.</p>
    <p class="indent">Kategori Pelanggaran: Mendesak</p>
    <p class="indent">Sanksi: PHK</p>

    <p><strong>B. LARANGAN MEROKOK (K3 &amp; ZERO ACCIDENT)</strong></p>
    <p>10. Merokok pada waktu jam kerja di area yang dilarang merokok/ area terbatas di Office &amp; Workshop.</p>
    <p class="indent">Kategori Pelanggaran: Berat / Mendesak</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">a. Tidak menyebabkan Kebakaran atau kerugian materil</p>
    <p class="indent-2" style="padding-left:20mm">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2" style="padding-left:20mm">Pelanggaran ke-2: PHK</p>
    <p class="indent-2">b. Menyebabkan Kebakaran atau kerugian materil besar : PHK</p>

    <p>11. Merokok pada waktu jam istirahat di area yang dilarang merokok/ area terbatas di Office &amp; Workshop</p>
    <p class="indent">Kategori Pelanggaran: Berat / Mendesak</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">a. Tidak menyebabkan Kebakaran atau kerugian materil</p>
    <p class="indent-2" style="padding-left:20mm">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2" style="padding-left:20mm">Pelanggaran ke-2: PHK</p>
    <p class="indent-2">b. Menyebabkan Kebakaran atau kerugian materil besar : PHK</p>

    <p>12. Merokok pada waktu jam kerja di area yang dilarang merokok/area terbatas di wilayah User.</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">a. Tidak menyebabkan Kebakaran atau kerugian materil</p>
    <p class="indent-2" style="padding-left:20mm">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2" style="padding-left:20mm">Pelanggaran ke-2: PHK</p>
    <p class="indent-2">b. Menyebabkan Kebakaran atau kerugian materil besar : PHK</p>

    <p>13. Merokok pada waktu jam istirahat di area yang dilarang merokok/area terbatas di wilayah User.</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">a. Tidak menyebabkan Kebakaran atau kerugian materil</p>
    <p class="indent-2" style="padding-left:20mm">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2" style="padding-left:20mm">Pelanggaran ke-2: PHK</p>
    <p class="indent-2">b. Menyebabkan Kebakaran atau kerugian materil besar : PHK</p>

    <p><strong>C. PERILAKU, ETIKA &amp; INFORMASI ELEKTRONIK</strong></p>
    <p>14. <strong>Penggunaan Perangkat Elektronik Terlarang:</strong> Pekerja membawa, menggunakan HP atau perangkat
        elektronik sejenis di area yang dilarang/ area terbatas yang ditetapkan Perusahaan/User.</p>
    <p class="indent">Kategori Pelanggaran: Berat</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>15. <strong>Pemalsuan Administrasi:</strong> Pekerja dilarang menggunakan atau menyerahkan dokumen palsu (ijazah,
        sertifikat, surat keterangan dokter atau surat keterangan resmi lainnya) yang berhubungan dengan prosedur kerja
        atau kepentingan hubungan kerja.</p>
    <p class="indent">Kategori Pelanggaran: Berat</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>16. <strong>Manipulasi MCU/Kesehatan:</strong> Pekerja dilarang memanipulasi pemeriksaan kesehatan atau
        menggunakan identitas orang lain atau diwakilkan orang lain dalam pelaksanaan Medical Check-Up.</p>
    <p class="indent">Kategori Pelanggaran: Berat</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>17. <strong>Pencurian:</strong> Terbukti mengambil barang atau aset perusahaan, kepemilikan pekerja lain yang
        bukan miliknya secara tidak sah di lingkungan kerja.</p>
    <p class="indent">Kategori Pelanggaran: Mendesak</p>
    <p class="indent">Sanksi: PHK</p>

    <p>18. <strong>Etika Verbal:</strong> Pekerja dilarang berkata kasar, menghina, atau merendahkan rekan kerja di
        lingkungan kerja.</p>
    <p class="indent">Kategori Pelanggaran: Ringan</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>19. <strong>Vandalisme:</strong> Merusak atau mencoret fasilitas Perusahaan/User secara sengaja.</p>
    <p class="indent">Kategori Pelanggaran: Sedang</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Skorsing maksimal 1 (satu) minggu</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>20. <strong>Intimidasi:</strong> Mengancam secara fisik atau psikis terhadap atasan, bawahan, rekan kerja, atau
        keluarganya.</p>
    <p class="indent">Kategori Pelanggaran: Berat</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Skorsing maksimal 2 (dua) minggu</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>21. <strong>Perjudian</strong>: Terbukti melakukan kegiatan perjudian dalam bentuk apa pun di lingkungan kerja.
    </p>
    <p class="indent">Kategori Pelanggaran: Mendesak</p>
    <p class="indent">Sanksi: PHK</p>

    <p>22. <strong>Perbuatan Asusila:</strong> Terbukti melakukan pelecehan, tindakan tidak bermoral, pornografi, atau
        pornoaksi kepada rekan kerja.</p>
    <p class="indent">Kategori Pelanggaran: Mendesak</p>
    <p class="indent">Sanksi: PHK</p>

    <p>23. <strong>Kekerasan Fisik:</strong> Berkelahi, memukul, melukai orang lain, membunuh, atau melakukan tindak
        pidana hukum lainnya baik rekan kerja maupun keluarganya baik di lingkungan kerja ataupun diluar lingkungan
        kerja.</p>
    <p class="indent">Kategori Pelanggaran: Mendesak</p>
    <p class="indent">Sanksi: PHK</p>

    <p>24. <strong>Pelanggaran Akses:</strong> Memasuki area Perusahaan di luar jam kerja tanpa izin atasan atau
        pimpinan perusahaan.</p>
    <p class="indent">Kategori Pelanggaran: Ringan → Sedang</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: SP I</p>
    <p class="indent-2">Pelanggaran ke-2: SP II</p>
    <p class="indent-2">Pelanggaran ke-3: SP III</p>
    <p class="indent-2">Pelanggaran ke-4: PHK</p>

    <p>25. <strong>Kecerobohan Alat Kerja</strong>: Menggunakan peralatan/perangkat kerja, bahan-bahan baku serta barang
        lain milik perusahaan/user secara sengaja ceroboh hingga menimbulkan kerusakan atau kerugian bagi perusahaan.
    </p>
    <p class="indent">Kategori Pelanggaran: Berat</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Skorsing minimal 1 (satu) minggu</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>26. <strong>Pembangkangan Medis:</strong> Menolak perintah melakukan pemeriksaan kesehatan atau MCU dan atau
        tidak mematuhi petunjuk dokter.</p>
    <p class="indent">Kategori Pelanggaran: Berat</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>27. <strong>Penyalahgunaan Atribut Kerja:</strong> Meminjamkan atau mengalihkan APD/seragam kepada pihak luar
        tanpa izin.</p>
    <p class="indent">Kategori Pelanggaran: Ringan</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>28. <strong>Hasutan Pelanggaran:</strong> Mengajak, menghasut atau membantu Pekerja lain melanggar tata tertib.
    </p>
    <p class="indent">Kategori Pelanggaran: Mendesak</p>
    <p class="indent">Sanksi: PHK</p>

    <p>29. <strong>Kelalaian Tugas:</strong> Lalai menjalankan tugas hingga menimbulkan kerugian bagi Perusahaan.</p>
    <p class="indent">Kategori Pelanggaran: Berat</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>30. <strong>Persaingan Usaha:</strong> Melakukan usaha sejenis dengan Perusahaan dan atau memanfaatkan fasilitas
        perusahaan untuk mendukung usaha pribadi selama masih terikat hubungan kerja.</p>
    <p class="indent">Kategori Pelanggaran: Sedang-Berat</p>
    <p class="indent">Sanksi:</p>
    <p class="indent-2">Pelanggaran ke-1: Surat Peringatan Pertama dan Terakhir</p>
    <p class="indent-2">Pelanggaran ke-2: PHK</p>

    <p>31. <strong>Tindak Pidana:</strong> Pekerja dinyatakan bersalah melakukan tindak criminal/pidana berdasarkan
        putusan aparat penegak hukum.</p>
    <p class="indent">Kategori Pelanggaran: Mendesak</p>
    <p class="indent">Sanksi: PHK</p>

    <p><strong>E. LAIN-LAIN</strong></p>
    <p>32. <strong>Diskresi Perusahaan:</strong> Perbuatan atau tindakan Pekerja yang belum diatur secara khusus dalam
        aturan perusahaan atau kontrak kerja ini, namun berdasarkan penilaian objektif terbukti merusak citra dan atau
        merugikan Perusahaan, mengganggu operasional, melanggar kepatutan kerja, atau menimbulkan risiko terhadap
        keselamatan, keamanan, dan ketertiban kerja.</p>
    <p class="indent">Kategori Pelanggaran: <strong>Ringan → Mendesak</strong></p>
    <p class="indent">Sanksi:</p>
    <p class="indent">Surat Peringatan Pertama (SP I) sampai dengan Pemutusan Hubungan Kerja (PHK) ataupun PHK Langsung
        (tanpa urutan SP -- pelanggaran mendesak), dengan memperhatikan tingkat kesalahan, dampak yang ditimbulkan, dan
        ketentuan peraturan perundang-undangan yang berlaku.</p>

    <div class="pasal-title">PASAL 11</div>
    <div class="pasal-subtitle">ALIH TUGAS</div>

    <p>Pekerja bersedia sewaktu -- waktu dialih tugaskan oleh Perusahaan ke bagian / jabatan / daerah lain sesuai
        keperluan yang akan diatur kemudian.</p>

    <div class="pasal-title">PASAL 12</div>
    <div class="pasal-subtitle">AKHIR PERJANJIAN KERJA</div>

    <p>1. Perusahaan memberikan Uang Kompensasi kepada Pekerja pada saat berakhirnya Perjanjian Kerja Waktu Tertentu ini
        dengan aturan sebagai berikut:</p>
    <p class="indent">a. Uang Kompensasi diberikan kepada Pekerja yang telah mempunyai masa kerja paling sedikit 1
        (satu) bulan secara terus menerus.</p>
    <p class="indent">b. Perhitungan besaran Uang Kompensasi adalah proporsional sesuai dengan masa kerja yang telah
        dijalani, dengan menggunakan formula yang ditetapkan dalam Peraturan Pemerintah Nomor 35 Tahun 2021 yaitu:</p>
    <p class="formula">(Masa Kerja (bulan) / 12) x Gaji Pokok).</p>

    <p>2. Apabila Perusahaan mengakhiri Hubungan Kerja sebelum berakhirnya jangka waktu yang ditetapkan dalam Perjanjian
        ini, dan pengakhiran tersebut bukan disebabkan oleh pelanggaran disiplin dan tata tertib perusahaan, maka:</p>
    <p class="indent">a. Perusahaan memberikan Uang Kompensasi kepada Pekerja yang besarnya dihitung berdasarkan jangka
        waktu PKWT yang telah dilaksanakan oleh Pekerja (sesuai poin 1).</p>
    <p class="indent">b. Perusahaan membayar ganti rugi kepada Pekerja sebesar Upah Pekerja sampai batas waktu
        berakhirnya jangka waktu PKWT berdasarkan gaji pokok. (Sesuai Pasal 62 UU Ketenagakerjaan).</p>

    <p>3. Apabila Pekerja mengundurkan diri atas kemauan sendiri atau dianggap mengundurkan diri oleh perusahaan sebelum
        berakhirnya jangka waktu yang ditetapkan dalam Perjanjian ini, maka:</p>
    <p class="indent">a. Pekerja berhak atas Uang Kompensasi yang besarnya dihitung berdasarkan jangka waktu PKWT yang
        telah dilaksanakan oleh Pekerja (sesuai poin 1).</p>
    <p class="indent">b. Pekerja membayar ganti rugi kepada Perusahaan sebesar Upah Pekerja sampai batas waktu
        berakhirnya jangka waktu PKWT berdasarkan gaji pokok. (Sesuai Pasal 17 PP 35/2021).</p>
    <p class="indent">c. Pembayaran Uang Kompensasi sebagaimana dimaksud pada butir (a) dapat diperhitungkan
        (dikompensasikan) dengan kewajiban pembayaran ganti rugi oleh Pekerja kepada Perusahaan.</p>

    <p>4. Pekerja tidak hadir selama 5 (Lima) hari dalam 1 (satu) bulan secara berturut -- turut, tanpa izin atau tanpa
        alasan yang bisa dipertanggung jawabkan dan atau telah dipanggil secara patut dan tertulis sebanyak 2 (dua) kali
        maka dapat di PHK karena mangkir (PP 35 pasal 51).</p>
    <p>5. Pekerja tidak berhak menuntut ganti rugi kontrak dan hanya akan menerima pendapatan sampai saat tanggal
        pemutusan Perjanjian Kerja Waktu Tertentu jika :</p>
    <p class="indent">a. Pekerja yang mengundurkan diri atau yang mangkir.</p>
    <p class="indent">b. Pekerja telah terbukti sah melakukan pelanggaran pasal disiplin dan tata tertib perusahaan
        dengan sanksi PHK, melalui bukti temuan atau dokumen perusahaan atau surat pendukung lainnya yang dapat
        dipertanggungjawabkan secara hukum.</p>
    <p class="indent">c. Atau, Pekerja telah terbukti sah melakukan pelanggaran disiplin dan tata tertib dengan sanksi
        PHK berdasarkan putusan pengadilan yang berkekuatan hukum tetap jika diperlukan (kategori kasus
        kriminal/penipuan dalam undang-undang pidana/perdata).</p>

    <p>6. Pemberitahuan pengunduran diri diberikan kepada Perusahaan selambat -- lambatnya 30 (tiga puluh) hari
        sebelumnya.</p>
    <p>7. Pekerja yang mengundurkan diri wajib menyelesaikan tanggungjawab pekerjaan / alih tugas kepada pekerja yang
        ditunjuk atasan.</p>

    <p>8. Apabila masa kerja Pekerja memenuhi persyaratan saat akhir hubungan kerja, maka Pekerja akan mendapatkan uang
        pengganti hak sesuai dengan Pasal 40 ayat (4) pada PP No. 35 Tahun 2021.</p>
    <p>9. Hasil Medical Check Up dinyatakan <em>UN-FIT</em> oleh dokter / user, sehingga Pekerja tidak dapat melakukan
        pekerjaan, maka perusahaan berhak untuk melakukan pemutusan perjanjian kerja ini yang penyelesaiannya berpedoman
        pada ketentuan perundang-undangan yang berlaku.</p>
    <p>10. Hasil evaluasi Pekerja dinilai tidak mampu dan tidak cakap oleh Perusahaan / User dalam melaksanakan tugasnya
        dan sudah di tempatkan di bidang lain yang sesuai apabila ada, dan / atau melanggar tata tertib yang ditetapkan
        oleh Perusahaan / User.</p>
    <p>11. Pekerja terikat perjanjian kerja dengan perusahaan lain.</p>
    <p>12. Pekerja Meninggal dunia.</p>

    <div class="pasal-title">PASAL 13</div>
    <div class="pasal-subtitle">PERSELISIHAN</div>
    <p>Bila timbul suatu perselisihan mengenai pelaksanaan Perjanjian kerja ini, akan diselesaikan secara musyawarah dan
        kekeluargaan. Bila tidak tercapai kesepakatan maka akan diselesaikan menurut peraturan perundang -- undangan
        yang berlaku di Wilayah Republik Indonesia.</p>

    <div class="pasal-title">PASAL 14</div>
    <div class="pasal-subtitle">KETENTUAN LAIN</div>

    <p>1. <strong>Perpanjangan atau Pembaruan Perjanjian Kerja</strong></p>
    <p class="indent">Apabila menjelang berakhirnya masa berlaku Perjanjian Kerja ini Perusahaan menilai masih
        memerlukan Pekerja, maka Perusahaan akan memberitahukan kepada Pekerja sebelum Perjanjian Kerja ini berakhir
        untuk dilakukan perpanjangan atau pembaruan Perjanjian Kerja sesuai dengan ketentuan peraturan
        perundang-undangan yang berlaku.</p>

    <p>2. <strong>Kondisi Pekerjaan dan Penempatan Pekerja</strong></p>
    <p class="indent">Apabila terjadi penundaan, masa menunggu, atau pengurangan pekerjaan, baik pada kegiatan proyek
        maupun operasional kantor, maka Perusahaan berhak menempatkan Pekerja dalam kondisi <em>stand by</em> dengan
        ketentuan upah (gaji pokok) tetap dibayarkan, atau menempatkan Pekerja pada pekerjaan, unit kerja, lokasi, atau
        proyek lain sesuai dengan kebutuhan Perusahaan.</p>

    <p>3. <strong>Penugasan pada Pekerjaan atau Proyek Lain</strong></p>
    <p class="indent">Apabila suatu pekerjaan atau proyek telah selesai dan Perusahaan memperoleh pekerjaan, proyek,
        atau kegiatan lain serta membutuhkan tenaga kerja, dan kinerja Pekerja dinilai memenuhi persyaratan, maka
        Pekerja dapat ditawarkan untuk dialihkan atau dilibatkan dalam pekerjaan atau proyek tersebut.</p>

    <p>4. <strong>Tanda Tangan dan Dokumen Elektronik</strong></p>
    <p class="indent">Para Pihak sepakat bahwa Perjanjian Kerja ini dapat ditandatangani secara langsung maupun tidak
        langsung, termasuk melalui tanda tangan elektronik, hasil pemindaian (scan), foto, atau media elektronik
        lainnya. Tanda tangan dan dokumen tersebut diakui sah, mengikat, dan mempunyai kekuatan hukum yang sama dengan
        naskah asli sesuai dengan ketentuan peraturan perundang-undangan yang berlaku.</p>

    <p>5. <strong>Keabsahan Salinan Perjanjian Kerja</strong></p>
    <p class="indent">Salinan Perjanjian Kerja ini dalam bentuk hasil pemindaian (scan), fotokopi, atau dokumen
        elektronik lainnya dinyatakan sah dan dapat dipergunakan sebagai alat bukti hukum yang mengikat Para Pihak.</p>

    <p>6. <strong>Pernyataan Kesepakatan Para Pihak</strong></p>
    <p class="indent">Perjanjian Kerja ini disepakati dan ditandatangani oleh Para Pihak dalam keadaan sadar, sehat
        jasmani dan rohani, tanpa adanya paksaan atau tekanan dari pihak manapun. Dengan ditandatanganinya Perjanjian
        Kerja ini, Para Pihak menyatakan telah membaca, memahami, dan menyetujui seluruh isi Perjanjian Kerja ini.</p>

    {{-- TANDA TANGAN AKHIR — pakai table, bukan flex --}}
    <table class="signature-final">
        <tr>
            <td>
                <div><strong>Pekerja</strong></div>
                <div class="signature-image-wrapper">
                    @if ($images['employee'])
                        <img src="{{ $images['employee'] }}" alt="Employee Signature">
                    @endif
                </div>
                <div class="signature-name">{{ $contract->employee_name ?? '........................' }}</div>
                <div class="signature-title">&nbsp;</div>
            </td>
            <td>
                <div><strong>PT BUKAKA TEKNIK UTAMA Tbk</strong></div>
                <div><strong>Cabang Balikpapan</strong></div>
                <div class="signature-image-wrapper">
                    @if ($images['headQr'])
                        <img src="{{ $images['headQr'] }}" alt="QR Head Approval">
                    @endif
                </div>
                <div class="signature-name">IR. Muslimin Sanafi</div>
                <div class="signature-title">Head Of Balikpapan Branch</div>
            </td>
        </tr>
    </table>

</body>

</html>