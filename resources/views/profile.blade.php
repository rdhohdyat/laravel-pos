@extends('layouts.app')

@section('page-title')
    Profil
@endsection

@section('page-subtitle')
    Kelola informasi profil Anda
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center p-5 mb-10">
            <span class="svg-icon svg-icon-2hx svg-icon-success me-4">
                <i class="bi bi-check-circle-fill fs-2x text-success"></i>
            </span>
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-dark">Success</h4>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger d-flex align-items-center p-5 mb-10">
            <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">
                <i class="bi bi-exclamation-triangle-fill fs-2x text-danger"></i>
            </span>
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-dark">Error</h4>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!--begin::Navbar-->
    <div>
        <div class="row align-items-start g-5">
            <div class="card col-xl-3 align-self-start">
                <div class="card-body pt-9 pb-9">
                    <!--begin::Details-->
                    <div class="d-flex flex-column align-items-center text-center mb-3">
                        <!--begin: Pic-->
                        <div class="mb-4">
                            <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('assets/media/avatars/blank.png') }}"
                                    alt="image" style="object-fit: cover;" />
                            </div>
                        </div>
                        <!--end::Pic-->
                        <!--begin::Info-->
                        <div class="flex-grow-1">
                            <!--begin::Title-->
                            <div class="d-flex flex-column align-items-center mb-2">
                                <!--begin::User-->
                                <div class="d-flex flex-column align-items-center">
                                    <!--begin::Name-->
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="text-gray-900 fs-2 fw-bolder me-1">{{ $user->name }}</span>
                                    </div>
                                    <!--end::Name-->
                                    <!--begin::Info-->
                                    <div class="fw-bold fs-6 mb-4 text-gray-500">
                                        <div class="badge badge-light-primary fs-7 px-3 py-2 mb-2">{{ $user->role }}</div>
                                        <div class="d-flex align-items-center justify-content-center text-gray-400 mb-1">
                                            <i class="bi bi-person-fill me-2 fs-6"></i> {{ $user->username }}
                                        </div>
                                        @if($user->email)
                                            <div class="d-flex align-items-center justify-content-center text-gray-400 mb-1">
                                                <i class="bi bi-envelope-fill me-2 fs-6"></i> {{ $user->email }}
                                            </div>
                                        @endif
                                        @if($user->phone)
                                            <div class="d-flex align-items-center justify-content-center text-gray-400">
                                                <i class="bi bi-telephone-fill me-2 fs-6"></i> {{ $user->phone }}
                                            </div>
                                        @endif
                                    </div>
                                    <!--end::Info-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card mb-5 mb-xl-10">
                    <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                        data-bs-target="#kt_account_profile_details" aria-expanded="true"
                        aria-controls="kt_account_profile_details">
                        <!--begin::Card title-->
                        <div class="card-title m-0">
                            <h3 class="fw-bolder m-0">Profile Details</h3>
                        </div>
                        <!--end::Card title-->
                    </div>
                    <!--begin::Card header-->
                    <!--begin::Content-->
                    <div id="kt_account_profile_details" class="collapse show">
                        <!--begin::Form-->
                        <form id="kt_account_profile_details_form" class="form" method="POST"
                            action="{{ route('profile.updateDetails') }}" enctype="multipart/form-data">
                            @csrf
                            <!--begin::Card body-->
                            <div class="card-body border-top p-9">
                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    <label class="col-lg-4 col-form-label fw-bold fs-6">Avatar</label>
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-lg-8">
                                        <!--begin::Image input-->
                                        <div class="image-input image-input-outline {{ !$user->avatar ? 'image-input-empty' : '' }}"
                                            data-kt-image-input="true"
                                            style="background-image: url({{ asset('assets/media/avatars/blank.png') }})">
                                            <!--begin::Preview existing avatar-->
                                            <div class="image-input-wrapper w-125px h-125px"
                                                style="background-image: url({{ $user->avatar ? asset('storage/' . $user->avatar) : asset('assets/media/avatars/blank.png') }}); background-size: cover; background-position: center;">
                                            </div>
                                            <!--end::Preview existing avatar-->
                                            <!--begin::Label-->
                                            <label
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                                title="Change avatar">
                                                <i class="bi bi-pencil-fill fs-7"></i>
                                                <!--begin::Inputs-->
                                                <input type="file" name="avatar" accept=".png, .jpg, .jpeg" />
                                                <input type="hidden" name="avatar_remove" id="avatar_remove_input"
                                                    value="0" />
                                                <!--end::Inputs-->
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Cancel-->
                                            <span
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                                title="Cancel avatar">
                                                <i class="bi bi-x fs-2"></i>
                                            </span>
                                            <!--end::Cancel-->
                                            <!--begin::Remove-->
                                            <span
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow btn-avatar-remove"
                                                data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                                                title="Remove avatar">
                                                <i class="bi bi-x fs-2"></i>
                                            </span>
                                            <!--end::Remove-->
                                        </div>
                                        <!--end::Image input-->
                                        <!--begin::Hint-->
                                        <div class="form-text">Allowed file types: png, jpg, jpeg.</div>
                                        <!--end::Hint-->
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    <label class="col-lg-4 col-form-label required fw-bold fs-6">Full Name</label>
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-lg-8 fv-row">
                                        <input type="text" name="name"
                                            class="form-control form-control-lg form-control-solid" placeholder="Full name"
                                            value="{{ old('name', $user->name) }}" required />
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    <label class="col-lg-4 col-form-label required fw-bold fs-6">Username</label>
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-lg-8 fv-row">
                                        <input type="text" name="username"
                                            class="form-control form-control-lg form-control-solid" placeholder="Username"
                                            value="{{ old('username', $user->username) }}" required />
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    <label class="col-lg-4 col-form-label fw-bold fs-6">
                                        <span>Contact Phone</span>
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-lg-8 fv-row">
                                        <input type="tel" name="phone"
                                            class="form-control form-control-lg form-control-solid"
                                            placeholder="Phone number" value="{{ old('phone', $user->phone) }}" />
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    <label class="col-lg-4 col-form-label required fw-bold fs-6">Email Address</label>
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-lg-8 fv-row">
                                        <input type="email" name="email"
                                            class="form-control form-control-lg form-control-solid" placeholder="Email"
                                            value="{{ old('email', $user->email) }}" required />
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Input group-->
                            </div>
                            <!--end::Card body-->
                            <!--begin::Actions-->
                            <div class="card-footer d-flex justify-content-end py-6 px-9">
                                <button type="reset" class="btn btn-light btn-active-light-primary me-2">Discard</button>
                                <button type="submit" class="btn btn-primary" id="kt_account_profile_details_submit">Save
                                    Changes</button>
                            </div>
                            <!--end::Actions-->
                        </form>
                    </div>
                </div>
                <div class="card mb-5 mb-xl-10">
                    <!--begin::Card header-->
                    <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                        data-bs-target="#kt_account_signin_method">
                        <div class="card-title m-0">
                            <h3 class="fw-bolder m-0">Change Password</h3>
                        </div>
                    </div>
                    <!--end::Card header-->
                    <!--begin::Content-->
                    <div id="kt_account_signin_method" class="collapse show">
                        <!--begin::Card body-->
                        <div class="card-body border-top p-9">
                            <form id="kt_signin_change_password" class="form" method="POST"
                                action="{{ route('profile.updatePassword') }}">
                                @csrf
                                <div class="row mb-1">
                                    <div class="col-lg-4">
                                        <div class="fv-row mb-0">
                                            <label for="currentpassword" class="form-label fs-6 fw-bolder mb-3">Current
                                                Password</label>
                                            <input type="password" class="form-control form-control-lg form-control-solid"
                                                name="currentpassword" id="currentpassword" required />
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="fv-row mb-0">
                                            <label for="newpassword" class="form-label fs-6 fw-bolder mb-3">New
                                                Password</label>
                                            <input type="password" class="form-control form-control-lg form-control-solid"
                                                name="newpassword" id="newpassword" required />
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="fv-row mb-0">
                                            <label for="confirmpassword" class="form-label fs-6 fw-bolder mb-3">Confirm New
                                                Password</label>
                                            <input type="password" class="form-control form-control-lg form-control-solid"
                                                name="newpassword_confirmation" id="confirmpassword" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="form-text mb-5 mt-3">Password must be at least 8 characters.</div>
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-primary me-2 px-6">Update Password</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelector('.btn-avatar-remove').addEventListener('click', function () {
            document.getElementById('avatar_remove_input').value = '1';
        });
    </script>
@endpush