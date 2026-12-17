@extends('layouts.app')

@section('page-title')
    Pengguna
@endsection

@section('page-subtitle')
    Manajemen data pengguna sistem POS
@endsection

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center p-5 mb-10">
            <span class="svg-icon svg-icon-2hx svg-icon-success me-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="black" />
                    <path
                        d="M10.4 15.0001L15.9 9.60001C16.3 9.20001 16.9 9.20001 17.3 9.60001C17.7 10.0001 17.7 10.6 17.3 11.0001L11.1 17.2C10.7 17.6 10.1 17.6 9.7 17.2L6.7 14.2C6.3 13.8 6.3 13.2 6.7 12.8C7.1 12.4 7.7 12.4 8.1 12.8L10.4 15.0001Z"
                        fill="black" />
                </svg>
            </span>
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-dark">Sukses!</h4>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center p-5 mb-10">
            <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="black" />
                    <path
                        d="M12 8V13C12 13.6 11.6 14 11 14C10.4 14 10 13.6 10 13V8C10 7.4 10.4 7 11 7C11.6 7 12 7.4 12 8ZM12 16.5C12 15.7 11.3 15 10.5 15C9.7 15 9 15.7 9 16.5C9 17.3 9.7 18 10.5 18C11.3 18 12 17.3 12 16.5Z"
                        fill="black" />
                </svg>
            </span>
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-dark">Gagal!</h4>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger p-5 mb-10">
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-dark">Ada kesalahan input:</h4>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="card">
        {{-- Card Header --}}
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex align-items-center position-relative my-1">
                    <span class="svg-icon svg-icon-1 position-absolute ms-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1"
                                transform="rotate(45 17.0365 15.1223)" fill="black" />
                            <path
                                d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                fill="black" />
                        </svg>
                    </span>
                    <input type="text" data-kt-user-table-filter="search"
                        class="form-control form-control-solid w-250px ps-15" placeholder="Cari Pengguna" />
                </div>
            </div>

            <div class="card-toolbar">
                <div class="d-flex justify-content-end align-items-center gap-3">
                    {{-- Filter Button --}}
                    <button type="button" class="btn btn-light-primary" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z"
                                    fill="black" />
                            </svg>
                        </span>
                        Filter
                    </button>
                    {{-- Filter Menu --}}
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
                        <div class="px-7 py-5">
                            <h5 class="text-dark fw-bolder">Opsi Filter</h5>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <div class="mb-10">
                                <label class="form-label fs-7 fw-bold text-gray-700">Role:</label>
                                <select class="form-select form-select-solid fw-bolder form-select-sm"
                                    data-kt-user-table-filter="role" data-allow-clear="true" data-hide-search="true"
                                    data-control="select2" data-placeholder="Pilih Role">
                                    <option value="">Semua</option>
                                    <option value="admin">Admin</option>
                                    <option value="cashier">Kasir</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="reset" class="btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-user-table-filter="reset">Reset</button>
                                <button type="button" class="btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-user-table-filter="filter">Terapkan</button>
                            </div>
                        </div>
                    </div>

                    {{-- Add User Button --}}
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#kt_modal_add_user">
                        Tambah Pengguna
                    </button>
                </div>
            </div>
        </div>
        {{-- End Card Header --}}

        {{-- Card Body --}}
        <div class="card-body pt-0">
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_users_table">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                        <th class="w-10px pe-2">
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#kt_users_table .form-check-input" value="1" />
                            </div>
                        </th>
                        <th class="min-w-125px">Nama Pengguna</th>
                        <th class="min-w-125px">Username</th>
                        <th class="min-w-125px">Role</th>
                        <th class="min-w-125px">Tanggal Dibuat</th>
                        <th class="text-end min-w-100px">Aksi</th>
                    </tr>
                </thead>
                <tbody class="fw-bold text-gray-600">
                    @forelse($users as $user)
                        <tr>
                            <td>
                            <div class="form-check form-check-sm form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" value="{{ $user->id }}" />
                            </div>
                            </td>
                            <td class="d-flex align-items-center">
                                <div class="symbol  overflow-hidden me-3" style="width: 50px; height: 50px;">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
                                            style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        <div class="symbol-label w-100 h-100 fs-6
                                        {{ $user->role === 'admin' ? 'bg-light-danger text-danger' : 'bg-light-primary text-primary' }}">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>

                                <div class="d-flex flex-column">
                                    <span class="text-gray-800 fw-bold mb-1">{{ $user->name }}</span>
                                </div>
                            </td>

                            {{-- Username --}}
                            <td>
                                <span class="text-gray-600">{{ $user->username }}</span>
                            </td>

                            {{-- Role --}}
                            <td>
                                @if($user->role === 'admin')
                                    <div class="badge badge-light-danger">Admin</div>
                                @else
                                    <div class="badge badge-light-primary">Kasir</div>
                                @endif
                            </td>

                            {{-- Created At --}}
                            <td>{{ $user->created_at->format('d M Y, H:i') }}</td>

                            {{-- Actions --}}
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-light btn-active-light-primary" data-kt-menu-trigger="click"
                                    data-kt-menu-placement="bottom-end">
                                    Aksi
                                    <span class="svg-icon svg-icon-5 m-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none">
                                            <path
                                                d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                </a>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4"
                                    data-kt-menu="true">
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3 btn-edit-user" data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}" data-username="{{ $user->username }}"
                                            data-role="{{ $user->role }}">
                                            Ubah
                                        </a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3 text-danger btn-delete-user" data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}">
                                            Hapus
                                        </a>
                                        <form id="delete-user-form-{{ $user->id }}"
                                            action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-10">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- End Card Body --}}
    </div>

    {{-- ===== Modal Add User ===== --}}
    <div class="modal fade" id="kt_modal_add_user" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-550px">
            <div class="modal-content">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h2 class="fw-bolder">Tambah Pengguna</h2>
                        <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="black" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)"
                                        fill="black" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="modal-body py-10 px-lg-17">
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-solid" placeholder="Nama Lengkap"
                                name="name" value="{{ old('name') }}" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Username</label>
                            <input type="text" class="form-control form-control-solid" placeholder="username"
                                name="username" value="{{ old('username') }}" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Password</label>
                            <input type="password" class="form-control form-control-solid" placeholder="Minimal 6 karakter"
                                name="password" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Role</label>
                            <select class="form-select form-select-solid" name="role" required>
                                <option value="" disabled selected>Pilih Role</option>
                                <option value="admin">Admin</option>
                                <option value="cashier">Kasir</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer flex-center">
                        <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="indicator-label">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- ===== End Modal Add User ===== --}}

    {{-- ===== Modal Edit User ===== --}}
    <div class="modal fade" id="kt_modal_edit_user" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-550px">
            <div class="modal-content">
                <form method="POST" action="" id="kt_modal_edit_user_form">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h2 class="fw-bolder">Ubah Pengguna</h2>
                        <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="black" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)"
                                        fill="black" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="modal-body py-10 px-lg-17">
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-solid" placeholder="Nama Lengkap"
                                name="name" id="edit_user_name" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Username</label>
                            <input type="text" class="form-control form-control-solid" placeholder="username"
                                name="username" id="edit_user_username" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="fs-6 fw-bold mb-2">Password Baru <span class="text-muted fs-7">(Kosongkan jika
                                    tidak diubah)</span></label>
                            <input type="password" class="form-control form-control-solid"
                                placeholder="Password baru (opsional)" name="password" />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Role</label>
                            <select class="form-select form-select-solid" name="role" id="edit_user_role" required>
                                <option value="admin">Admin</option>
                                <option value="cashier">Kasir</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer flex-center">
                        <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="indicator-label">Perbarui</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- ===== End Modal Edit User ===== --}}

@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script>
        $(document).ready(function () {

            // Init DataTable
            var table = $('#kt_users_table').DataTable({
                "info": false,
                'order': [],
                'pageLength': 10,
                'columnDefs': [
                    { orderable: false, targets: 4 },
                ]
            });

            // Search
            $('[data-kt-user-table-filter="search"]').on('keyup', function () {
                table.search($(this).val()).draw();
            });

            // Filter by Role
            $('[data-kt-user-table-filter="filter"]').on('click', function () {
                var roleVal = $('[data-kt-user-table-filter="role"]').val();

                $.fn.dataTable.ext.search.push(function (settings, data) {
                    var role = data[2].trim().toLowerCase();
                    if (roleVal && roleVal !== '') {
                        return role.includes(roleVal.toLowerCase());
                    }
                    return true;
                });

                table.draw();
                $.fn.dataTable.ext.search.pop();
            });

            // Reset Filter
            $('[data-kt-user-table-filter="reset"]').on('click', function () {
                $('[data-kt-user-table-filter="role"]').val('');
                $.fn.dataTable.ext.search = [];
                table.draw();
            });

            // Edit User Trigger
            $(document).on('click', '.btn-edit-user', function (e) {
                e.preventDefault();
                var id = $(this).data('id');
                var name = $(this).data('name');
                var username = $(this).data('username');
                var role = $(this).data('role');

                $('#kt_modal_edit_user_form').attr('action', '/users/' + id);
                $('#edit_user_name').val(name);
                $('#edit_user_username').val(username);
                $('#edit_user_role').val(role);

                $('#kt_modal_edit_user').modal('show');
            });

            // Delete User
            $(document).on('click', '.btn-delete-user', function (e) {
                e.preventDefault();
                var id = $(this).data('id');
                var name = $(this).data('name');

                Swal.fire({
                    text: 'Apakah Anda yakin ingin menghapus pengguna "' + name + '"?',
                    icon: 'warning',
                    showCancelButton: true,
                    buttonsStyling: false,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        confirmButton: 'btn btn-danger',
                        cancelButton: 'btn btn-light'
                    }
                }).then(function (result) {
                    if (result.isConfirmed) {
                        $('#delete-user-form-' + id).submit();
                    }
                });
            });

        });
    </script>
@endpush