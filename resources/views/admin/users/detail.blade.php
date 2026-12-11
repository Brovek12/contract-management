@extends('layouts.app')
@section('title', 'Pengguna Aplikasi')
@section('style')

@endsection

@section('pageTitle', 'Pengguna')
@section('mainSection', 'Konfigurasi')
@section('currentSection', 'Detail Pengguna')

@section('content')
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Navbar-->
                <div class="mb-5 card mb-xxl-8">
                    <div class="pb-0 card-body pt-9">
                        <!--begin::Details-->
                        <div class="flex-wrap d-flex flex-sm-nowrap">
                            <!--begin: Pic-->
                            <div class="mb-4 me-7">
                                <div class="symbol symbol-40px symbol-lg-100px symbol-fixed position-relative">
                                    @if ($user->foto)
                                        <img src="{{ asset($user->foto) }}" alt="image" style="object-fit: cover" />
                                    @else
                                        <img src="{{ asset('assets/media/avatars/blank.png') }}" alt="No Foto" style="object-fit: cover" />
                                    @endif
                                    <div
                                        class="bottom-0 mb-6 border border-4 position-absolute translate-middle start-100 bg-success rounded-circle border-body h-20px w-20px">
                                    </div>
                                </div>
                            </div>
                            <!--end::Pic-->
                            <!--begin::Info-->
                            <div class="flex-grow-1">
                                <!--begin::Title-->
                                <div class="flex-wrap mb-2 d-flex justify-content-between align-items-start">
                                    <!--begin::User-->
                                    <div class="d-flex flex-column">
                                        <!--begin::Name-->
                                        <div class="mb-2 d-flex align-items-center">
                                            <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bold me-1">
                                                {{ $user->name }}
                                            </a>
                                            <a href="#">
                                                <i class="ki-duotone ki-verify fs-1 text-primary">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </a>
                                        </div>
                                        <!--end::Name-->
                                        <!--begin::Info-->
                                        <div class="flex-wrap mb-4 d-flex fw-semibold fs-6 pe-2">
                                            <a href="#"
                                                class="mb-2 text-gray-500 d-flex align-items-center text-hover-primary me-5">
                                                <i class="ki-duotone ki-profile-circle fs-4 me-1">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>{{ $user->getRoleNames()->first() ?? 'N/A' }}</a>
                                            <a href="#"
                                                class="mb-2 text-gray-500 d-flex align-items-center text-hover-primary me-5">
                                                <i class="ki-duotone ki-telephone-geolocation fs-4 me-1">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>{{ $user->phone }}</a>
                                            <a href="#"
                                                class="mb-2 text-gray-500 d-flex align-items-center text-hover-primary">
                                                <i class="ki-duotone ki-sms fs-4 me-1">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>{{ $user->email }}</a>
                                        </div>
                                        <!--end::Info-->
                                    </div>
                                    <!--end::User-->
                                    <!--begin::Actions-->
                                   
                                    <!--end::Actions-->
                                </div>
                                <!--end::Title-->
                            </div>
                            <!--end::Info-->
                        </div>
                        <!--end::Details-->
                        <!--begin::Navs-->
                        <ul class="border-transparent nav nav-stretch nav-line-tabs nav-line-tabs-2x fs-5 fw-bold">
                            <!--begin::Nav item-->
                            <li class="mt-2 nav-item">
                                <a class="py-5 nav-link text-active-primary ms-0 me-10 active"
                                    href="#">Overview</a>
                            </li>
                            <!--end::Nav item-->
                        </ul>
                        <!--begin::Navs-->
                    </div>
                </div>
                <!--end::Navbar-->
                <!--begin::Row-->
               
                        <!--end::Charts Widget 1-->
                        <!--begin::List Widget 5-->
                        <div class="mb-5 card mb-xxl-8">
                            <!--begin::Header-->
                            <div class="mt-4 border-0 card-header align-items-center">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="mb-2 text-gray-900 fw-bold">Activities</span>
                                    {{-- <span class="text-muted fw-semibold fs-7">890,344 Sales</span> --}}
                                </h3>
                                <div class="card-toolbar">
                                    <!--begin::Menu-->
                                    {{-- <button type="button"
                                        class="btn btn-sm btn-icon btn-color-primary btn-active-light-primary"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-category fs-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                        </i>
                                    </button> --}}
                                    <!--begin::Menu 1-->
                                    <div class="menu menu-sub menu-sub-dropdown w-250px w-md-300px" data-kt-menu="true"
                                        id="kt_menu_671751e0db406">
                                        <!--begin::Header-->
                                        <div class="py-5 px-7">
                                            <div class="text-gray-900 fs-5 fw-bold">Filter Options</div>
                                        </div>
                                        <!--end::Header-->
                                        <!--begin::Menu separator-->
                                        <div class="border-gray-200 separator"></div>
                                        <!--end::Menu separator-->
                                        <!--begin::Form-->
                                        <div class="py-5 px-7">
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <!--begin::Label-->
                                                <label class="form-label fw-semibold">Status:</label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <div>
                                                    <select class="form-select form-select-solid" multiple="multiple"
                                                        data-kt-select2="true" data-close-on-select="false"
                                                        data-placeholder="Select option"
                                                        data-dropdown-parent="#kt_menu_671751e0db406"
                                                        data-allow-clear="true">
                                                        <option></option>
                                                        <option value="1">Approved</option>
                                                        <option value="2">Pending</option>
                                                        <option value="2">In Process</option>
                                                        <option value="2">Rejected</option>
                                                    </select>
                                                </div>
                                                <!--end::Input-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <!--begin::Label-->
                                                <label class="form-label fw-semibold">Member Type:</label>
                                                <!--end::Label-->
                                                <!--begin::Options-->
                                                <div class="d-flex">
                                                    <!--begin::Options-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid me-5">
                                                        <input class="form-check-input" type="checkbox" value="1" />
                                                        <span class="form-check-label">Author</span>
                                                    </label>
                                                    <!--end::Options-->
                                                    <!--begin::Options-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid">
                                                        <input class="form-check-input" type="checkbox" value="2"
                                                            checked="checked" />
                                                        <span class="form-check-label">Customer</span>
                                                    </label>
                                                    <!--end::Options-->
                                                </div>
                                                <!--end::Options-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <!--begin::Label-->
                                                <label class="form-label fw-semibold">Notifications:</label>
                                                <!--end::Label-->
                                                <!--begin::Switch-->
                                                <div
                                                    class="form-check form-switch form-switch-sm form-check-custom form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        name="notifications" checked="checked" />
                                                    <label class="form-check-label">Enabled</label>
                                                </div>
                                                <!--end::Switch-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Actions-->
                                            <div class="d-flex justify-content-end">
                                                <button type="reset"
                                                    class="btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true">Reset</button>
                                                <button type="submit" class="btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true">Apply</button>
                                            </div>
                                            <!--end::Actions-->
                                        </div>
                                        <!--end::Form-->
                                    </div>
                                    <!--end::Menu 1-->
                                    <!--end::Menu-->
                                </div>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                           <div class="pt-5 card-body">
    <!--begin::Timeline-->
    @php
    $statusMap = [
        'draft'       => ['secondary', 'Draft'],
        'sent'        => ['warning',   'Sent'],
        'viewed'      => ['info',      'Viewed'],
        'signed'      => ['primary',   'Need HRD Head Approval'],
        'signed-hrd'  => ['info',      'Need GM Approval'],
        'stop'        => ['danger',    'Stopped'],
        'expired'     => ['dark',      'Expired'],
    ];
@endphp

<div class="timeline-label mh-400px scroll-y">
    @forelse ($contracts as $c)
        @php
            $isFinished = in_array($c->status, ['signed-head', 'complete']);
            $isExpired  = $c->status === 'expired'
                || ($isFinished && $c->end_date && $c->end_date->lt(today()));

            if ($isExpired) {
                [$color, $label] = ['dark', 'Expired'];
            } elseif ($isFinished) {
                [$color, $label] = ['success', 'Active'];
            } else {
                [$color, $label] = $statusMap[$c->status] ?? ['secondary', ucfirst($c->status)];
            }

            // sisa hari untuk kontrak aktif
            $daysLeft = ($label === 'Active' && $c->end_date)
                ? today()->diffInDays($c->end_date, false)
                : null;

            // durasi kontrak
          $duration = null;
if ($c->start_date && $c->end_date) {
    $d = $c->start_date->copy()->startOfDay()
        ->diff($c->end_date->copy()->startOfDay()->addDay());

    $parts = [];
    if ($d->y > 0) $parts[] = $d->y . ' tahun';
    if ($d->m > 0) $parts[] = $d->m . ' bulan';
    if ($d->d > 0) $parts[] = $d->d . ' hari';

    $duration = $parts ? implode(' ', $parts) : '1 hari';
}
        @endphp

        <!--begin::Item-->
        <div class="timeline-item">
            <!--begin::Label-->
            <div class="text-gray-800 timeline-label fw-bold fs-6">
                {{ $c->start_date?->format('M Y') }}
            </div>
            <!--end::Label-->

            <!--begin::Badge-->
            <div class="timeline-badge">
                <i class="fa fa-genderless text-{{ $color }} fs-1"></i>
            </div>
            <!--end::Badge-->

            <!--begin::Content-->
            <div class="timeline-content ps-3">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="text-gray-900 fw-bold fs-6">{{ $c->contract_number }}</span>
                    <span class="badge badge-light-{{ $color }}">{{ $label }}</span>
                </div>

                <div class="text-muted fw-semibold fs-7">
                    <i class="ki-outline ki-calendar fs-6 me-1"></i>
                    {{ $c->start_date?->format('d M Y') ?? '-' }}
                    <span class="mx-1">s/d</span>
                    {{ $c->end_date?->format('d M Y') ?? '-' }}
                </div>

                <div class="d-flex flex-wrap gap-3 mt-1 fs-8 text-gray-500 fw-semibold">
                    @if ($c->type)
                        <span><i class="ki-outline ki-tag fs-7 me-1"></i>{{ $c->type }}</span>
                    @endif
                    @if ($duration)
                      <span><i class="ki-outline ki-time fs-7 me-1"></i>{{ $duration }}</span>
                    @endif
                    @if ($daysLeft !== null)
                        <span class="{{ $daysLeft <= 30 ? 'text-warning' : '' }}">
                            <i class="ki-outline ki-timer fs-7 me-1"></i>
                            @if ($daysLeft === 0)
                                Berakhir hari ini
                            @else
                                Sisa {{ $daysLeft }} hari
                            @endif
                        </span>
                    @endif
                </div>
            </div>
            <!--end::Content-->
        </div>
        <!--end::Item-->
    @empty
        <div class="text-muted fw-semibold">Belum ada riwayat kontrak.</div>
    @endforelse
</div>
    <!--end::Timeline-->
</div>
                            <!--end: Card Body-->
                        </div>
                        <!--end: List Widget 5-->
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>

    {{-- modal import --}}
    {{-- <div class="modal fade" tabindex="-1" id="kt_modal_import">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Import Data Pengguna</h5>
                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="ki-duotone ki-cross fs-2x"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                    <!--end::Close-->
                </div>

                <div class="modal-body">
                    <form id="importForm" action="{{ route('user.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- File -->
                        <div class="mb-3">
                            <label for="file" class="form-label">
                                Upload File Excel
                                <span class="text-danger">*</span>
                            </label>
                            <input type="file" name="file" id="file" class="form-control" required>
                            <div class="mt-1 text-danger d-none" id="fileError"></div>
                        </div>

                        <div class="px-0 modal-footer">
                            <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> --}}

@endsection

@section('script')
    <script></script>
@endsection
