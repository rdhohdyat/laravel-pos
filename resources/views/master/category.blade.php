@extends('layouts.app')

@section('page-title')
    Kategori
@endsection

@section('page-subtitle')
    Manajemen kategori produk
@endsection

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .icon-picker-item {
            cursor: pointer;
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 10px;
            transition: all .2s ease;
            text-align: center;
        }
        .icon-picker-item:hover {
            border-color: #009ef7;
            background: #f1faff;
        }
        .icon-picker-item.selected {
            border-color: #009ef7;
            background: #f1faff;
        }
        .icon-picker-item img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }
        .icon-picker-item span {
            display: block;
            font-size: 11px;
            color: #5e6278;
            margin-top: 4px;
            font-weight: 600;
        }
        .icon-preview-box {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #f1faff;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px dashed #009ef7;
        }
        .icon-preview-box img { width: 32px; height: 32px; object-fit: contain; }
    </style>
@endpush

@section('content')
    <!-- Alert Success/Error -->
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center p-5 mb-10">
            <span class="svg-icon svg-icon-2hx svg-icon-success me-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="black"/>
                    <path d="M10.4 15.0001L15.9 9.60001C16.3 9.20001 16.9 9.20001 17.3 9.60001C17.7 10.0001 17.7 10.6 17.3 11.0001L11.1 17.2C10.7 17.6 10.1 17.6 9.7 17.2L6.7 14.2C6.3 13.8 6.3 13.2 6.7 12.8C7.1 12.4 7.7 12.4 8.1 12.8L10.4 15.0001Z" fill="black"/>
                </svg>
            </span>
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-dark">Sukses!</h4>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center p-5 mb-10">
            <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="black"/>
                    <path d="M12 8V13C12 13.6 11.6 14 11 14C10.4 14 10 13.6 10 13V8C10 7.4 10.4 7 11 7C11.6 7 12 7.4 12 8ZM12 16.5C12 15.7 11.3 15 10.5 15C9.7 15 9 15.7 9 16.5C9 17.3 9.7 18 10.5 18C11.3 18 12 17.3 12 16.5Z" fill="black"/>
                </svg>
            </span>
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-dark">Gagal!</h4>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger p-5 mb-10">
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-dark">Ada kesalahan input:</h4>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <!--begin::Card title-->
            <div class="card-title">
                <!--begin::Search-->
                <div class="d-flex align-items-center position-relative my-1">
                    <span class="svg-icon svg-icon-1 position-absolute ms-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="black" />
                            <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="black" />
                        </svg>
                    </span>
                    <input type="text" data-kt-category-table-filter="search" class="form-control form-control-solid w-250px ps-15" placeholder="Cari Kategori" />
                </div>
                <!--end::Search-->
            </div>
            <!--begin::Card title-->

            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <div class="d-flex justify-content-end">
                    <!--begin::Add Category Button-->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_category">
                        Tambah Kategori
                    </button>
                    <!--end::Add Category Button-->
                </div>
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->

        <!--begin::Card body-->
        <div class="card-body pt-0">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_category_table">
                <!--begin::Table head-->
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                        <th class="w-10px pe-2">
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#kt_category_table .form-check-input" value="1" />
                            </div>
                        </th>
                        <th class="w-70px text-center">Icon</th>
                        <th class="min-w-150px">Nama Kategori</th>
                        <th class="min-w-200px">Deskripsi</th>
                        <th class="min-w-120px text-center">Produk</th>
                        <th class="text-end min-w-100px">Aksi</th>
                    </tr>
                </thead>
                <!--end::Table head-->

                <!--begin::Table body-->
                <tbody class="fw-bold text-gray-600">
                    @forelse ($categories as $index => $category)
                        <tr>
                            <td>
                                <div class="form-check form-check-sm form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" value="{{ $category->id }}" />
                                </div>
                            </td>
                            <td class="text-center">
                                @if($category->icon)
                                    <div class="icon-preview-box mx-auto">
                                        <img src="{{ asset('assets/media/svg/menu-categories/' . $category->icon . '.svg') }}" alt="{{ $category->icon }}" />
                                    </div>
                                @else
                                    <div class="icon-preview-box mx-auto" style="border-style: solid; background: #f5f5f5;">
                                        <i class="bi bi-tag fs-4 text-gray-400"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="text-gray-800 text-hover-primary">{{ $category->name }}</span>
                            </td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge badge-light-primary fs-7">{{ $category->products_count }} Produk</span>
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-light btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                    Aksi
                                    <span class="svg-icon svg-icon-5 m-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="black" />
                                        </svg>
                                    </span>
                                </a>
                                <!--begin::Menu-->
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3 btn-edit-category"
                                           data-id="{{ $category->id }}"
                                           data-name="{{ $category->name }}"
                                           data-description="{{ $category->description }}"
                                           data-icon="{{ $category->icon }}">
                                           Ubah
                                        </a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3 text-danger btn-delete-category" data-id="{{ $category->id }}">
                                            Hapus
                                        </a>
                                        <form id="delete-form-{{ $category->id }}" action="{{ route('category.destroy', $category->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                    <!--end::Menu item-->
                                </div>
                                <!--end::Menu-->
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-10">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>

    <!--begin::Modal - Add Category-->
    <div class="modal fade" id="kt_modal_add_category" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <form class="form" method="POST" action="{{ route('category.store') }}" id="kt_modal_add_category_form">
                    @csrf
                    <div class="modal-header" id="kt_modal_add_category_header">
                        <h2 class="fw-bolder">Tambah Kategori</h2>
                        <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="modal-body py-10 px-lg-17">
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Nama Kategori</label>
                            <input type="text" class="form-control form-control-solid" placeholder="Nama Kategori" name="name" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="fs-6 fw-bold mb-2">Deskripsi</label>
                            <textarea class="form-control form-control-solid" rows="3" placeholder="Deskripsi Kategori (Opsional)" name="description"></textarea>
                        </div>

                        <!-- Icon Picker -->
                        <div class="fv-row mb-7">
                            <label class="fs-6 fw-bold mb-2">Pilih Icon Kategori <span class="text-muted fw-normal">(opsional)</span></label>
                            <input type="hidden" name="icon" id="add_selected_icon" value="" />

                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="icon-preview-box" id="add_icon_preview">
                                    <i class="bi bi-tag fs-4 text-gray-400"></i>
                                </div>
                                <div>
                                    <span class="fw-bold text-gray-700 fs-6" id="add_icon_label">Belum dipilih</span>
                                    <div>
                                        <a href="#" class="text-danger fs-7" id="add_clear_icon" style="display:none;">Hapus pilihan</a>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-3">
                                @php
                                    $svgIcons = ['cheeseburger', 'cheesecake', 'coffee', 'salad', 'spaghetti', 'fruit'];
                                    $svgLabels = [
                                        'cheeseburger' => 'Burger',
                                        'cheesecake' => 'Dessert',
                                        'coffee' => 'Coffee',
                                        'salad' => 'Salad',
                                        'spaghetti' => 'Pasta',
                                        'fruit' => 'Buah',
                                    ];
                                @endphp
                                @foreach($svgIcons as $svgIcon)
                                    <div class="icon-picker-item" data-icon="{{ $svgIcon }}" data-form="add">
                                        <img src="{{ asset('assets/media/svg/menu-categories/' . $svgIcon . '.svg') }}" alt="{{ $svgIcon }}" />
                                        <span>{{ $svgLabels[$svgIcon] }}</span>
                                    </div>
                                @endforeach
                            </div>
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
    <!--end::Modal - Add Category-->

    <!--begin::Modal - Edit Category-->
    <div class="modal fade" id="kt_modal_edit_category" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <form class="form" method="POST" action="" id="kt_modal_edit_category_form">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h2 class="fw-bolder">Ubah Kategori</h2>
                        <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="modal-body py-10 px-lg-17">
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Nama Kategori</label>
                            <input type="text" class="form-control form-control-solid" id="edit_category_name" name="name" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="fs-6 fw-bold mb-2">Deskripsi</label>
                            <textarea class="form-control form-control-solid" rows="3" id="edit_category_description" name="description"></textarea>
                        </div>

                        <!-- Icon Picker -->
                        <div class="fv-row mb-7">
                            <label class="fs-6 fw-bold mb-2">Pilih Icon Kategori <span class="text-muted fw-normal">(opsional)</span></label>
                            <input type="hidden" name="icon" id="edit_selected_icon" value="" />

                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="icon-preview-box" id="edit_icon_preview">
                                    <i class="bi bi-tag fs-4 text-gray-400"></i>
                                </div>
                                <div>
                                    <span class="fw-bold text-gray-700 fs-6" id="edit_icon_label">Belum dipilih</span>
                                    <div>
                                        <a href="#" class="text-danger fs-7" id="edit_clear_icon" style="display:none;">Hapus pilihan</a>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-3">
                                @foreach($svgIcons as $svgIcon)
                                    <div class="icon-picker-item" data-icon="{{ $svgIcon }}" data-form="edit">
                                        <img src="{{ asset('assets/media/svg/menu-categories/' . $svgIcon . '.svg') }}" alt="{{ $svgIcon }}" />
                                        <span>{{ $svgLabels[$svgIcon] }}</span>
                                    </div>
                                @endforeach
                            </div>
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
    <!--end::Modal - Edit Category-->
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script>
        $(document).ready(function () {
            // Init DataTable
            if ($('#kt_category_table').length) {
                var table = $('#kt_category_table').DataTable({
                    "info": false,
                    'order': [],
                    'pageLength': 10,
                    'columnDefs': [
                        { orderable: false, targets: 0 }
                    ]
                });

                // Search input
                $('[data-kt-category-table-filter="search"]').on('keyup', function () {
                    table.search($(this).val()).draw();
                });
            }

            // ── Icon Picker Logic ──────────────────────────────────
            const svgBase = '{{ asset('assets/media/svg/menu-categories/') }}/';
            const svgLabels = {
                'cheeseburger': 'Burger',
                'cheesecake': 'Dessert',
                'coffee': 'Coffee',
                'salad': 'Salad',
                'spaghetti': 'Pasta',
            };

            function setIconPreview(form, iconName) {
                const previewBox = $('#' + form + '_icon_preview');
                const label = $('#' + form + '_icon_label');
                const clearBtn = $('#' + form + '_clear_icon');
                const hiddenInput = $('#' + form + '_selected_icon');

                if (iconName) {
                    previewBox.html('<img src="' + svgBase + iconName + '.svg" alt="' + iconName + '" />');
                    label.text(svgLabels[iconName] || iconName);
                    clearBtn.show();
                    hiddenInput.val(iconName);

                    // Mark selected
                    $('.icon-picker-item[data-form="' + form + '"]').removeClass('selected');
                    $('.icon-picker-item[data-form="' + form + '"][data-icon="' + iconName + '"]').addClass('selected');
                } else {
                    previewBox.html('<i class="bi bi-tag fs-4 text-gray-400"></i>');
                    label.text('Belum dipilih');
                    clearBtn.hide();
                    hiddenInput.val('');
                    $('.icon-picker-item[data-form="' + form + '"]').removeClass('selected');
                }
            }

            // Icon picker click
            $(document).on('click', '.icon-picker-item', function () {
                const icon = $(this).data('icon');
                const form = $(this).data('form');
                setIconPreview(form, icon);
            });

            // Clear icon
            $('#add_clear_icon').on('click', function (e) {
                e.preventDefault();
                setIconPreview('add', '');
            });
            $('#edit_clear_icon').on('click', function (e) {
                e.preventDefault();
                setIconPreview('edit', '');
            });

            // Reset add modal icon state when closed
            $('#kt_modal_add_category').on('hidden.bs.modal', function () {
                setIconPreview('add', '');
            });

            // ── Edit Category Trigger (Event Delegation) ──────────────────────────────
            $(document).on('click', '.btn-edit-category', function (e) {
                e.preventDefault();
                var id = $(this).data('id');
                var name = $(this).data('name');
                var description = $(this).data('description');
                var icon = $(this).data('icon');

                // Set form action dynamically
                $('#kt_modal_edit_category_form').attr('action', '/category/' + id);

                // Set input values
                $('#edit_category_name').val(name);
                $('#edit_category_description').val(description);

                // Set icon picker
                setIconPreview('edit', icon || '');

                // Show modal
                $('#kt_modal_edit_category').modal('show');
            });

            // ── Delete Category Alert (Event Delegation) ──────────────────────────────
            $(document).on('click', '.btn-delete-category', function (e) {
                e.preventDefault();
                var id = $(this).data('id');

                Swal.fire({
                    text: "Apakah Anda yakin ingin menghapus kategori ini?",
                    icon: "warning",
                    showCancelButton: true,
                    buttonsStyling: false,
                    confirmButtonText: "Ya, Hapus!",
                    cancelButtonText: "Batal",
                    customClass: {
                        confirmButton: "btn btn-danger",
                        cancelButton: "btn btn-light"
                    }
                }).then(function (result) {
                    if (result.isConfirmed) {
                        $('#delete-form-' + id).submit();
                    }
                });
            });
        });
    </script>
@endpush