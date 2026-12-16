{{-- ================================= --}}
{{-- MODAL NON-MANAJERIAL (9 pilihan)  --}}
{{-- ================================= --}}
<div class="modal fade" id="modalNonManajerial" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ki-duotone ki-people fs-2 me-2"></i>
                    Pilih Tipe Contract - Non-Manajerial
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                {{-- ===== PKWT (01. Draft NM-OFFWS 2026) ===== --}}
                <div class="text-muted fw-bold fs-7 text-uppercase mb-2">PKWT (Waktu Tertentu)</div>
                <div class="list-group mb-6">

                    @foreach ([
                        'security'               => 'Security',
                        'ob'                     => 'OB',
                        'gp-um-ut-laut'          => 'gp-um-ut-laut',
                        'gp-um-ut'               => 'gp-um-ut',
                        'gp-mahal-um-ut-fungsi'  => 'gp-mahal-um-ut-fungsi',
                        'gp-mahal-um-ut'         => 'gp-mahal-um-ut',
                    ] as $type => $label)
                        <a href="{{ route('contracts.create', ['type' => $type, 'category' => 'non-managerial']) }}"
                           class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="ki-duotone ki-document fs-2 me-3 text-success"></i>
                            <div>
                                <div class="fw-bold">PKWT OFFWS Non Managerial - Bukaka Balikpapan</div>
                                <small class="text-muted">({{ $label }})</small>
                            </div>
                        </a>
                    @endforeach

                </div>

                {{-- ===== PKWTT (03. PKWTT Draft NM-OFFWS 2026) ===== --}}
                <div class="text-muted fw-bold fs-7 text-uppercase mb-2">PKWTT (Waktu Tidak Tertentu)</div>
                <div class="list-group">

                    @foreach ([
                        'security-pkwtt'        => 'Security',
                        'gp-um-ut-laut-pkwtt'   => 'gp-um-ut-laut',
                        'gp-mahal-um-ut-pkwtt'  => 'gp-mahal-um-ut',
                    ] as $type => $label)
                        <a href="{{ route('contracts.create', ['type' => $type, 'category' => 'non-managerial']) }}"
                           class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="ki-duotone ki-document fs-2 me-3 text-primary"></i>
                            <div>
                                <div class="fw-bold">PKWTT OFFWS Non Managerial - Bukaka Balikpapan</div>
                                <small class="text-muted">({{ $label }})</small>
                            </div>
                        </a>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</div>