@extends('layouts.app')
@section('title', 'Ubah Password')

@section('pageTitle', 'Ubah Password')
@section('mainSection', 'Akun Saya')
@section('currentSection', 'Ubah Password')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8">
                        <div class="mb-5 card mb-xl-8">

                            <div class="p-0 pt-5 border-0 card-header">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="mb-1 card-label fw-bold fs-3 ps-6">
                                        Ubah Password Saya
                                    </span>
                                    <span class="mt-1 text-muted fw-semibold fs-7 ps-6">
                                        {{ auth()->user()->name }} &middot; {{ auth()->user()->username }}
                                    </span>
                                </h3>
                            </div>

                            <div class="px-6 pt-6 pb-8 card-body">

                                <!-- Info -->
                                <div class="p-5 mb-8 notice d-flex bg-light-primary rounded border-primary border border-dashed">
                                    <i class="ki-duotone ki-information-5 fs-2tx text-primary me-4">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                    <div class="fs-6 text-gray-700">
                                        Buat password baru yang mudah Anda ingat.<br>
                                        Jika lupa password, silakan <strong>hubungi HRD</strong>.
                                    </div>
                                </div>

                                <form id="passwordForm" action="{{ route('password.own.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <!-- Password Baru -->
                                    <div class="mb-5">
                                        <label for="password" class="form-label fw-semibold fs-6">
                                            Password Baru
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="password"
                                                class="form-control form-control-solid @error('password') is-invalid @enderror"
                                                id="password" name="password" autocomplete="new-password"
                                                placeholder="Minimal 6 karakter">
                                            <button type="button" class="btn btn-light toggle-pass" data-target="password"
                                                title="Lihat password">
                                                <i class="ki-duotone ki-eye fs-3">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                            </button>
                                        </div>
                                        <div class="mt-1 text-danger {{ $errors->has('password') ? '' : 'd-none' }}" id="passwordError">
                                            {{ $errors->first('password') }}
                                        </div>
                                    </div>

                                    <!-- Ulangi Password -->
                                    <div class="mb-8">
                                        <label for="password_confirmation" class="form-label fw-semibold fs-6">
                                            Ulangi Password Baru
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="password" class="form-control form-control-solid"
                                                id="password_confirmation" name="password_confirmation"
                                                autocomplete="new-password" placeholder="Ketik ulang password baru">
                                            <button type="button" class="btn btn-light toggle-pass"
                                                data-target="password_confirmation" title="Lihat password">
                                                <i class="ki-duotone ki-eye fs-3">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                            </button>
                                        </div>
                                        <div class="mt-1 text-danger d-none" id="password_confirmationError"></div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-primary" onclick="validatePasswordForm()">
                                            <i class="ki-duotone ki-check fs-3"></i>
                                            Simpan Password
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Toggle lihat / sembunyikan password
        document.querySelectorAll('.toggle-pass').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('ki-eye');
                    icon.classList.add('ki-eye-slash');
                    if (icon.querySelector('.path4') === null) {
                        icon.innerHTML += '<span class="path4"></span>';
                    }
                } else {
                    input.type = 'password';
                    icon.classList.remove('ki-eye-slash');
                    icon.classList.add('ki-eye');
                    const path4 = icon.querySelector('.path4');
                    if (path4) path4.remove();
                }
            });
        });

        // Validasi sebelum kirim
        function validatePasswordForm() {
            const password = document.getElementById('password');
            const confirm = document.getElementById('password_confirmation');
            const passwordError = document.getElementById('passwordError');
            const confirmError = document.getElementById('password_confirmationError');
            let isValid = true;

            if (password.value.trim() === '') {
                passwordError.textContent = 'Password baru tidak boleh kosong.';
                passwordError.classList.remove('d-none');
                isValid = false;
            } else if (password.value.length < 6) {
                passwordError.textContent = 'Password minimal 6 karakter.';
                passwordError.classList.remove('d-none');
                isValid = false;
            } else {
                passwordError.classList.add('d-none');
            }

            if (confirm.value !== password.value) {
                confirmError.textContent = 'Ulangi password tidak sama.';
                confirmError.classList.remove('d-none');
                isValid = false;
            } else {
                confirmError.classList.add('d-none');
            }

            if (!isValid) return;

            Swal.fire({
                title: 'Simpan password baru?',
                text: 'Gunakan password ini saat login berikutnya.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: 'var(--bs-primary)',
                cancelButtonColor: 'var(--bs-danger)',
                confirmButtonText: 'Ya, simpan',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('passwordForm').submit();
                }
            });
        }

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                confirmButtonColor: 'var(--bs-primary)'
            });
        @endif
    </script>
@endsection