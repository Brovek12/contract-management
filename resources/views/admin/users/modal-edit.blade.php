<div class="modal fade" tabindex="-1" id="kt_modal_edit{{ $item->id }}">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Pengguna</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ki-duotone ki-cross fs-2x"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>

            <div class="modal-body">
                <form action="{{ route('user.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- NIK (Employee Number) -->
                    <div class="mb-3">
                        <label for="edit_employee_number_{{ $item->id }}" class="form-label">
                            NIK (Nomor Induk Karyawan) <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_employee_number_{{ $item->id }}"
                            name="employee_number" value="{{ $item->employee_number }}" required>
                        <div class="form-text">Minimal 7 digit agar username terisi otomatis.</div>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="mb-3">
                        <label for="edit_tanggal_lahir_{{ $item->id }}" class="form-label">
                            Tanggal Lahir <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="edit_tanggal_lahir_{{ $item->id }}"
                            name="tanggal_lahir"
                            value="{{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('Y-m-d') : '' }}"
                            max="{{ now()->subDay()->format('Y-m-d') }}" required>
                    </div>

                    <!-- Username -->
                    <div class="mb-3">
                        <label for="edit_username_{{ $item->id }}" class="form-label">
                            Username <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_username_{{ $item->id }}"
                            name="username" value="{{ $item->username }}" required>
                    </div>

                    <!-- Password (Optional) -->
                    <div class="mb-3 position-relative">
                        <label for="edit_password_{{ $item->id }}" class="form-label">Password (Opsional)</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="edit_password_{{ $item->id }}"
                                name="password">
                            <button type="button" class="btn btn-outline-secondary"
                                id="toggleEditPassword_{{ $item->id }}" style="border: 1px solid #ced4da;">
                                <i class="ki-duotone ki-eye fs-3">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                </i>
                            </button>
                        </div>
                        <div class="form-text">Kosongkan jika tidak ingin mengubah password. Terisi otomatis (DDMMYY) jika tanggal lahir diubah.</div>
                    </div>

                    <!-- No KTP -->
                    <div class="mb-3">
                        <label for="edit_no_ktp_{{ $item->id }}" class="form-label">
                            No. KTP <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_no_ktp_{{ $item->id }}" name="no_ktp"
                            value="{{ $item->no_ktp }}" maxlength="16" minlength="16" pattern="[0-9]{16}"
                            inputmode="numeric" title="No. KTP harus 16 digit angka" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="edit_email_{{ $item->id }}" class="form-label">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control" id="edit_email_{{ $item->id }}" name="email"
                            value="{{ $item->email }}" required>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label for="edit_phone_{{ $item->id }}" class="form-label">
                            Phone <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_phone_{{ $item->id }}" name="phone"
                            value="{{ $item->phone }}" required>
                    </div>

                    <!-- Name -->
                    <div class="mb-3">
                        <label for="edit_name_{{ $item->id }}" class="form-label">
                            Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_name_{{ $item->id }}" name="name"
                            value="{{ $item->name }}" required>
                    </div>

                    <!-- Photo -->
                    <div class="mb-3">
                        <label for="edit_photo_{{ $item->id }}" class="form-label">Foto</label>
                        <div class="d-flex align-items-center">
                            @if ($item->foto)
                                <img src="{{ asset($item->foto) }}" alt="Current Photo" class="rounded-circle"
                                    style="width: 50px; height: 45px; object-fit: cover; border: 2px solid #DBDFE9">
                            @else
                                <img src="{{ asset('assets/media/avatars/blank.png') }}" alt="No Photo"
                                    class="rounded-circle"
                                    style="width: 50px; height: 45px; object-fit: cover; border: 2px solid #DBDFE9">
                            @endif
                            <input type="file" class="form-control ms-3" id="edit_photo_{{ $item->id }}"
                                name="foto" accept="image/*">
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label for="edit_role_{{ $item->id }}" class="form-label">
                            Role <span class="text-danger">*</span>
                        </label>
                        <select class="form-control" data-control="select2" id="edit_role_{{ $item->id }}"
                            name="role" required>
                            <option disabled value="">Pilih Role</option>
                            @foreach ($role as $userRole)
                                @if (auth()->user()->hasRole('Admin') || $userRole->name === 'Employee')
                                    <option value="{{ $userRole->name }}"
                                        {{ $item->hasRole($userRole->name) ? 'selected' : '' }}>
                                        {{ ucfirst($userRole->name) }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="px-0 modal-footer">
                        <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const id = '{{ $item->id }}';
        const nikInput = document.getElementById('edit_employee_number_' + id);
        const tglInput = document.getElementById('edit_tanggal_lahir_' + id);
        const usernameInput = document.getElementById('edit_username_' + id);
        const passwordInput = document.getElementById('edit_password_' + id);

        // ===================== AUTO FILL =====================
        // Hanya berjalan saat NIK / tanggal lahir DIUBAH,
        // jadi data lama tidak tertimpa saat modal dibuka.
        let usernameManual = false;
        let passwordManual = false;
        usernameInput.addEventListener('input', () => usernameManual = true);
        passwordInput.addEventListener('input', () => passwordManual = true);

        // Username: 5 digit terakhir NIK, digit pertamanya diganti 7
        nikInput.addEventListener('input', function () {
            if (usernameManual) return;
            const nik = nikInput.value.trim();
            if (nik.length < 7) return; // kurang dari 7 digit: username lama dibiarkan
            usernameInput.value = '7' + nik.slice(-5).slice(1);
        });

        // Password: DDMMYY dari tanggal lahir
        function generatePassword() {
            if (passwordManual) return;
            const val = tglInput.value;
            if (!val) {
                passwordInput.value = '';
                return;
            }
            const [yyyy, mm, dd] = val.split('-');
            passwordInput.value = dd + mm + yyyy.slice(-2);
        }
        tglInput.addEventListener('change', generatePassword);

        // Reset status saat modal ditutup
        document.getElementById('kt_modal_edit' + id).addEventListener('hidden.bs.modal', function () {
            usernameManual = false;
            passwordManual = false;
        });

        // ===================== TOGGLE PASSWORD =====================
        document.getElementById('toggleEditPassword_' + id).addEventListener('click', function () {
            const icon = this.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('ki-eye');
                icon.classList.add('ki-eye-slash');
                if (icon.querySelector('.path4') === null) {
                    icon.innerHTML += '<span class="path4"></span>';
                }
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('ki-eye-slash');
                icon.classList.add('ki-eye');
                const path4 = icon.querySelector('.path4');
                if (path4) path4.remove();
            }
        });
    })();
</script>