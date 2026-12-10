<div class="modal fade" id="noteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Catatan <span id="noteContractTitle" class="text-muted fs-7"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @can('edit-contracts')
                    <div class="mb-5">
                        <textarea id="noteInput" rows="3" class="form-control mb-3" maxlength="2000"
                            placeholder="Tulis catatan..."></textarea>
                        <button type="button" id="noteSave" class="btn btn-primary btn-sm">Simpan Catatan</button>
                    </div>
                @endcan
                <div id="noteList"></div>
            </div>
        </div>
    </div>
</div>