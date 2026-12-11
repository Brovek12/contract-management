@extends('layouts.app')

@section('title', 'Tambah Contract Harian')

@section('content')
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="py-3 app-toolbar py-lg-6">
        <div id="kt_app_toolbar_container" class="container-xxl d-flex flex-stack">
            <div class="gap-2 d-flex flex-column justify-content-center">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('contracts.index') }}" class="btn btn-sm btn-light-primary">
                        <i class="ki-outline ki-arrow-left fs-3"></i> Kembali
                    </a>
                    <div>
                        <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">
                            Tambah Contract {{ strtoupper($type) }}
                        </h1>
                        <span class="text-gray-500 fs-7">
                            Kategori: <strong>{{ ucfirst($category) }}</strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Toolbar-->

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-xxl">
            <form action="{{ route('contracts.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="category" value="{{ $category }}">

                <!-- INFORMASI CONTRACT -->
                <div class="card mb-5">
                    <div class="card-header">
                        <div class="card-title">
                            <h2 class="fw-bold text-gray-900">Informasi Contract</h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-md-6">
                                <label class="required form-label fw-semibold">No. Contract</label>
                                <input type="text" name="contract_number" class="form-control"
                                    placeholder="Contoh: PKWT/001/2026" value="{{ old('contract_number') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="required form-label fw-semibold">Tanggal Contract</label>
                                <input type="date" name="contract_date" id="contract-date" class="form-control"
                                    value="{{ old('contract_date', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="required form-label fw-semibold">Tanggal Mulai</label>
                                <input type="date" name="start_date" id="start-date" class="form-control"
                                    value="{{ old('start_date') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="required form-label fw-semibold">Tanggal Berakhir</label>
                                <input type="date" name="end_date" id="end-date" class="form-control"
                                    value="{{ old('end_date') }}" required>
                                <div class="text-muted fs-7 mt-2">Maksimal 21 hari dari tanggal mulai.</div>
                                @error('end_date')
                                <div class="text-danger fs-7">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-12">
                                <label class="required form-label fw-semibold">Judul Contract</label>
                                <input type="text" name="title" class="form-control"
                                    placeholder="Contoh: Perjanjian Kerja Karyawan Harian"
                                    value="{{ old('title', 'Perjanjian Kerja Karyawan Harian') }}" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">General Manager of Balikpapan Branch</label>
                                <select name="head_user_id" class="form-select" data-control="select2"
                                    data-placeholder="Pilih General Manager of Balikpapan Branch">
                                    <option value=""></option>
                                    @foreach ($heads as $head)
                                        <option value="{{ $head->id }}" {{ old('head_user_id') == $head->id ? 'selected' : '' }}>
                                            {{ $head->name }} @if ($head->employee_number) - {{ $head->employee_number }} @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DATA EMPLOYEE -->
                <div class="card mb-5">
                    <div class="card-header">
                        <div class="card-title">
                            <h2 class="fw-bold text-gray-900">Data Employee</h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-md-6">
                                <label class="required form-label fw-semibold">Employee</label>
                                <select name="user_id" id="employee-select" class="form-select" data-control="select2"
                                    data-placeholder="Pilih Employee" required>
                                    <option value=""></option>
                                  @foreach ($employees as $employee)
    <option value="{{ $employee->id }}"
        data-name="{{ $employee->name }}"
        data-nik="{{ $employee->employee_number }}"
        data-ktp="{{ $employee->no_ktp }}"
        data-birth="{{ $employee->tanggal_lahir ? \Carbon\Carbon::parse($employee->tanggal_lahir)->format('Y-m-d') : '' }}"
        {{ old('user_id') == $employee->id ? 'selected' : '' }}>
        {{ $employee->name }} @if ($employee->employee_number) - {{ $employee->employee_number }} @endif
    </option>
@endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Employee</label>
                                <input type="text" name="employee_name" id="employee-name" class="form-control bg-light"
                                    value="{{ old('employee_name') }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">NIK</label>
                                <input type="text" name="nik" class="form-control" placeholder="Nomor Induk Karyawan"
                                    value="{{ old('nik') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. KTP</label>
                                <input type="text" name="ktp_number" class="form-control" placeholder="Nomor KTP"
                                    value="{{ old('ktp_number') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tempat Lahir</label>
                                <input type="text" name="birth_place" class="form-control" placeholder="Contoh: Balikpapan"
                                    value="{{ old('birth_place') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Lahir</label>
                                <input type="date" name="birth_date" id="birth-date" class="form-control"
                                    value="{{ old('birth_date') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Umur</label>
                                <input type="number" name="age_at_contract" id="age-at-contract"
                                    class="form-control bg-light" value="{{ old('age_at_contract') }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Jenis Kelamin</label>
                                <select name="gender" class="form-select" data-control="select2">
                                    <option value="">Pilih</option>
                                    <option value="Laki-laki" {{ old('gender') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                                    </option>
                                    <option value="Perempuan" {{ old('gender') === 'Perempuan' ? 'selected' : '' }}>Perempuan
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea name="address" class="form-control" rows="1"
                                    placeholder="Alamat employee">{{ old('address') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PENEMPATAN & UPAH HARIAN -->
                <div class="card mb-5">
                    <div class="card-header">
                        <div class="card-title">
                            <h2 class="fw-bold text-gray-900">Penempatan & Detail Harian</h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Project (Opsional)</label>
                                <select name="project_id" class="form-select" data-control="select2"
                                    data-placeholder="Pilih Project">
                                    <option value=""></option>
                                    @foreach ($projects as $project)
                                        <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                            ({{ $project->code }}) {{ $project->name }} ({{ $project->owner }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="required form-label fw-semibold">Posisi / Jabatan</label>
                                <input type="text" name="position" class="form-control" placeholder="Contoh: Helper"
                                    value="{{ old('position') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="required form-label fw-semibold">Lokasi Kerja</label>
                                <input type="text" name="work_location" class="form-control"
                                    placeholder="Contoh: Balikpapan" value="{{ old('work_location') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="required form-label fw-semibold">Domisili</label>
                                <input type="text" name="domicile" class="form-control" placeholder="Contoh: Balikpapan"
                                    value="{{ old('domicile') }}" required>
                            </div>

                            <div class="col-md-12 mt-5">
                                <h4 class="fw-bold text-gray-800 mb-3">Pengaturan Jam & Pembayaran</h4>
                            </div>

                            <!-- Kolom-kolom baru untuk sinkronisasi -->
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Jam Datang</label>
                                <input type="time" name="work_start_time" id="work-start" class="form-control"
                                    value="{{ old('work_start_time', '08:00') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Jam Pulang</label>
                                <input type="time" name="work_end_time" id="work-end" class="form-control"
                                    value="{{ old('work_end_time', '17:00') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Jam Istirahat</label>
                                <div class="input-group">
                                    <input type="number" name="break_hours" id="break-hours" class="form-control" min="0"
                                        step="1" value="{{ old('break_hours', '1') }}">
                                    <span class="input-group-text">Jam</span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Jam Kerja</label>
                                <div class="input-group">
                                    <input type="number" name="work_hours" id="work-hours" class="form-control bg-light"
                                        value="{{ old('work_hours', '8') }}" readonly>
                                    <span class="input-group-text">Jam</span>
                                </div>
                                <div class="text-muted fs-7 mt-2">Otomatis: pulang - datang - istirahat.</div>
                            </div>

                            <div class="col-md-3 mt-4">
                                <label class="form-label fw-semibold">Hari Kerja</label>
                                <div class="input-group">
                                    <input type="number" name="work_days" class="form-control"
                                        value="{{ old('work_days', '6') }}">
                                    <span class="input-group-text">Hari</span>
                                </div>
                            </div>
                            <div class="col-md-3 mt-4">
                                <label class="form-label fw-semibold">Hari Libur</label>
                                <div class="input-group">
                                    <input type="number" name="off_days" class="form-control"
                                        value="{{ old('off_days', '1') }}">
                                    <span class="input-group-text">Hari</span>
                                </div>
                            </div>
                            <div class="col-md-3 mt-4">
                                <label class="form-label fw-semibold">Tanggal Pembayaran</label>
                                <div class="input-group">
                                    <span class="input-group-text">Tgl</span>
                                    <input type="number" name="payment_date" class="form-control" min="1" max="31"
                                        value="{{ old('payment_date', '05') }}">
                                </div>
                            </div>
                        {{-- BPJS Ketenagakerjaan --}}
<div class="col-md-3 mt-4">
    <label class="form-label fw-semibold">BPJS Ketenagakerjaan</label>
    <div class="form-check form-switch form-check-custom form-check-solid mt-3">
        <input type="hidden" name="has_bpjs_tk" value="0">
        <input class="form-check-input" type="checkbox" name="has_bpjs_tk" value="1" id="has-bpjs-tk"
            {{ old('has_bpjs_tk', '1') == '1' ? 'checked' : '' }}>
        <label class="form-check-label" for="has-bpjs-tk">Peserta BPJS TK</label>
    </div>
</div>

{{-- BPJS Kesehatan --}}
<div class="col-md-3 mt-4">
    <label class="form-label fw-semibold">BPJS Kesehatan</label>
    <div class="form-check form-switch form-check-custom form-check-solid mt-3">
        <input type="hidden" name="has_bpjs_kes" value="0">
        <input class="form-check-input" type="checkbox" name="has_bpjs_kes" value="1" id="has-bpjs-kes"
            {{ old('has_bpjs_kes', '1') == '1' ? 'checked' : '' }}>
        <label class="form-check-label" for="has-bpjs-kes">Peserta BPJS Kesehatan</label>
    </div>
</div>

                            {{-- Upah Harian --}}
                            <div class="col-md-6 mt-4">
                                <label class="required form-label fw-semibold">Upah Per Hari</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control currency-input" data-target="basic_salary"
                                        placeholder="0"
                                        value="{{ old('basic_salary') ? number_format((float) old('basic_salary'), 0, ',', '.') : '' }}"
                                        inputmode="numeric" autocomplete="off" required>
                                    <span class="input-group-text">/ Hari</span>
                                </div>
                                <input type="hidden" name="basic_salary" id="basic_salary"
                                    value="{{ old('basic_salary') }}">
                            </div>

                            {{-- Department --}}
                            <div class="col-md-6 mt-4">
                                <label class="form-label fw-semibold">Department</label>
                                <input type="text" name="department" id="employee-department" class="form-control"
                                    placeholder="Masukkan department" value="{{ old('department') }}">
                            </div>

                        </div>
                    </div>
                </div>

                <!-- ACTION -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('contracts.index') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ki-outline ki-save-2 fs-3"></i> Simpan Draft
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function () {
            // 4. Hitung Jam Kerja = pulang - datang - istirahat
            function calcWorkHours() {
                const s = $('#work-start').val(), e = $('#work-end').val();
                const brk = parseFloat($('#break-hours').val()) || 0;
                if (!s || !e) { $('#work-hours').val(''); return; }

                const [sh, sm] = s.split(':').map(Number);
                const [eh, em] = e.split(':').map(Number);
                let minutes = (eh * 60 + em) - (sh * 60 + sm);
                if (minutes <= 0) minutes += 24 * 60;          // shift lewat tengah malam

                const hours = Math.round(minutes / 60 - brk);
                $('#work-hours').val(hours > 0 ? hours : '');
            }
            $('#work-start, #work-end, #break-hours').on('input change', calcWorkHours);

            // 5. Batas maksimal 21 hari
            const MAX_DAYS = 21;
            const fmtDate = d => d.getFullYear() + '-' +
                String(d.getMonth() + 1).padStart(2, '0') + '-' +
                String(d.getDate()).padStart(2, '0');

            function warnMaxDays() {
                const msg = 'Kontrak harian maksimal ' + MAX_DAYS + ' hari. Silakan pilih tanggal berakhir yang lebih awal.';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'warning', title: 'Melebihi ' + MAX_DAYS + ' hari', text: msg });
                } else {
                    alert(msg);
                }
            }

            function checkDuration(clearIfInvalid) {
                const s = $('#start-date').val(), e = $('#end-date').val();
                if (!s) return true;

                const start = new Date(s + 'T00:00:00');
                const max = new Date(start);
                max.setDate(max.getDate() + MAX_DAYS - 1);
                $('#end-date').attr('max', fmtDate(max));       // picker tidak bisa pilih lebih dari 21 hari

                if (!e) return true;
                const days = Math.round((new Date(e + 'T00:00:00') - start) / 86400000) + 1;
                if (days > MAX_DAYS) {
                    warnMaxDays();
                    if (clearIfInvalid) $('#end-date').val('');
                    return false;
                }
                return true;
            }
            $('#start-date, #end-date').on('change', function () { checkDuration(true); });

            $('form').on('submit', function (ev) {
                if (!checkDuration(false)) ev.preventDefault();
            });
            // 1. Auto Fill Employee Name
          function fillEmployeeData(overwrite = true) {
    const $opt = $('#employee-select').find('option:selected');

    if (!$('#employee-select').val()) {
        if (overwrite) {
            $('#employee-name, input[name="nik"], input[name="ktp_number"], #birth-date').val('');
            calculateAge();
        }
        return;
    }

    // nama selalu ikut employee
    $('#employee-name').val($opt.attr('data-name') || '');

    // field lain: hanya isi saat employee dipilih (bukan saat halaman dimuat ulang dengan old input)
    if (overwrite) {
        $('input[name="nik"]').val($opt.attr('data-nik') || '');
        $('input[name="ktp_number"]').val($opt.attr('data-ktp') || '');
        $('#birth-date').val($opt.attr('data-birth') || '');
        calculateAge();
    }
}

$('#employee-select').on('change', function () { fillEmployeeData(true); });

            // PERBAIKAN: Pisahkan event-nya
            $('#employee-select').on('select2:select', function () {
                fillEmployeeData();
            });

            $('#employee-select').on('change', function () {
                fillEmployeeData();
            });

            // 2. Hitung Umur Otomatis
            function calculateAge() {
                let birthDateValue = $('#birth-date').val();
                let contractDateValue = $('#contract-date').val();
                if (!birthDateValue) {
                    $('#age-at-contract').val('');
                    return;
                }

                let birthDate = new Date(birthDateValue + 'T00:00:00');
                let contractDate = contractDateValue ? new Date(contractDateValue + 'T00:00:00') : new Date();
                let age = contractDate.getFullYear() - birthDate.getFullYear();
                let m = contractDate.getMonth() - birthDate.getMonth();

                if (m < 0 || (m === 0 && contractDate.getDate() < birthDate.getDate())) {
                    age--;
                }
                $('#age-at-contract').val((age >= 0 && age <= 100) ? age : '');
            }

            // PERBAIKAN: Pisahkan event-nya
            $('#birth-date').on('change', calculateAge);
            $('#contract-date').on('change', calculateAge);

            // 3. Format Rupiah
            $(document).on('input blur', '.currency-input', function () {
                let $input = $(this);
                let rawValue = $input.val().replace(/\D/g, '');
                $('#' + $input.data('target')).val(rawValue);
                $input.val(rawValue !== '' ? new Intl.NumberFormat('id-ID').format(rawValue) : '');
            });

            // Init
            calcWorkHours();
            checkDuration(false);
            fillEmployeeData();
            calculateAge();
        });
    </script>
@endsection