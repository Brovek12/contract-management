@extends('layouts.app-auth')

@section('title', 'Login')

@section('content')

    <div class="text-center mb-8">

        {{-- Logo --}}
        <img src="{{ asset('assets/media/logos/bukaka1.png') }}"
             alt="Bukaka"
             style="height: 60px; margin-bottom: 20px;">

        {{-- Title --}}
        <h1 style="font-size: 24px; font-weight: 700; color: #181c32; margin: 0 0 8px;">
            Masuk
        </h1>

        {{-- Subtitle --}}
        <p style="color: #a1a5b7; font-size: 14px; margin: 0;">
            Silahkan masukkan username dan password anda.
        </p>
    </div>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        {{-- Error Alert --}}
        @if (session('ERROR'))
            <div class="alert alert-danger mb-5" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('ERROR') }}
            </div>
        @endif

        {{-- Username --}}
        <div class="mb-4">
            <input type="text"
                   name="username"
                   id="username"
                   class="form-control form-control-solid"
                   placeholder="Username"
                   value="{{ old('username') }}"
                   autocomplete="username"
                   required
                   style="padding: 14px 18px; font-size: 14px;">

            @error('username')
                <span class="text-danger small d-block mt-1">{{ $message }}</span>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-6 position-relative">
            <input type="password"
                   name="password"
                   id="password"
                   class="form-control form-control-solid"
                   placeholder="Password"
                   autocomplete="current-password"
                   required
                   style="padding: 14px 18px; font-size: 14px; padding-right: 48px;">

            <button type="button"
                    onclick="togglePassword(this)"
                    style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); background: none; border: none; color: #a1a5b7; cursor: pointer;">
                <i class="bi bi-eye fs-5"></i>
            </button>

            @error('password')
                <span class="text-danger small d-block mt-1">{{ $message }}</span>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="btn btn-primary w-100"
                style="padding: 14px; font-size: 15px; font-weight: 600; border-radius: 10px;">
            Login
        </button>

        {{-- Forgot Password --}}
      <div class="text-center mt-5">
    <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal"
       style="color: #009ef7; font-size: 14px; text-decoration: none;">
        Lupa Password?
    </a>
</div>

    </form>
    {{-- Modal Lupa Password --}}
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-body text-center" style="padding: 32px 28px;">

                <div style="width: 64px; height: 64px; border-radius: 50%; background: #e8f4fd;
                            display: flex; align-items: center; justify-content: center; margin: 0 auto 18px;">
                    <i class="bi bi-person-lock" style="font-size: 30px; color: #009ef7;"></i>
                </div>

                <h3 style="font-size: 20px; font-weight: 700; color: #181c32; margin-bottom: 10px;">
                    Lupa Password?
                </h3>

                <p style="color: #5e6278; font-size: 15px; line-height: 1.6; margin-bottom: 20px;">
                    Silakan hubungi <strong>HRD PT Bukaka Balikpapan</strong>
                    untuk mengatur ulang password Anda.
                </p>

                <div class="text-start" style="background: #f5f8fa; border-radius: 10px; padding: 16px 18px;
                                                font-size: 14px; color: #3f4254; margin-bottom: 24px;">
                    <div class="fw-bold mb-2">Langkah-langkah:</div>
                    <div class="mb-1">1. Datang atau hubungi bagian HRD.</div>
                    <div class="mb-1">2. Sebutkan nama dan No KTP Anda.</div>
                    <div class="mb-1">3. HRD akan memberikan password baru.</div>
                    <div>4. Setelah login, Anda bisa mengganti password di menu <strong>Ubah Password</strong>.</div>
                </div>

                <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal"
                        style="padding: 12px; font-size: 15px; font-weight: 600; border-radius: 10px;">
                    Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
    <script>
        function togglePassword(button) {
            const input = button.parentElement.querySelector('input');
            const icon  = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-fill');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-fill');
                icon.classList.add('bi-eye');
            }
        }
    </script>
        <script>
        // Pindahkan modal ke <body> agar tidak tertutup backdrop
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('forgotPasswordModal');
            if (modal) document.body.appendChild(modal);
        });

        function togglePassword(button) {
            const input = button.parentElement.querySelector('input');
            const icon  = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-fill');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-fill');
                icon.classList.add('bi-eye');
            }
        }
    </script>
@endsection