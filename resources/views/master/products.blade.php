@extends('layouts.app')

@section('page-title')
    Produk
@endsection

@section('page-subtitle')
    Manajemen daftar produk dan stok
@endsection

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <!-- Alert Success/Error -->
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
                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1"
                                transform="rotate(45 17.0365 15.1223)" fill="black" />
                            <path
                                d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                fill="black" />
                        </svg>
                    </span>
                    <input type="text" data-kt-product-table-filter="search"
                        class="form-control form-control-solid w-250px ps-15" placeholder="Cari Produk" />
                </div>
                <!--end::Search-->
            </div>
            <!--begin::Card title-->

            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <div class="d-flex justify-content-end gap-3">
                    <!--begin::Filter Button-->
                    <div class="dropdown">
                        <button type="button" class="btn btn-light-primary btn-active-light-primary"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <span class="svg-icon svg-icon-2 me-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <path
                                        d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.5189 10.6117 21.1141 11.455 20.5698L14.205 18.7907C14.7001 18.4716 15 17.9255 15 17.3371V16.1819C15 14.9582 15.3208 13.7559 15.9303 12.6949L20.6393 4.49814C21.0223 3.83148 20.5411 3 19.7722 3H19.0759Z"
                                        fill="black" />
                                </svg>
                            </span>
                            Filter
                        </button>
                        <div class="dropdown-menu dropdown-menu-end w-300px p-5" style="z-index: 1050;">
                            <form method="GET" action="{{ route('products.index') }}" id="kt_product_filter_form">
                                <h5 class="mb-4 fw-bolder">Filter Produk</h5>

                                <div class="mb-4">
                                    <label class="form-label fs-7 fw-bold text-gray-700">Kategori</label>
                                    <select class="form-select form-select-solid form-select-sm" name="category_id"
                                        data-control="select2" data-dropdown-parent="#kt_product_filter_form"
                                        data-placeholder="Semua Kategori" data-allow-clear="true">
                                        <option></option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fs-7 fw-bold text-gray-700">Urutkan</label>
                                    <select class="form-select form-select-solid form-select-sm" name="sort_by"
                                        data-control="select2" data-dropdown-parent="#kt_product_filter_form"
                                        data-hide-search="true">
                                        <option value="name_asc" {{ request('sort_by') == 'name_asc' ? 'selected' : '' }}>Nama
                                            (A - Z)</option>
                                        <option value="name_desc" {{ request('sort_by') == 'name_desc' ? 'selected' : '' }}>
                                            Nama (Z - A)</option>
                                        <option value="price_asc" {{ request('sort_by') == 'price_asc' ? 'selected' : '' }}>
                                            Harga Terendah</option>
                                        <option value="price_desc" {{ request('sort_by') == 'price_desc' ? 'selected' : '' }}>
                                            Harga Tertinggi</option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fs-7 fw-bold text-gray-700">Status</label>
                                    <select class="form-select form-select-solid form-select-sm" name="status"
                                        data-control="select2" data-dropdown-parent="#kt_product_filter_form"
                                        data-placeholder="Semua Status" data-allow-clear="true" data-hide-search="true">
                                        <option></option>
                                        <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Aktif
                                        </option>
                                        <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>
                                            Nonaktif</option>
                                    </select>
                                </div>

                                <div class="mb-5">
                                    <label class="form-label fs-7 fw-bold text-gray-700">Stok</label>
                                    <select class="form-select form-select-solid form-select-sm" name="stock_status"
                                        data-control="select2" data-dropdown-parent="#kt_product_filter_form"
                                        data-placeholder="Semua Stok" data-allow-clear="true" data-hide-search="true">
                                        <option></option>
                                        <option value="safe" {{ request('stock_status') == 'safe' ? 'selected' : '' }}>Stok
                                            Tersedia (> 5)</option>
                                        <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Stok
                                            Menipis (<= 5)</option>
                                        <option value="empty" {{ request('stock_status') == 'empty' ? 'selected' : '' }}>Stok
                                            Habis (0)</option>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-light">Reset</a>
                                    <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!--end::Filter Button-->

                    <!--begin::Add Product Button-->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#kt_modal_add_product">
                        Tambah Produk
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body pt-0">
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_product_table">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                         <th class="w-10px pe-2">
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#kt_product_table .form-check-input" value="1" />
                            </div>
                        </th>
                        <th class="min-w-150px">Produk</th>
                        <th class="min-w-100px">SKU / Barcode</th>
                        <th class="min-w-120px">Kategori</th>
                        <th class="min-w-120px">Harga (Beli / Jual)</th>
                        <th class="min-w-80px text-center">Stok</th>
                        <th class="min-w-80px text-center">Status</th>
                        <th class="text-end min-w-100px">Aksi</th>
                    </tr>
                </thead>

                <tbody class="fw-bold text-gray-600">
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="form-check form-check-sm form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" value="{{ $product->id }}" />
                                </div>
                            </td>
                            <td class="d-flex align-items-center">
                                <div class="symbol symbol-50px me-3">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                            class="object-fit-cover rounded" />
                                    @else
                                        <div class="symbol-label fs-3 bg-light-primary text-primary">
                                            {{ strtoupper(substr($product->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="text-gray-800 text-hover-primary mb-1">{{ $product->name }}</span>
                                </div>
                            </td>

                            <!--begin::SKU / Barcode-->
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-gray-800 fw-bold">{{ $product->sku }}</span>
                                    <span class="text-gray-400 fs-7">{{ $product->barcode ?? '-' }}</span>
                                </div>
                            </td>
                            <!--end::SKU / Barcode-->

                            <!--begin::Category-->
                            <td>{{ $product->category->name }}</td>
                            <!--end::Category-->

                            <!--begin::Prices-->
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-gray-400 fs-7">Beli: Rp
                                        {{ number_format($product->purchase_price, 0, ',', '.') }}</span>
                                    <span class="text-gray-800">Jual: Rp
                                        {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                                </div>
                            </td>
                            <!--end::Prices-->

                            <!--begin::Stock-->
                            <td class="text-center">
                                @if($product->stock <= 5)
                                    <span class="badge badge-light-danger fs-7 fw-bold">{{ $product->stock }} (Menipis)</span>
                                @else
                                    <span class="badge badge-light-success fs-7 fw-bold">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <!--end::Stock-->

                            <!--begin::Status-->
                            <td class="text-center">
                                @if ($product->status === 'Active')
                                    <div class="badge badge-light-success">Aktif</div>
                                @else
                                    <div class="badge badge-light-danger">Nonaktif</div>
                                @endif
                            </td>
                            <!--end::Status-->

                            <!--begin::Actions-->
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
                                <!--begin::Menu-->
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4"
                                    data-kt-menu="true">
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3 btn-edit-product" data-id="{{ $product->id }}"
                                            data-category_id="{{ $product->category_id }}" data-name="{{ $product->name }}"
                                            data-sku="{{ $product->sku }}" data-barcode="{{ $product->barcode }}"
                                            data-purchase_price="{{ (int) $product->purchase_price }}"
                                            data-selling_price="{{ (int) $product->selling_price }}"
                                            data-stock="{{ $product->stock }}" data-status="{{ $product->status }}">
                                            Ubah
                                        </a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3 text-danger btn-delete-product"
                                            data-id="{{ $product->id }}">
                                            Hapus
                                        </a>
                                        <form id="delete-form-{{ $product->id }}"
                                            action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                    <!--end::Menu item-->
                                </div>
                                <!--end::Menu-->
                            </td>
                            <!--end::Actions-->
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-10">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>

    <!--begin::Modal - Add Product-->
    <div class="modal fade" id="kt_modal_add_product" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <form class="form" method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h2 class="fw-bolder">Tambah Produk</h2>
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
                        <div class="scroll-y me-n7 pe-7" data-kt-scroll="true"
                            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                            data-kt-scroll-offset="300px">

                            <div class="fv-row mb-7">
                                <label class="required fs-6 fw-bold mb-2">Kategori</label>
                                <select class="form-select form-select-solid" name="category_id" data-control="select2"
                                    data-dropdown-parent="#kt_modal_add_product" data-placeholder="Pilih Kategori" required>
                                    <option></option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="fv-row mb-7">
                                <label class="required fs-6 fw-bold mb-2">Nama Produk</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Nama Produk"
                                    name="name" required />
                            </div>

                            <div class="row g-9 mb-7">
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">SKU</label>
                                    <input type="text" class="form-control form-control-solid" placeholder="Contoh: PRD-001"
                                        name="sku" id="add_product_sku" required />
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="fs-6 fw-bold mb-2">Barcode</label>
                                    <input type="text" class="form-control form-control-solid"
                                        placeholder="Barcode (Opsional)" name="barcode" />
                                </div>
                            </div>

                            <div class="row g-9 mb-7">
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">Harga Beli (Rp)</label>
                                    <input type="number" class="form-control form-control-solid" placeholder="Harga Beli"
                                        name="purchase_price" required min="0" />
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">Harga Jual (Rp)</label>
                                    <input type="number" class="form-control form-control-solid" placeholder="Harga Jual"
                                        name="selling_price" required min="0" />
                                </div>
                            </div>

                            <div class="row g-9 mb-7">
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">Stok Awal</label>
                                    <input type="number" class="form-control form-control-solid" placeholder="Stok"
                                        name="stock" required min="0" />
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2 d-block">Status keaktifan</label>
                                    <div class="d-flex align-items-center mt-3 gap-6">
                                        <label class="form-check form-check-custom form-check-solid">
                                            <input class="form-check-input" type="radio" name="status" value="Active"
                                                checked />
                                            <span class="form-check-label fw-bold text-gray-700">Aktif</span>
                                        </label>
                                        <label class="form-check form-check-custom form-check-solid">
                                            <input class="form-check-input" type="radio" name="status" value="Inactive" />
                                            <span class="form-check-label fw-bold text-gray-700">Nonaktif</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="fv-row mb-7">
                                <label class="fs-6 fw-bold mb-2">Gambar Produk (Opsional)</label>
                                <input type="file" class="form-control form-control-solid" name="image" accept="image/*" />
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
    <!--end::Modal - Add Product-->

    <!--begin::Modal - Edit Product-->
    <div class="modal fade" id="kt_modal_edit_product" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <form class="form" method="POST" action="" enctype="multipart/form-data" id="kt_modal_edit_product_form">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h2 class="fw-bolder">Ubah Produk</h2>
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
                        <div class="scroll-y me-n7 pe-7" data-kt-scroll="true"
                            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                            data-kt-scroll-offset="300px">

                            <div class="fv-row mb-7">
                                <label class="required fs-6 fw-bold mb-2">Kategori</label>
                                <select class="form-select form-select-solid" name="category_id"
                                    id="edit_product_category_id" data-control="select2"
                                    data-dropdown-parent="#kt_modal_edit_product" data-placeholder="Pilih Kategori"
                                    required>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="fv-row mb-7">
                                <label class="required fs-6 fw-bold mb-2">Nama Produk</label>
                                <input type="text" class="form-control form-control-solid" name="name"
                                    id="edit_product_name" required />
                            </div>

                            <div class="row g-9 mb-7">
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">SKU</label>
                                    <input type="text" class="form-control form-control-solid" name="sku"
                                        id="edit_product_sku" required />
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="fs-6 fw-bold mb-2">Barcode</label>
                                    <input type="text" class="form-control form-control-solid" name="barcode"
                                        id="edit_product_barcode" />
                                </div>
                            </div>

                            <div class="row g-9 mb-7">
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">Harga Beli (Rp)</label>
                                    <input type="number" class="form-control form-control-solid" name="purchase_price"
                                        id="edit_product_purchase_price" required min="0" />
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">Harga Jual (Rp)</label>
                                    <input type="number" class="form-control form-control-solid" name="selling_price"
                                        id="edit_product_selling_price" required min="0" />
                                </div>
                            </div>

                            <div class="row g-9 mb-7">
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">Stok</label>
                                    <input type="number" class="form-control form-control-solid" name="stock"
                                        id="edit_product_stock" required min="0" />
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2 d-block">Status keaktifan</label>
                                    <div class="d-flex align-items-center mt-3 gap-6">
                                        <label class="form-check form-check-custom form-check-solid">
                                            <input class="form-check-input" type="radio" name="status"
                                                id="edit_status_active" value="Active" />
                                            <span class="form-check-label fw-bold text-gray-700">Aktif</span>
                                        </label>
                                        <label class="form-check form-check-custom form-check-solid">
                                            <input class="form-check-input" type="radio" name="status"
                                                id="edit_status_inactive" value="Inactive" />
                                            <span class="form-check-label fw-bold text-gray-700">Nonaktif</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="fv-row mb-7">
                                <label class="fs-6 fw-bold mb-2">Ubah Gambar Produk (Opsional)</label>
                                <input type="file" class="form-control form-control-solid" name="image" accept="image/*" />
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
    <!--end::Modal - Edit Product-->
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script>
        $(document).ready(function () {
            // Init DataTable
            if ($('#kt_product_table').length) {
                var table = $('#kt_product_table').DataTable({
                    "info": false,
                    'order': [],
                    'pageLength': 10,
                    'columnDefs': [
                        { orderable: false, targets: 0 }
                    ]
                });

                // Search input
                $('[data-kt-product-table-filter="search"]').on('keyup', function () {
                    table.search($(this).val()).draw();
                });
            }

            // Auto-generate SKU when Add Product Modal is shown
            $('#kt_modal_add_product').on('show.bs.modal', function () {
                // Format: SKU-YYYYMMDD-XXXX (Random number)
                var date = new Date();
                var dateString = date.getFullYear() +
                    String(date.getMonth() + 1).padStart(2, '0') +
                    String(date.getDate()).padStart(2, '0');
                var randomNum = Math.floor(1000 + Math.random() * 9000);
                var generatedSku = 'SKU-' + dateString + '-' + randomNum;

                $('#add_product_sku').val(generatedSku);
            });

            // Edit Product Trigger (Menggunakan Event Delegation agar berfungsi pada pagination/sorting DataTable)
            $(document).on('click', '.btn-edit-product', function (e) {
                e.preventDefault();
                var id = $(this).data('id');
                var category_id = $(this).data('category_id');
                var name = $(this).data('name');
                var sku = $(this).data('sku');
                var barcode = $(this).data('barcode');
                var purchase_price = $(this).data('purchase_price');
                var selling_price = $(this).data('selling_price');
                var stock = $(this).data('stock');
                var status = $(this).data('status');

                // Set form action dynamically
                $('#kt_modal_edit_product_form').attr('action', '/products/' + id);

                // Set input values
                $('#edit_product_category_id').val(category_id).trigger('change');
                $('#edit_product_name').val(name);
                $('#edit_product_sku').val(sku);
                $('#edit_product_barcode').val(barcode);
                $('#edit_product_purchase_price').val(purchase_price);
                $('#edit_product_selling_price').val(selling_price);
                $('#edit_product_stock').val(stock);

                if (status === 'Active') {
                     $('#edit_status_active').prop('checked', true);
                } else {
                     $('#edit_status_inactive').prop('checked', true);
                }

                // Show modal
                $('#kt_modal_edit_product').modal('show');
            });

            // Delete Product Alert (Menggunakan Event Delegation agar berfungsi pada pagination/sorting DataTable)
            $(document).on('click', '.btn-delete-product', function (e) {
                e.preventDefault();
                var id = $(this).data('id');

                Swal.fire({
                    text: "Apakah Anda yakin ingin menghapus produk ini?",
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