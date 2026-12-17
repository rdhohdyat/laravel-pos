@extends('layouts.app')

@section('page-title')
    Transaksi
@endsection

@section('page-subtitle')
    Daftar Transaksi Yang pernah dilakukan
@endsection

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <style>
        /* CSS khusus cetak nota */
        @media print {

            /* Sembunyikan seluruh halaman default */
            body * {
                visibility: hidden;
            }

            /* Hanya tampilkan area nota */
            #printable_receipt_area,
            #printable_receipt_area * {
                visibility: visible;
            }

            #printable_receipt_area {
                position: absolute;
                left: 0;
                top: 0;
                width: 80mm;
                /* Lebar standar kertas thermal */
                font-family: 'Courier New', Courier, monospace;
                font-size: 11px;
                color: #000;
                background: #fff;
                padding: 2mm;
            }

            /* Hilangkan dialog modal bootstrap saat print */
            .modal-backdrop,
            .modal,
            .modal-header,
            .modal-footer {
                display: none !important;
            }

            /* Atur margin halaman print */
            @page {
                size: 80mm auto;
                margin: 0;
            }
        }

        /* Tampilan nota di dalam modal preview */
        .receipt-preview-container {
            max-width: 380px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e4e6ef;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            padding: 20px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #333;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 15px;
        }

        .receipt-logo {
            max-width: 60px;
            height: auto;
            margin-bottom: 8px;
        }

        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .receipt-info {
            line-height: 1.3;
            margin-bottom: 10px;
        }

        .receipt-divider {
            border-top: 1px dashed #333;
            margin: 8px 0;
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
        }

        .receipt-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .receipt-summary {
            width: 100%;
            margin-top: 8px;
        }

        .receipt-summary td {
            padding: 2px 0;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 15px;
            font-size: 11px;
        }
    </style>
@endpush

@section('content')

    <div class="card">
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
                    <input type="text" data-kt-transaction-table-filter="search"
                        class="form-control form-control-solid w-250px ps-15" placeholder="Cari Transaksi" />
                </div>
            </div>
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-transaction-table-toolbar="base">
                    <!--begin::Filter-->
                    <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen031.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z"
                                    fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->Filter
                    </button>
                    <!--begin::Menu 1-->
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                        id="kt-toolbar-filter">
                        <!--begin::Header-->
                        <div class="px-7 py-5">
                            <h5 class="text-dark fw-bolder">Opsi Filter</h5>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <form method="GET" action="{{ route('transaction') }}">
                                <div class="mb-5">
                                    <label class="form-label fs-7 fw-bold text-gray-700">Metode Pembayaran:</label>
                                    <select class="form-select form-select-solid fw-bolder form-select-sm"
                                        name="payment_method" id="filter_payment_method" data-control="select2"
                                        data-placeholder="Pilih Metode" data-allow-clear="true" data-hide-search="true"
                                        data-dropdown-parent="#kt-toolbar-filter">
                                        <option></option>
                                        <option value="Tunai" {{ request('payment_method') === 'Tunai' ? 'selected' : '' }}>
                                            Tunai</option>
                                        <option value="Debit Card" {{ request('payment_method') === 'Debit Card' ? 'selected' : '' }}>Debit Card</option>
                                        <option value="QRIS" {{ request('payment_method') === 'QRIS' ? 'selected' : '' }}>QRIS
                                        </option>
                                    </select>
                                    <!--end::Input-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="mb-5">
                                    <label class="form-label fs-7 fw-bold text-gray-700">Tanggal Mulai:</label>
                                    <input type="text" name="start_date" id="kt_datepicker_1"
                                        value="{{ request('start_date') }}"
                                        class="form-control form-control-solid form-control-sm"
                                        placeholder="Pilih Tanggal Mulai" />
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="mb-5">
                                    <label class="form-label fs-7 fw-bold text-gray-700">Tanggal Selesai:</label>
                                    <input type="text" name="end_date" id="kt_datepicker_2"
                                        value="{{ request('end_date') }}"
                                        class="form-control form-control-solid form-control-sm"
                                        placeholder="Pilih Tanggal Selesai" />
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="mb-5">
                                    <!--begin::Label-->
                                    <label class="form-label fs-7 fw-bold text-gray-700">Status:</label>
                                    <!--end::Label-->
                                    <!--begin::Options-->
                                    <div class="d-flex flex-column flex-wrap fw-bold">
                                        <!--begin::Option-->
                                        <label
                                            class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
                                            <input class="form-check-input" type="radio" name="status" value="" {{ request('status') === null || request('status') === '' ? 'checked' : '' }} />
                                            <span class="form-check-label text-gray-600 fs-7">Semua</span>
                                        </label>
                                        <!--end::Option-->
                                        <!--begin::Option-->
                                        <label
                                            class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
                                            <input class="form-check-input" type="radio" name="status" value="Lunas" {{ request('status') === 'Lunas' ? 'checked' : '' }} />
                                            <span class="form-check-label text-gray-600 fs-7">Lunas</span>
                                        </label>
                                        <!--end::Option-->
                                        <!--begin::Option-->
                                        <label class="form-check form-check-sm form-check-custom form-check-solid mb-3">
                                            <input class="form-check-input" type="radio" name="status" value="Pending" {{ request('status') === 'Pending' ? 'checked' : '' }} />
                                            <span class="form-check-label text-gray-600 fs-7">Pending</span>
                                        </label>
                                        <!--end::Option-->
                                        <!--begin::Option-->
                                        <label class="form-check form-check-sm form-check-custom form-check-solid">
                                            <input class="form-check-input" type="radio" name="status" value="Batal" {{ request('status') === 'Batal' ? 'checked' : '' }} />
                                            <span class="form-check-label text-gray-600 fs-7">Batal</span>
                                        </label>
                                        <!--end::Option-->
                                    </div>
                                    <!--end::Options-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Actions-->
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('transaction') }}"
                                        class="btn btn-sm btn-light btn-active-light-primary me-2">Reset</a>
                                    <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
                                </div>
                                <!--end::Actions-->
                            </form>
                        </div>
                        <!--end::Content-->
                    </div>
                    <!--end::Menu 1-->
                    <!--end::Filter-->

                    <!--begin::Export-->
                    <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal"
                        data-bs-target="#kt_transactions_export_modal">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr078.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.3" x="12.75" y="4.25" width="12" height="2" rx="1"
                                    transform="rotate(90 12.75 4.25)" fill="black" />
                                <path
                                    d="M12.0573 6.11875L13.5203 7.87435C13.9121 8.34457 14.6232 8.37683 15.056 7.94401C15.4457 7.5543 15.4641 6.92836 15.0979 6.51643L12.4974 3.59084C12.0996 3.14332 11.4004 3.14332 11.0026 3.59084L8.40206 6.51643C8.0359 6.92836 8.0543 7.5543 8.44401 7.94401C8.87683 8.37683 9.58785 8.34458 9.9797 7.87435L11.4427 6.11875C11.6026 5.92684 11.8974 5.92684 12.0573 6.11875Z"
                                    fill="black" />
                                <path
                                    d="M18.75 8.25H17.75C17.1977 8.25 16.75 8.69772 16.75 9.25C16.75 9.80228 17.1977 10.25 17.75 10.25C18.3023 10.25 18.75 10.6977 18.75 11.25V18.25C18.75 18.8023 18.3023 19.25 17.75 19.25H5.75C5.19772 19.25 4.75 18.8023 4.75 18.25V11.25C4.75 10.6977 5.19771 10.25 5.75 10.25C6.30229 10.25 6.75 9.80228 6.75 9.25C6.75 8.69772 6.30229 8.25 5.75 8.25H4.75C3.64543 8.25 2.75 9.14543 2.75 10.25V19.25C2.75 20.3546 3.64543 21.25 4.75 21.25H18.75C19.8546 21.25 20.75 20.3546 20.75 19.25V10.25C20.75 9.14543 19.8546 8.25 18.75 8.25Z"
                                    fill="#C4C4C4" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->Ekspor
                    </button>
                    <!--end::Export-->

                    <!--begin::Add transaction-->
                    <a href="/pos" class="btn btn-primary">Transaksi Baru</a>
                    <!--end::Add transaction-->
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body pt-0">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_transactions_table">
                <!--begin::Table head-->
                <thead>
                    <!--begin::Table row-->
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                        <th class="w-10px pe-2">
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input class="form-check-input" type="checkbox" data-kt-check="true"
                                    data-kt-check-target="#kt_transactions_table .form-check-input" value="1" />
                            </div>
                        </th>
                        <th class="min-w-125px">ID Transaksi</th>
                        <th class="min-w-125px">Kasir</th>
                        <th class="min-w-125px">Total Belanja</th>
                        <th class="min-w-125px">Metode Pembayaran</th>
                        <th class="min-w-125px">Tanggal & Waktu</th>
                        <th class="min-w-100px">Status</th>
                        <th class="text-end min-w-70px">Aksi</th>
                    </tr>
                    <!--end::Table row-->
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody class="fw-bold text-gray-600">
                    @foreach($transactions as $trx)
                        <tr>
                            <td>
                                <div class="form-check form-check-sm form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" value="{{ $trx->id }}" />
                                </div>
                            </td>
                            <td>
                                <a href="javascript:void(0)" class="text-gray-800 text-hover-primary mb-1 view-trx-detail"
                                    data-id="{{ $trx->id }}">#{{ $trx->invoice_number }}</a>
                            </td>
                            <td>{{ $trx->user ? $trx->user->name : 'System' }}</td>
                            <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td>{{ $trx->payment_method }}</td>
                            <td>{{ $trx->transaction_date->format('d M Y, h:i a') }}</td>
                            <td>
                                @if($trx->status === 'Lunas')
                                    <div class="badge badge-light-success">Lunas</div>
                                @elseif($trx->status === 'Pending')
                                    <div class="badge badge-light-warning">Pending</div>
                                @else
                                    <div class="badge badge-light-danger">Batal</div>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-light btn-active-light-primary" data-kt-menu-trigger="click"
                                    data-kt-menu-placement="bottom-end">Aksi
                                    <span class="svg-icon svg-icon-5 m-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none">
                                            <path
                                                d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                                fill="black" />
                                        </svg>
                                    </span></a>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4"
                                    data-kt-menu="true">
                                    <div class="menu-item px-3">
                                        <a href="javascript:void(0)" class="menu-link px-3 view-trx-detail"
                                            data-id="{{ $trx->id }}">Detail</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Card-->

    <!--begin::Modal - Export Transactions-->
    <div class="modal fade" id="kt_transactions_export_modal" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <!--begin::Modal title-->
                    <h2 class="fw-bolder">Ekspor Transaksi</h2>
                    <!--end::Modal title-->
                    <!--begin::Close-->
                    <div id="kt_transactions_export_close" class="btn btn-icon btn-sm btn-active-icon-primary"
                        data-bs-dismiss="modal">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                    transform="rotate(-45 6 17.3137)" fill="black" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)"
                                    fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </div>
                    <!--end::Close-->
                </div>
                <!--end::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <!--begin::Form-->
                    <form id="kt_transactions_export_form" class="form">
                        <!--begin::Input group - Format-->
                        <div class="fv-row mb-7">
                            <label class="fs-6 fw-bold form-label mb-3">Format Ekspor:</label>
                            <select name="format" id="export_format" class="form-select form-select-solid"
                                data-control="select2" data-placeholder="Pilih format" data-hide-search="true"
                                data-dropdown-parent="#kt_transactions_export_modal">
                                <option value="excel">Excel (.csv)</option>
                                <option value="csv">CSV</option>
                            </select>
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group - Date Range-->
                        <div class="fv-row mb-5">
                            <label class="fs-6 fw-bold form-label mb-3">Rentang Tanggal:</label>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label fs-7 text-gray-600">Dari Tanggal</label>
                                    <input type="text" name="start_date" id="export_start_date"
                                        class="form-control form-control-solid" placeholder="Pilih Tanggal" />
                                </div>
                                <div class="col-6">
                                    <label class="form-label fs-7 text-gray-600">Sampai Tanggal</label>
                                    <input type="text" name="end_date" id="export_end_date"
                                        class="form-control form-control-solid" placeholder="Pilih Tanggal" />
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button"
                                        class="btn btn-sm btn-light btn-active-light-primary export-date-preset"
                                        data-preset="today">Hari Ini</button>
                                    <button type="button"
                                        class="btn btn-sm btn-light btn-active-light-primary export-date-preset"
                                        data-preset="this_week">Minggu Ini</button>
                                    <button type="button"
                                        class="btn btn-sm btn-light btn-active-light-primary export-date-preset"
                                        data-preset="this_month">Bulan Ini</button>
                                    <button type="button"
                                        class="btn btn-sm btn-light btn-active-light-primary export-date-preset"
                                        data-preset="all">Semua Data</button>
                                </div>
                            </div>
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group - Status-->
                        <div class="fv-row mb-5">
                            <label class="fs-6 fw-bold form-label mb-3">Filter Status: <span
                                    class="text-muted fw-normal">(kosongkan = semua)</span></label>
                            <select name="export_status" id="export_status" class="form-select form-select-solid"
                                data-control="select2" data-placeholder="Pilih status" data-allow-clear="true"
                                data-dropdown-parent="#kt_transactions_export_modal">
                                <option value="">Semua Status</option>
                                <option value="Lunas">Lunas</option>
                                <option value="Pending">Pending</option>
                                <option value="Batal">Batal</option>
                            </select>
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group - Payment Method-->
                        <div class="fv-row mb-10">
                            <label class="fs-6 fw-bold form-label mb-3">Filter Metode Pembayaran: <span
                                    class="text-muted fw-normal">(kosongkan = semua)</span></label>
                            <select name="payment_method" id="export_payment_method" class="form-select form-select-solid"
                                data-control="select2" data-placeholder="Pilih metode" data-allow-clear="true"
                                data-dropdown-parent="#kt_transactions_export_modal">
                                <option value="">Semua Metode</option>
                                <option value="Tunai">Tunai</option>
                                <option value="Debit Card">Debit Card</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>
                        <!--end::Input group-->

                        <!--begin::Actions-->
                        <div class="text-center">
                            <button type="button" id="kt_transactions_export_cancel" class="btn btn-light me-3"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" id="kt_transactions_export_submit" class="btn btn-primary">
                                <span class="indicator-label">
                                    <i class="fas fa-download me-2"></i>Ekspor
                                </span>
                                <span class="indicator-progress">Sedang memproses...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                        <!--end::Actions-->
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end::Modal - Export Transactions-->

    <!--begin::Modal - Detail Transaksi-->
    <div class="modal fade" id="kt_transaction_detail_modal" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <!--begin::Modal title-->
                    <h2 class="fw-bolder">Pratinjau Nota</h2>
                    <!--end::Modal title-->
                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                    transform="rotate(-45 6 17.3137)" fill="black" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)"
                                    fill="black" />
                            </svg>
                        </span>
                    </div>
                    <!--end::Close-->
                </div>
                <!--end::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body bg-light-dark py-8 px-5">

                    <!-- Area Tampilan Nota (Kertas Kasir) -->
                    <div class="receipt-preview-container" id="printable_receipt_area">
                        <div class="receipt-header">
                            <div id="receipt_logo_wrap" class="mb-2">
                                <img src="" id="receipt_store_logo" class="receipt-logo" alt="Logo" style="display:none;" />
                            </div>
                            <div class="receipt-title" id="receipt_store_name">-</div>
                            <div class="receipt-info fs-7 text-muted" id="receipt_store_address">-</div>
                            <div class="receipt-info fs-7 text-muted" id="receipt_store_phone">-</div>
                        </div>

                        <div class="receipt-divider"></div>

                        <div class="receipt-info">
                            <table class="w-100">
                                <tr>
                                    <td>No. Nota</td>
                                    <td class="text-end" id="receipt_invoice_number">-</td>
                                </tr>
                                <tr>
                                    <td>Tanggal</td>
                                    <td class="text-end" id="receipt_date">-</td>
                                </tr>
                                <tr>
                                    <td>Kasir</td>
                                    <td class="text-end" id="receipt_cashier">-</td>
                                </tr>
                                <tr>
                                    <td>Metode</td>
                                    <td class="text-end" id="receipt_payment_method">-</td>
                                </tr>
                            </table>
                        </div>

                        <div class="receipt-divider"></div>

                        <table class="receipt-table">
                            <tbody id="receipt_items_body">
                                <!-- Baris item dimasukkan lewat javascript -->
                            </tbody>
                        </table>

                        <div class="receipt-divider"></div>

                        <table class="receipt-summary fw-bold ms-auto w-100">
                            <tr>
                                <td>Subtotal</td>
                                <td class="text-end" id="receipt_subtotal">Rp 0</td>
                            </tr>
                            <tr id="receipt_tax_row" style="display:none;">
                                <td id="receipt_tax_label">Pajak</td>
                                <td class="text-end" id="receipt_tax_value">Rp 0</td>
                            </tr>
                            <tr class="fs-6">
                                <td>Total Akhir</td>
                                <td class="text-end" id="receipt_total">Rp 0</td>
                            </tr>
                            <tr>
                                <td>Bayar</td>
                                <td class="text-end" id="receipt_cash_received">Rp 0</td>
                            </tr>
                            <tr>
                                <td>Kembalian</td>
                                <td class="text-end" id="receipt_cash_change">Rp 0</td>
                            </tr>
                        </table>

                        <div class="receipt-divider"></div>

                        <div class="receipt-footer" id="receipt_footer_text">
                            Terima kasih telah berkunjung!
                        </div>
                    </div>

                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary px-8" id="btn_print_receipt">
                        <i class="bi bi-printer me-2 fs-5"></i> Cetak Struk
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script>
        $(document).ready(function () {
            if ($('#kt_transactions_table').length) {
                var table = $('#kt_transactions_table').DataTable({
                    "info": false,
                    'order': [],
                    'pageLength': 10,
                    'columnDefs': [
                        { orderable: false, targets: 0 },
                        { orderable: false, targets: 7 }
                    ]
                });

                // ── Init Flatpickr: Date filter & export range ───────────
                $("#kt_datepicker_1").flatpickr({
                    dateFormat: "Y-m-d",
                });
                $("#kt_datepicker_2").flatpickr({
                    dateFormat: "Y-m-d",
                });

                var exportStartPicker = $("#export_start_date").flatpickr({
                    dateFormat: "Y-m-d",
                });
                var exportEndPicker = $("#export_end_date").flatpickr({
                    dateFormat: "Y-m-d",
                });

                // ── Init Select2: Filter panel payment method ────────────
                $('#filter_payment_method').select2({
                    placeholder: 'Pilih Metode',
                    allowClear: true,
                    dropdownParent: $('#kt-toolbar-filter')
                });

                // ── Init Select2: Export modal selects (on modal shown) ──
                $('#kt_transactions_export_modal').on('shown.bs.modal', function () {
                    $('#export_format').select2({
                        placeholder: 'Pilih format',
                        minimumResultsForSearch: Infinity,
                        dropdownParent: $('#kt_transactions_export_modal')
                    });
                    $('#export_status').select2({
                        placeholder: 'Pilih status',
                        allowClear: true,
                        dropdownParent: $('#kt_transactions_export_modal')
                    });
                    $('#export_payment_method').select2({
                        placeholder: 'Pilih metode',
                        allowClear: true,
                        dropdownParent: $('#kt_transactions_export_modal')
                    });
                });

                // Reset Select2 and Flatpickr values when modal closes
                $('#kt_transactions_export_modal').on('hidden.bs.modal', function () {
                    $('#export_format').val('excel').trigger('change');
                    $('#export_status').val('').trigger('change');
                    $('#export_payment_method').val('').trigger('change');
                    exportStartPicker.clear();
                    exportEndPicker.clear();
                    $('.export-date-preset').removeClass('btn-primary text-white').addClass('btn-light');
                });

                // Search input
                $('[data-kt-transaction-table-filter="search"]').on('keyup', function () {
                    table.search($(this).val()).draw();
                });

                // Reset filter logic
                $('[data-kt-transaction-table-filter="reset"]').on('click', function () {
                    window.location.href = "{{ route('transaction') }}";
                });

                // ── Date preset shortcuts ────────────────────────────────
                $(document).on('click', '.export-date-preset', function () {
                    var preset = $(this).data('preset');
                    var today = new Date();
                    var toStr = function (d) {
                        return d.toISOString().split('T')[0];
                    };

                    var start = '', end = '';

                    if (preset === 'today') {
                        start = end = toStr(today);
                    } else if (preset === 'this_week') {
                        var day = today.getDay(); // 0=Sun
                        var mon = new Date(today);
                        mon.setDate(today.getDate() - (day === 0 ? 6 : day - 1));
                        start = toStr(mon);
                        end = toStr(today);
                    } else if (preset === 'this_month') {
                        start = toStr(new Date(today.getFullYear(), today.getMonth(), 1));
                        end = toStr(today);
                    } else {
                        // 'all' — clear both
                        start = end = '';
                    }

                    exportStartPicker.setDate(start);
                    exportEndPicker.setDate(end);

                    // Highlight active preset
                    $('.export-date-preset').removeClass('btn-primary text-white').addClass('btn-light');
                    $(this).removeClass('btn-light').addClass('btn-primary text-white');
                });

                // ── Export form submit ───────────────────────────────────
                $('#kt_transactions_export_form').on('submit', function (e) {
                    e.preventDefault();

                    var submitButton = $('#kt_transactions_export_submit');

                    // Build query params
                    var params = new URLSearchParams();
                    var format = $('#export_format').val();
                    var start_date = $('#export_start_date').val();
                    var end_date = $('#export_end_date').val();
                    var export_status = $('#export_status').val();
                    var payment_method = $('#export_payment_method').val();

                    params.append('format', format);
                    if (start_date) params.append('start_date', start_date);
                    if (end_date) params.append('end_date', end_date);
                    if (export_status) params.append('export_status', export_status);
                    if (payment_method) params.append('payment_method', payment_method);

                    var exportUrl = '{{ route('transaction.export') }}?' + params.toString();

                    // Show loading state
                    submitButton.attr('data-kt-indicator', 'on').attr('disabled', true);

                    // Use hidden iframe to trigger download without navigating away
                    var iframe = document.getElementById('export_iframe');
                    if (!iframe) {
                        iframe = document.createElement('iframe');
                        iframe.id = 'export_iframe';
                        iframe.style.display = 'none';
                        document.body.appendChild(iframe);
                    }

                    iframe.src = exportUrl;

                    // Watch for load event — fires when browser receives file
                    iframe.onload = function () {
                        submitButton.removeAttr('data-kt-indicator').removeAttr('disabled');
                        Swal.fire({
                            text: 'Data transaksi berhasil diekspor!',
                            icon: 'success',
                            buttonsStyling: false,
                            confirmButtonText: 'Ok, mengerti!',
                            customClass: { confirmButton: 'btn btn-primary' }
                        }).then(function () {
                            $('#kt_transactions_export_modal').modal('hide');
                        });
                    };

                    // Fallback: remove loading after 8s in case iframe.onload doesn't fire
                    setTimeout(function () {
                        if (submitButton.attr('data-kt-indicator') === 'on') {
                            submitButton.removeAttr('data-kt-indicator').removeAttr('disabled');
                        }
                    }, 8000);
                });

                // Detail click handler
                $(document).on('click', '.view-trx-detail', function (e) {
                    e.preventDefault();
                    var id = $(this).data('id');

                    $.ajax({
                        url: '/transaction/' + id,
                        type: 'GET',
                        dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                var data = response.data;
                                var set = data.setting;

                                // Set data toko dari setting
                                if (set.store_logo) {
                                    $('#receipt_store_logo').attr('src', set.store_logo).show();
                                } else {
                                    $('#receipt_store_logo').hide();
                                }
                                $('#receipt_store_name').text(set.store_name);
                                $('#receipt_store_address').text(set.store_address);
                                $('#receipt_store_phone').text('Telp: ' + set.phone_number);
                                $('#receipt_footer_text').text(set.receipt_footer || 'Terima kasih telah berkunjung!');

                                // Set info transaksi
                                $('#receipt_invoice_number').text(data.invoice_number);
                                $('#receipt_date').text(data.transaction_date);
                                $('#receipt_cashier').text(data.cashier_name);
                                $('#receipt_payment_method').text(data.payment_method);

                                // List items
                                var itemsHtml = '';
                                data.details.forEach(function (item) {
                                    itemsHtml += '<tr>' +
                                        '<td colspan="2" class="fw-bold">' + item.product_name + '</td>' +
                                        '</tr>' +
                                        '<tr>' +
                                        '<td class="text-muted ps-3">' + item.quantity + ' x Rp ' + formatRupiah(item.selling_price) + '</td>' +
                                        '<td class="text-end fw-bold">Rp ' + formatRupiah(item.subtotal) + '</td>' +
                                        '</tr>';
                                });
                                $('#receipt_items_body').html(itemsHtml);

                                // Set summaries
                                var subtotal = parseFloat(data.subtotal) || 0;
                                $('#receipt_subtotal').text('Rp ' + formatRupiah(subtotal));

                                // Handle Pajak dinamis sesuai DB setting
                                if (set.tax_enabled && parseFloat(set.tax_percentage) > 0) {
                                    var taxPct = parseFloat(set.tax_percentage);
                                    var taxVal = Math.round((subtotal * taxPct) / 100);
                                    $('#receipt_tax_label').text(set.tax_name + ' (' + taxPct + '%)');
                                    $('#receipt_tax_value').text('Rp ' + formatRupiah(taxVal));
                                    $('#receipt_tax_row').show();
                                } else {
                                    $('#receipt_tax_row').hide();
                                }

                                $('#receipt_total').text('Rp ' + formatRupiah(data.total_price));
                                $('#receipt_cash_received').text('Rp ' + formatRupiah(data.cash_received));
                                $('#receipt_cash_change').text('Rp ' + formatRupiah(data.cash_change));

                                $('#kt_transaction_detail_modal').modal('show');
                            }
                        },
                        error: function () {
                            Swal.fire({
                                text: 'Gagal mengambil detail transaksi!',
                                icon: 'error',
                                confirmButtonText: 'Tutup',
                                customClass: { confirmButton: 'btn btn-primary' }
                            });
                        }
                    });
                });

                // Print receipt action using separate print window/iframe to prevent bootstrap modal bugs
                // Print receipt action using separate print window to prevent bootstrap modal bugs
                $(document).on('click', '#btn_print_receipt', function () {
                    var printContent = document.getElementById('printable_receipt_area').innerHTML;

                    // Custom styling for standard 80mm thermal receipt
                    var printStyle = `
                            <style>
                                body {
                                    width: 76mm;
                                    font-family: 'Courier New', Courier, monospace;
                                    font-size: 11px;
                                    color: #000;
                                    margin: 0;
                                    padding: 2mm;
                                    background: #fff;
                                }
                                .receipt-header { text-align: center; margin-bottom: 12px; }
                                .receipt-logo { max-width: 55px; height: auto; margin-bottom: 6px; }
                                .receipt-title { font-size: 14px; font-weight: bold; text-transform: uppercase; margin-bottom: 2px; }
                                .receipt-info { line-height: 1.3; margin-bottom: 8px; font-size: 10px; }
                                .receipt-divider { border-top: 1px dashed #000; margin: 6px 0; }
                                .receipt-table { width: 100%; border-collapse: collapse; }
                                .receipt-table td { padding: 2px 0; }
                                .receipt-summary { width: 100%; margin-top: 6px; }
                                .receipt-summary td { padding: 1px 0; }
                                .receipt-footer { text-align: center; margin-top: 12px; font-size: 10px; }
                                .text-end { text-align: right; }
                                .fw-bold { font-weight: bold; }
                                .text-muted { color: #555; }
                                .w-100 { width: 100%; }
                                .ps-3 { padding-left: 8px; }
                                @page { size: 80mm auto; margin: 0; }
                            </style>
                        `;

                    // Buka tab/jendela kecil baru
                    var printWindow = window.open('', 'CetakStruk', 'width=420,height=650,left=100,top=100');

                    // Jika browser memblokir popup, printWindow akan null
                    if (!printWindow) {
                        Swal.fire({
                            text: 'Popup diblokir oleh browser. Mohon izinkan popup untuk situs ini agar bisa mencetak struk.',
                            icon: 'warning',
                            buttonsStyling: false,
                            confirmButtonText: 'Ok, mengerti!',
                            customClass: { confirmButton: 'btn btn-primary' }
                        });
                        return;
                    }

                    printWindow.document.open();
                    printWindow.document.write('<html><head><title>Cetak Struk POS</title>' + printStyle + '</head><body>');
                    printWindow.document.write(printContent);
                    printWindow.document.write('</body></html>');
                    printWindow.document.close();

                    // Tunggu konten (termasuk gambar logo) selesai dimuat baru trigger print
                    printWindow.onload = function () {
                        printWindow.focus();
                        printWindow.print();
                    };

                    // Tutup jendela otomatis SETELAH dialog print selesai/ditutup user
                    printWindow.onafterprint = function () {
                        printWindow.close();
                    };

                    // Fallback: kalau onload tidak sempat ke-trigger (kadang terjadi krn document.write)
                    setTimeout(function () {
                        if (printWindow && !printWindow.closed) {
                            printWindow.focus();
                            printWindow.print();
                        }
                    }, 500);
                });

                function formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID').format(number);
                }
            }
        });
    </script>
@endpush