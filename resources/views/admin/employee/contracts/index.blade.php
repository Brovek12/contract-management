@extends('layouts.app')

@section('title', 'Kontrak Saya')

@section('content')

<style>
    /* ===== Kartu ringkasan (bisa diklik untuk filter) ===== */
    .summary-card {
        cursor: pointer;
        transition: box-shadow .15s ease, transform .15s ease;
        border: 1px solid transparent;
    }
    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1.5rem rgba(0, 0, 0, .08);
    }
    .summary-card.active {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 .15rem rgba(var(--bs-primary-rgb), .2);
    }

    /* Search bawaan DataTables disembunyikan (sudah ada kolom search sendiri) */
    #contractTable_filter {
        display: none;
    }

    /* ===== HP: tabel berubah jadi kartu ===== */
    @media (max-width: 767.98px) {
        #contractTable thead {
            display: none;
        }

        #contractTable,
        #contractTable tbody,
        #contractTable tr,
        #contractTable td {
            display: block;
            width: 100%;
        }

        #contractTable tbody tr {
            border: 1px solid var(--bs-gray-300);
            border-radius: .75rem;
            padding: .75rem 1rem;
            margin-bottom: 1rem;
            background: var(--bs-body-bg);
        }

        #contractTable tbody td {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            padding: .45rem 0 !important;
            border: 0 !important;
            text-align: right !important;
        }

        #contractTable tbody td::before {
            content: attr(data-label);
            flex-shrink: 0;
            font-weight: 600;
            font-size: .85rem;
            color: var(--bs-gray-500);
            text-align: left;
        }

        /* kolom No disembunyikan di HP */
        #contractTable tbody td.cell-no {
            display: none;
        }

        /* tombol aksi selebar kartu */
        #contractTable tbody td.cell-action {
            display: block;
            padding-top: .75rem !important;
            margin-top: .35rem;
            border-top: 1px dashed var(--bs-gray-300) !important;
        }
        #contractTable tbody td.cell-action::before {
            display: none;
        }
        #contractTable tbody td.cell-action .btn {
            width: 100%;
        }

        /* nomor kontrak jadi judul kartu */
        #contractTable tbody td.cell-number {
            font-size: 1.05rem;
        }
    }
</style>

<!--begin::Toolbar-->
<div id="kt_app_toolbar" class="py-3 app-toolbar py-lg-6">

    <div id="kt_app_toolbar_container" class="container-xxl d-flex flex-stack">

        <!--begin::Page title-->
        <div class="gap-2 d-flex flex-column justify-content-center">

            <h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">
                Kontrak Saya
            </h1>

            <span class="text-gray-500 fs-7">
                Daftar kontrak kerja yang diberikan kepada Anda
            </span>

        </div>
        <!--end::Page title-->

    </div>

</div>
<!--end::Toolbar-->


<!--begin::Content-->
<div id="kt_app_content" class="app-content flex-column-fluid">

    <div id="kt_app_content_container" class="app-container container-xxl">

        @php
            // Kategori status
            $needReview = $contracts->whereIn('status', ['sent', 'viewed']);

            $signed = $contracts->where('status', 'signed');

            // Mendekati habis: end_date < 1 minggu dari sekarang,
            // belum signed, belum expired, dan end_date belum lewat
            $expiringSoon = $contracts->filter(function ($c) {
                if (in_array($c->status, ['signed', 'expired'])) {
                    return false;
                }
                if (!$c->end_date) {
                    return false;
                }
                return $c->end_date->isFuture()
                    && $c->end_date->lte(now()->addWeek());
            });

            $total = $contracts->count();
        @endphp

        <!--begin::Summary Cards-->
        <div class="row g-3 g-xl-6 mb-5 mb-xl-8">

            <!--begin::Perlu Review-->
            <div class="col-6 col-xl-3">
                <div class="card card-flush h-100 summary-card" data-filter="review">
                    <div class="card-body d-flex align-items-center p-4 p-xl-6">
                        <div class="d-flex flex-center rounded-circle bg-light-warning w-40px h-40px w-md-50px h-md-50px me-3 me-md-4 flex-shrink-0">
                            <i class="ki-duotone ki-time fs-2x text-warning">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </div>
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fw-semibold fs-8 fs-md-7">Perlu Review</span>
                            <span class="text-gray-800 fw-bold fs-2">{{ $needReview->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Perlu Review-->

            <!--begin::Akan Habis-->
            <div class="col-6 col-xl-3">
                <div class="card card-flush h-100 summary-card" data-filter="expiring">
                    <div class="card-body d-flex align-items-center p-4 p-xl-6">
                        <div class="d-flex flex-center rounded-circle bg-light-danger w-40px h-40px w-md-50px h-md-50px me-3 me-md-4 flex-shrink-0">
                            <i class="ki-duotone ki-information-5 fs-2x text-danger">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                        </div>
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fw-semibold fs-8 fs-md-7">Akan Habis (&lt; 1 Minggu)</span>
                            <span class="text-gray-800 fw-bold fs-2">{{ $expiringSoon->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Akan Habis-->

            <!--begin::Selesai-->
            <div class="col-6 col-xl-3">
                <div class="card card-flush h-100 summary-card" data-filter="signed">
                    <div class="card-body d-flex align-items-center p-4 p-xl-6">
                        <div class="d-flex flex-center rounded-circle bg-light-success w-40px h-40px w-md-50px h-md-50px me-3 me-md-4 flex-shrink-0">
                            <i class="ki-duotone ki-check-circle fs-2x text-success">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </div>
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fw-semibold fs-8 fs-md-7">Selesai</span>
                            <span class="text-gray-800 fw-bold fs-2">{{ $signed->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Selesai-->

            <!--begin::Total-->
            <div class="col-6 col-xl-3">
                <div class="card card-flush h-100 summary-card active" data-filter="all">
                    <div class="card-body d-flex align-items-center p-4 p-xl-6">
                        <div class="d-flex flex-center rounded-circle bg-light-primary w-40px h-40px w-md-50px h-md-50px me-3 me-md-4 flex-shrink-0">
                            <i class="ki-duotone ki-document fs-2x text-primary">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </div>
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fw-semibold fs-8 fs-md-7">Total Kontrak</span>
                            <span class="text-gray-800 fw-bold fs-2">{{ $total }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Total-->

        </div>
        <!--end::Summary Cards-->

        <!--begin::Card-->
        <div class="card">

            @if ($contracts->isEmpty())

                {{-- Kondisi kosong (di luar tabel agar DataTables tidak error) --}}
                <div class="card-body py-15">
                    <div class="d-flex flex-column align-items-center text-center">
                        <i class="ki-duotone ki-document fs-5x text-gray-300 mb-5">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <span class="text-gray-500 fw-semibold fs-6">
                            Belum ada contract yang diberikan kepada Anda.
                        </span>
                    </div>
                </div>

            @else

                <!--begin::Card header-->
                <div class="card-header border-0 pt-6">

                    <!--begin::Card title-->
                    <div class="card-title w-100 w-md-auto m-0">

                        <div class="d-flex align-items-center position-relative my-1 w-100">

                            <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>

                            <input type="text" id="contractSearch"
                                   class="form-control form-control-solid w-100 w-md-300px ps-13"
                                   placeholder="Cari nomor, project, atau judul..." />

                        </div>

                    </div>
                    <!--end::Card title-->

                </div>
                <!--end::Card header-->


                <!--begin::Card body-->
                <div class="card-body py-4">

                    <!--begin::Table-->
                    <div class="table-responsive">

                        <table class="table align-middle table-row-dashed fs-6 gy-5" id="contractTable">

                            <thead>

                                <tr class="text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                    <th class="text-center min-w-50px">No</th>
                                    <th class="min-w-180px">Contract Number</th>
                                    <th class="min-w-150px">Project</th>
                                    <th class="min-w-200px">Judul Contract</th>
                                    <th class="min-w-150px">Periode</th>
                                    <th class="text-center min-w-120px">Status</th>
                                    <th class="text-center min-w-100px">Aksi</th>
                                </tr>

                            </thead>


                            <tbody class="text-gray-600 fw-semibold">

                                @foreach ($contracts as $item)

                                    @php
                                        $isExpiring = !in_array($item->status, ['signed', 'expired'])
                                            && $item->end_date
                                            && $item->end_date->isFuture()
                                            && $item->end_date->lte(now()->addWeek());

                                        $daysLeft = null;
                                        if ($isExpiring) {
                                            $daysLeft = (int) ceil(
                                                now()->diffInDays($item->end_date, false)
                                            );
                                            $daysLeft = max($daysLeft, 1);
                                        }

                                        if (in_array($item->status, ['sent', 'viewed'])) {
                                            $group = 'review';
                                        } elseif ($item->status === 'signed') {
                                            $group = 'signed';
                                        } else {
                                            $group = 'other';
                                        }
                                    @endphp

                                    <tr data-group="{{ $group }}" data-expiring="{{ $isExpiring ? 1 : 0 }}">

                                        <!--begin::No-->
                                        <td class="text-center cell-no">
                                            {{ $loop->iteration }}
                                        </td>
                                        <!--end::No-->


                                        <!--begin::Contract Number-->
                                        <td class="cell-number" data-label="No. Kontrak">
                                            <span class="text-gray-800 fw-bold">
                                                {{ $item->contract_number }}
                                            </span>
                                        </td>
                                        <!--end::Contract Number-->


                                        <!--begin::Project-->
                                        <td data-label="Project">
                                            @if ($item->project)
                                                <span class="text-gray-700 fw-semibold">
                                                    {{ $item->project->name }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <!--end::Project-->


                                        <!--begin::Title-->
                                        <td data-label="Judul">
                                            <span class="text-gray-800">
                                                {{ $item->title }}
                                            </span>
                                        </td>
                                        <!--end::Title-->


                                        <!--begin::Periode-->
                                        <td data-label="Periode" data-order="{{ $item->start_date?->format('Y-m-d') }}">
                                            <div class="d-flex flex-column">
                                                <span class="text-gray-800 fw-semibold">
                                                    {{ $item->start_date?->format('d M Y') ?? '-' }}
                                                </span>
                                                <span class="text-muted fs-7">
                                                    s/d {{ $item->end_date?->format('d M Y') ?? '-' }}
                                                </span>
                                                @if ($isExpiring)
                                                    <span class="text-danger fw-bold fs-8 mt-1">
                                                        Sisa {{ $daysLeft }} hari
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <!--end::Periode-->


                                        <!--begin::Status-->
                                        <td class="text-center" data-label="Status">

                                            @if ($item->status === 'sent')
                                                <span class="badge badge-light-primary">Menunggu Review</span>
                                            @elseif ($item->status === 'viewed')
                                                <span class="badge badge-light-warning">Sudah Dilihat</span>
                                            @elseif ($item->status === 'signed')
                                                <span class="badge badge-light-success">Sudah Ditandatangani</span>
                                            @elseif ($item->status === 'expired')
                                                <span class="badge badge-light-danger">Expired</span>
                                            @else
                                                <span class="badge badge-light-secondary">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            @endif

                                        </td>
                                        <!--end::Status-->


                                        <!--begin::Action-->
                                        <td class="text-center cell-action">
                                            @can('read-my-contracts')
                                                <a href="{{ route('contracts.show', $item->id) }}"
                                                   class="btn btn-sm btn-light-primary"
                                                   title="Lihat Contract">
                                                    <i class="ki-outline ki-eye fs-3"></i>
                                                    Lihat Detail
                                                </a>
                                            @endcan
                                        </td>
                                        <!--end::Action-->

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>
                    <!--end::Table-->

                </div>
                <!--end::Card body-->

            @endif

        </div>
        <!--end::Card-->

    </div>

</div>
<!--end::Content-->


@endsection


@push('scripts')

<script>

    $(document).ready(function () {

        // Tidak ada tabel (data kosong) -> tidak perlu inisialisasi
        if (!$('#contractTable').length) return;

        let activeFilter = 'all';

        let table = $('#contractTable').DataTable({

            autoWidth: false,

            pageLength: 10,

            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],

            ordering: true,

            searching: true,

            columnDefs: [
                {
                    orderable: false,
                    targets: [0, 6]
                }
            ],

            language: {
                search: "",
                searchPlaceholder: "Cari Contract...",
                lengthMenu: "_MENU_",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ contract",
                infoEmpty: "Tidak ada contract",
                zeroRecords: "Contract tidak ditemukan",
                emptyTable: "Belum ada contract"
            }

        });


        /*
        |--------------------------------------------------------------------------
        | Custom Search
        |--------------------------------------------------------------------------
        */

        $('#contractSearch').on('keyup', function () {

            table.search(this.value).draw();

        });


        /*
        |--------------------------------------------------------------------------
        | Filter lewat kartu ringkasan
        |--------------------------------------------------------------------------
        */

        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {

            if (settings.nTable.id !== 'contractTable') return true;
            if (activeFilter === 'all') return true;

            var row = table.row(dataIndex).node();
            var group = $(row).attr('data-group');
            var expiring = $(row).attr('data-expiring') === '1';

            if (activeFilter === 'review') return group === 'review';
            if (activeFilter === 'signed') return group === 'signed';
            if (activeFilter === 'expiring') return expiring;

            return true;

        });

        $('.summary-card').on('click', function () {

            var selected = $(this).data('filter');

            // klik kartu yang sama lagi = kembali ke semua
            activeFilter = (activeFilter === selected) ? 'all' : selected;

            $('.summary-card').removeClass('active');
            $('.summary-card[data-filter="' + activeFilter + '"]').addClass('active');

            table.draw();

        });

    });

</script>

@endpush