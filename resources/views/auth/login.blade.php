@extends('layouts.auth')

@section('title')
    Masuk - POS System
@endsection

@section('content')
    <form class="form w-100" method="POST" action="{{ route('login.post') }}" id="kt_sign_in_form">
        @csrf

        {{-- Header --}}
        <div class="mb-4 text-center">
            <img class="" src="{{ asset('assets/media/logos/logo-demo9.svg') }}" alt="" style="width: 80px; height: 80px;">
        </div>
        <div class="text-center mb-10">
            <h1 class="text-dark mb-3">Masuk ke POS System</h1>
            <div class="text-gray-400 fw-bold fs-5">
                Belum memiliki akun? Hubungi Administrator.
            </div>
        </div>

        {{-- Global Error --}}
        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-center mb-8">
                <div class="d-flex flex-column">
                    <span class="fw-bold">{{ $errors->first('username') }}</span>
                </div>
            </div>
        @endif

        {{-- Username --}}
        <div class="fv-row mb-10">
            <label class="form-label fs-6 fw-bolder text-dark">Username</label>
            <input
                class="form-control form-control-lg form-control-solid @error('username') is-invalid @enderror"
                type="text"
                name="username"
                value="{{ old('username') }}"
                autocomplete="username"
                placeholder="Masukkan username Anda"
                autofocus
                required
            />
        </div>

        {{-- Password --}}
        <div class="fv-row mb-10">
            <div class="d-flex flex-stack mb-2">
                <label class="form-label fw-bolder text-dark fs-6 mb-0">Kata Sandi</label>
                <a href="#" class="link-primary fs-6 fw-bolder" id="kt_forgot_password_btn">Lupa Kata Sandi?</a>
            </div>
            <input
                class="form-control form-control-lg form-control-solid"
                type="password"
                name="password"
                autocomplete="current-password"
                placeholder="••••••••"
                required
            />
        </div>

        {{-- Ingat Saya --}}
        <div class="fv-row mb-10">
            <label class="form-check form-check-custom form-check-solid">
                <input class="form-check-input" type="checkbox" name="remember" value="1" />
                <span class="form-check-label text-gray-700 fw-bold">Ingat Saya</span>
            </label>
        </div>

        {{-- Submit --}}
        <div class="text-center">
            <button type="submit" id="kt_sign_in_submit" class="btn btn-lg btn-primary w-100">
                <span class="indicator-label">Masuk</span>
                <span class="indicator-progress">Mohon tunggu...
                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                </span>
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Loading indicator saat submit
            $('#kt_sign_in_form').on('submit', function () {
                var btn = $('#kt_sign_in_submit');
                btn.attr('data-kt-indicator', 'on');
                btn.prop('disabled', true);
            });

            // Lupa kata sandi
            $('#kt_forgot_password_btn').on('click', function (e) {
                e.preventDefault();
                Swal.fire({
                    text: 'Silakan hubungi Administrator untuk mereset kata sandi Anda.',
                    icon: 'info',
                    buttonsStyling: false,
                    confirmButtonText: 'Mengerti',
                    customClass: { confirmButton: 'btn btn-primary' }
                });
            });
        });
    </script>
@endpush

