@extends('layouts.app')

@push('styles')
    <style>
        /* CSS khusus cetak nota */
        @media print {

            /* Sembunyikan seluruh halaman default */
            body * {
                visibility: hidden;
            }

            /* Hanya tampilkan area nota dan modal wrapper-nya */
            #kt_transaction_detail_modal,
            #kt_transaction_detail_modal .modal-dialog,
            #kt_transaction_detail_modal .modal-content,
            #kt_transaction_detail_modal .modal-body,
            #printable_receipt_area,
            #printable_receipt_area * {
                visibility: visible !important;
            }

            #kt_transaction_detail_modal {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                display: block !important;
                background: none !important;
            }

            #printable_receipt_area {
                position: fixed !important;
                left: 0 !important;
                right: 0 !important;
                top: 0 !important;
                width: 80mm !important;
                /* Lebar standar kertas thermal */
                font-family: 'Courier New', Courier, monospace;
                font-size: 11px;
                color: #000;
                background: #fff;
                padding: 0 !important;
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
            }

            /* Hilangkan dialog modal header, footer, & backdrop saat print */
            .modal-backdrop,
            #kt_transaction_detail_modal .modal-header,
            #kt_transaction_detail_modal .modal-footer {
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

@section('page-title')
    Point of Sale (POS)
@endsection

@section('page-subtitle')
    Kasir Penjualan POS
@endsection

@section('content')
    <div class="row g-5">
        <!-- Kolom Kiri: Cari dan List Produk -->
        <div class="col-lg-7 col-xl-8">
            <!-- Search bar -->
            <div class="card card-flush mb-5">
                <div class="card-body py-4">
                    <div class="d-flex align-items-center position-relative my-1">
                        <span class="svg-icon svg-icon-1 position-absolute ms-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1"
                                    transform="rotate(45 17.0365 15.1223)" fill="black" />
                                <path
                                    d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                    fill="black" />
                            </svg>
                        </span>
                        <input type="text" id="pos_search" class="form-control form-control-solid w-100 ps-12"
                            placeholder="Cari barcode / SKU / nama..." />
                    </div>
                </div>
            </div>

            <!-- Horizontal Category Cards Selector -->
            <div class="d-flex overflow-auto pb-4 mb-6 gap-4" style="scrollbar-width: thin;">
                <!-- Semua Kategori Card -->
                <div class="category-card flex-shrink-0 cursor-pointer text-center p-4 bg-white rounded border border-primary"
                    style="width: 120px;" data-category-id="">
                    <div class="mb-2" style="height: 44px; display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/media/svg/menu-categories/menu.png') }}"
                            style="width: 40px; height: 40px; object-fit: contain;" class="cat-icon-img" alt="">
                    </div>
                    <div class="mt-2 fw-bolder text-gray-800 fs-7">Semua</div>
                    <div class="text-gray-400 fs-8 mt-1">{{ $products->count() }} Produk</div>
                </div>

                @foreach($categories as $cat)
                    <div class="category-card flex-shrink-0 cursor-pointer text-center p-4 bg-white rounded border border-gray-200"
                        style="width: 120px;" data-category-id="{{ $cat->id }}">
                        <div class="mb-2" style="height: 44px; display: flex; align-items: center; justify-content: center;">
                            @if($cat->icon)
                                <img src="{{ asset('assets/media/svg/menu-categories/' . $cat->icon . '.svg') }}"
                                    alt="{{ $cat->name }}" style="width: 40px; height: 40px; object-fit: contain;"
                                    class="cat-icon-img" />
                            @else
                                <i class="bWi bi-tag-fill fs-1 text-gray-400"></i>
                            @endif
                        </div>
                        <div class="fw-bolder text-gray-800 fs-7 text-truncate">{{ $cat->name }}</div>
                        <div class="text-gray-400 fs-8 mt-1">{{ $cat->products_count }} Opsi</div>
                    </div>
                @endforeach
            </div>

            <!-- List Produk (Grid) -->
            <div class="row g-4 scroll-y mh-550px pe-2" id="pos_product_list">
                @foreach($products as $product)
                    <div class="col-6 col-sm-4 col-md-3 product-item" data-id="{{ $product->id }}"
                        data-category="{{ $product->category_id }}">
                        <div class="card card-flush h-100 hover-elevate-up cursor-pointer border border-dashed border-gray-300 card-product"
                            onclick="addToCart({{ json_encode($product) }})">
                            <div class="card-body text-center p-4">
                                <div class="symbol symbol-100px w-100 mb-3" style="aspect-ratio: 1/1;">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                            class="w-100 h-100 object-fit-cover rounded" />
                                    @else
                                        <div class="symbol-label w-100 h-100 fs-3 bg-light-primary text-primary fw-bolder">
                                            {{ strtoupper(substr($product->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="text-gray-800 fw-bolder fs-6 mb-1 text-hover-primary text-truncate d-block">
                                    {{ $product->name }}
                                </div>
                                <div class="text-gray-400 fs-7 mb-2">{{ $product->sku }}</div>
                                <div class="d-flex align-items-center justify-content-between mt-auto pt-2">
                                    <span class="text-primary fw-bold fs-7">Rp
                                        {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                                    <span
                                        class="badge {{ $product->stock <= 5 ? 'badge-light-danger' : 'badge-light-success' }} fs-8">Stok:
                                        {{ $product->stock }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Kolom Kanan: Keranjang & Pembayaran -->
        <div class="col-lg-5 col-xl-4">
            <div class="card card-flush h-lg-100">
                <div class="card-header pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bolder text-gray-800">Keranjang Belanja</span>
                        <span class="text-gray-400 mt-1 fw-bold fs-7" id="cart_count_text">0 item terpilih</span>
                    </h3>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-light-danger btn-active-light-danger"
                            onclick="clearCart()">Kosongkan</button>
                    </div>
                </div>

                <div class="card-body d-flex flex-column pt-3">
                    <!-- Item List -->
                    <div class="flex-grow-1 overflow-auto mh-350px mb-5 pe-2" id="cart_items_container">
                        <!-- Empty state -->
                        <div class="d-flex flex-column align-items-center justify-content-center text-center h-100"
                            id="cart_empty_state">
                            <i class="bi bi-cart3 fs-1 text-gray-400 mb-3"></i>
                            <span class="text-gray-500 fw-bold">Keranjang masih kosong</span>
                        </div>
                    </div>
                    <!-- Ringkasan Perhitungan -->
                    <div class="border-top pt-5">
                        <div class="d-flex flex-stack mb-3">
                            <span class="text-gray-500 fw-bold fs-6">Subtotal</span>
                            <span class="text-gray-800 fw-bolder fs-6" id="calc_subtotal">Rp 0</span>
                        </div>

                        <!-- Diskon -->
                        <div class="d-flex flex-stack mb-3 align-items-center">
                            <span class="text-gray-500 fw-bold fs-6">Diskon (%)</span>
                            <input type="number" id="calc_discount"
                                class="form-control form-control-sm form-control-solid text-end w-80px" value="0" min="0"
                                max="100" oninput="calculateTotal()" />
                        </div>

                        <!-- Pajak PPN (Default 11%) -->
                        <div class="d-flex flex-stack mb-5 align-items-center">
                            <span class="text-gray-500 fw-bold fs-6">Pajak (PPN 11%)</span>
                            <span class="text-gray-800 fw-bolder fs-6" id="calc_tax">Rp 0</span>
                        </div>

                        <!-- Total -->
                        <div class="d-flex flex-stack bg-light-primary rounded p-4 mb-6">
                            <span class="text-gray-800 fw-bolder fs-5">Total Akhir</span>
                            <span class="text-primary fw-bolder fs-3" id="calc_total">Rp 0</span>
                        </div>

                        <!-- Bayar Button -->
                        <button type="button" class="btn btn-primary w-100 py-4 fs-5" id="btn_checkout" disabled
                            onclick="openCheckoutModal()">
                            Bayar Sekarang (F8)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran -->
    <div class="modal fade" id="kt_modal_checkout" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <div class="modal-content">
                <form id="pos_checkout_form">
                    <div class="modal-header">
                        <h2 class="fw-bolder">Proses Pembayaran</h2>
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

                    <div class="modal-body py-10 px-lg-12">
                        <div class="d-flex flex-stack bg-light-success rounded p-4 mb-6 text-center">
                            <span class="text-gray-800 fw-bold fs-5">Tagihan</span>
                            <span class="text-success fw-bolder fs-3" id="modal_tagihan_text">Rp 0</span>
                        </div>

                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-bold mb-3 d-block">Metode Pembayaran</label>

                            <!-- Visual Radio Buttons using Metronic Styling -->
                            <div class="row g-3" id="payment_methods_selector">
                                <!-- Cash -->
                                <div class="col-4">
                                    <input type="radio" class="btn-check" name="payment_method" value="Cash" id="pay_cash"
                                        checked />
                                    <label
                                        class="btn btn-outline btn-outline-dashed btn-outline-default d-flex flex-column align-items-center p-4 active"
                                        for="pay_cash">
                                        <i class="bi bi-cash-stack fs-1 mb-2"></i>
                                        <span class="fw-bold fs-6">Tunai</span>
                                    </label>
                                </div>
                                <!-- QRIS -->
                                <div class="col-4">
                                    <input type="radio" class="btn-check" name="payment_method" value="QRIS"
                                        id="pay_qris" />
                                    <label
                                        class="btn btn-outline btn-outline-dashed btn-outline-default d-flex flex-column align-items-center p-4"
                                        for="pay_qris">
                                        <i class="bi bi-upc-scan fs-1 mb-2"></i>
                                        <span class="fw-bold fs-6">QRIS</span>
                                    </label>
                                </div>
                                <!-- Debit Card -->
                                <div class="col-4">
                                    <input type="radio" class="btn-check" name="payment_method" value="Debit"
                                        id="pay_debit" />
                                    <label
                                        class="btn btn-outline btn-outline-dashed btn-outline-default d-flex flex-column align-items-center p-4"
                                        for="pay_debit">
                                        <i class="bi bi-credit-card-2-back fs-1 mb-2"></i>
                                        <span class="fw-bold fs-6">Transfer</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="fv-row mb-6" id="row_tunai_input">
                            <label class="required fs-6 fw-bold mb-2">Uang Diterima (Rp)</label>
                            <input type="number" class="form-control form-control-solid fs-4 text-end" id="cash_received"
                                placeholder="0" min="0" required oninput="calculateChange()" />
                            <!-- Quick cash suggestions -->
                            <div class="d-flex flex-wrap gap-2 mt-3" id="quick_cash_buttons">
                                {{-- Tombol di-generate dinamis oleh JS saat modal dibuka --}}
                                <button type="button" class="btn btn-sm btn-light-success" id="btn_exact_amount">Uang
                                    Pas</button>
                            </div>
                        </div>

                        <div class="d-flex flex-stack bg-light-danger rounded p-4 mb-0 text-center" id="row_kembalian">
                            <span class="text-gray-800 fw-bold fs-5">Kembalian</span>
                            <span class="text-danger fw-bolder fs-3" id="modal_kembalian_text">Rp 0</span>
                        </div>
                    </div>

                    <div class="modal-footer flex-center">
                        <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btn_process_payment">
                            Selesaikan Transaksi (Enter)
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--begin::Modal - Detail Transaksi-->
    <div class="modal fade" id="kt_transaction_detail_modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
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
                    <div class="btn btn-icon btn-sm btn-active-icon-primary btn_close_detail_modal" data-bs-dismiss="modal">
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
                    <button type="button" class="btn btn-light btn_close_detail_modal" data-bs-dismiss="modal">Tutup
                        (Reload)</button>
                    <button type="button" class="btn btn-primary px-8" id="btn_print_receipt_pos">
                        <i class="bi bi-printer me-2 fs-5"></i> Cetak Struk
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let cart = [];
        const taxRate = 0.11;
        let selectedCategoryId = '';

        $(document).ready(function () {
            // Live search
            $('#pos_search').on('keyup', function () {
                filterProducts();
            });

            // Category Cards Selector click event
            $('.category-card').on('click', function () {
                // Reset all cards
                $('.category-card').removeClass('border-primary').addClass('border-gray-200');

                // Mark this card as active
                $(this).removeClass('border-gray-200').addClass('border-primary');

                selectedCategoryId = $(this).data('category-id');
                filterProducts();
            });

            // Quick cash click — delegasi ke parent karena tombol di-generate dinamis
            $('#quick_cash_buttons').on('click', '.btn-quick-cash', function () {
                const amount = parseInt($(this).data('amount'));
                $('#cash_received').val(amount);
                calculateChange();
            });

            // Exact amount button
            $('#btn_exact_amount').on('click', function () {
                const total = getCartTotal();
                $('#cash_received').val(total);
                calculateChange();
            });

            // Keyboard Shortcut F8 (Checkout) & Enter (Selesai)
            $(window).on('keydown', function (e) {
                if (e.key === 'F8') {
                    e.preventDefault();
                    if (!$('#btn_checkout').is(':disabled')) {
                        openCheckoutModal();
                    }
                }
            });

            // Handle payment method change
            $('input[name="payment_method"]').on('change', function () {
                // Remove active classes
                $('#payment_methods_selector label').removeClass('active');
                // Add active class to checked one
                $(this).next('label').addClass('active');

                if ($(this).val() !== 'Cash') {
                    $('#row_tunai_input').hide();
                    $('#row_kembalian').hide();
                    $('#cash_received').removeAttr('required');
                } else {
                    $('#row_tunai_input').show();
                    $('#row_kembalian').show();
                    $('#cash_received').attr('required', true);
                }
            });

            // Checkout submit
            $('#pos_checkout_form').on('submit', function (e) {
                e.preventDefault();

                // Validate cash received
                const total = getCartTotal();
                const paymentMethod = $('input[name="payment_method"]:checked').val();
                const cashReceived = parseInt($('#cash_received').val()) || 0;
                const discount = parseFloat($('#calc_discount').val()) || 0;

                if (paymentMethod === 'Cash' && cashReceived < total) {
                    Swal.fire({
                        text: 'Uang yang diterima kurang dari total belanja!',
                        icon: 'error',
                        buttonsStyling: false,
                        confirmButtonText: 'Ok, Mengerti',
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                    return;
                }

                const requestData = {
                    _token: '{{ csrf_token() }}',
                    cart: cart.map(item => ({
                        id: item.id,
                        qty: item.qty
                    })),
                    payment_method: paymentMethod,
                    discount: discount,
                    cash_received: cashReceived
                };

                const btnSubmit = $('#btn_process_payment');
                btnSubmit.attr('disabled', true).text('Memproses...');

                $.ajax({
                    url: '{{ route("pos.checkout") }}',
                    type: 'POST',
                    data: JSON.stringify(requestData),
                    contentType: 'application/json',
                    dataType: 'json',
                    success: function (response) {
                        btnSubmit.removeAttr('disabled').text('Selesaikan Transaksi (Enter)');
                        if (response.success) {
                            $('#kt_modal_checkout').modal('hide');
                            Swal.fire({
                                title: 'Transaksi Berhasil!',
                                text: 'Transaksi ' + response.invoice_number + ' berhasil diproses.',
                                icon: 'success',
                                showCancelButton: true,
                                buttonsStyling: false,
                                confirmButtonText: '<i class="bi bi-printer me-2 fs-5"></i> Cetak Struk',
                                cancelButtonText: 'Selesai',
                                customClass: {
                                    confirmButton: 'btn btn-primary me-3',
                                    cancelButton: 'btn btn-light'
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    showReceipt(response.transaction_id);
                                } else {
                                    clearCart();
                                    window.location.reload();
                                }
                            });
                        }
                    },
                    error: function (xhr) {
                        btnSubmit.removeAttr('disabled').text('Selesaikan Transaksi (Enter)');
                        let errMsg = 'Terjadi kesalahan saat memproses transaksi!';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            text: errMsg,
                            icon: 'error',
                            buttonsStyling: false,
                            confirmButtonText: 'Tutup',
                            customClass: {
                                confirmButton: 'btn btn-primary'
                            }
                        });
                    }
                });
            });
        });

        function filterProducts() {
            const search = $('#pos_search').val().toLowerCase();
            const categoryId = selectedCategoryId;

            $('.product-item').each(function () {
                const item = $(this);
                const id = item.data('id');
                const cat = item.data('category');
                const cardText = item.text().toLowerCase();

                let matchesSearch = cardText.includes(search);
                let matchesCategory = !categoryId || cat == categoryId;

                if (matchesSearch && matchesCategory) {
                    item.show();
                } else {
                    item.hide();
                }
            });
        }

        function addToCart(product) {
            if (product.stock <= 0) {
                Swal.fire({
                    text: 'Stok produk habis!',
                    icon: 'warning',
                    buttonsStyling: false,
                    confirmButtonText: 'Tutup',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    }
                });
                return;
            }

            const existing = cart.find(item => item.id === product.id);

            if (existing) {
                if (existing.qty + 1 > product.stock) {
                    Swal.fire({
                        text: 'Stok produk tidak mencukupi!',
                        icon: 'warning',
                        buttonsStyling: false,
                        confirmButtonText: 'Tutup',
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                    return;
                }
                existing.qty += 1;
            } else {
                cart.push({
                    ...product,
                    qty: 1
                });
            }

            renderCart();
        }

        function updateQty(id, change) {
            const item = cart.find(i => i.id === id);
            if (item) {
                const newQty = item.qty + change;
                if (newQty <= 0) {
                    cart = cart.filter(i => i.id !== id);
                } else if (newQty > item.stock) {
                    Swal.fire({
                        text: 'Stok tidak mencukupi!',
                        icon: 'warning',
                        buttonsStyling: false,
                        confirmButtonText: 'Tutup',
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                    return;
                } else {
                    item.qty = newQty;
                }
            }
            renderCart();
        }

        function removeCartItem(id) {
            cart = cart.filter(item => item.id !== id);
            renderCart();
        }

        function clearCart() {
            cart = [];
            renderCart();
        }

        function getCartSubtotal() {
            return cart.reduce((total, item) => total + (item.selling_price * item.qty), 0);
        }

        function getCartTotal() {
            const subtotal = getCartSubtotal();
            const discountPct = parseFloat($('#calc_discount').val()) || 0;
            const discountVal = subtotal * (discountPct / 100);
            const taxVal = (subtotal - discountVal) * taxRate;
            return Math.round(subtotal - discountVal + taxVal);
        }

        function calculateTotal() {
            const subtotal = getCartSubtotal();
            const discountPct = parseFloat($('#calc_discount').val()) || 0;

            if (discountPct < 0) $('#calc_discount').val(0);
            if (discountPct > 100) $('#calc_discount').val(100);

            const safeDiscountPct = Math.min(100, Math.max(0, discountPct));
            const discountVal = subtotal * (safeDiscountPct / 100);
            const taxVal = (subtotal - discountVal) * taxRate;
            const total = Math.round(subtotal - discountVal + taxVal);

            $('#calc_subtotal').text('Rp ' + formatRupiah(subtotal));
            $('#calc_tax').text('Rp ' + formatRupiah(Math.round(taxVal)));
            $('#calc_total').text('Rp ' + formatRupiah(total));
        }

        function renderCart() {
            const container = $('#cart_items_container');
            container.empty();

            if (cart.length === 0) {
                container.html(`
                                 <div class="d-flex flex-column align-items-center justify-content-center text-center h-100"
                                        id="cart_empty_state">
                                        <i class="bi bi-cart3 fs-1 text-gray-400 mb-3"></i>
                                        <span class="text-gray-500 fw-bold">Keranjang masih kosong</span>
                                    </div>
                            `);

                $('#cart_count_text').text('0 item terpilih');
                $('#btn_checkout').attr('disabled', true);
                calculateTotal();
                return;
            }

            $('#cart_empty_state').hide();
            $('#btn_checkout').removeAttr('disabled');

            let totalQty = 0;

            cart.forEach(item => {
                totalQty += item.qty;
                const itemHtml = `
                                                            <div class="d-flex align-items-center mb-5 border border-dashed border-gray-300 rounded p-3">
                                                                <div class="symbol symbol-50px me-3">
                                                                    ${item.image ? `<img src="/storage/${item.image}" alt="img" class="object-fit-cover rounded" />` : `<div class="symbol-label bg-light-primary text-primary fw-bolder">${item.name.substr(0, 1).toUpperCase()}</div>`}
                                                                </div>
                                                                <div class="flex-grow-1 min-w-0 me-2">
                                                                    <span class="text-gray-800 fw-bolder fs-6 text-wrap d-block">${item.name}</span>
                                                                    <span class="text-primary fw-bold fs-7">Rp ${formatRupiah(item.selling_price)}</span>
                                                                </div>
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <button type="button" class="btn btn-icon btn-sm btn-light-primary rounded-circle w-25px h-25px" onclick="updateQty(${item.id}, -1)">
                                                                        <i class="bi bi-dash fs-6"></i>
                                                                    </button>
                                                                    <span class="fw-bold fs-6 px-1 w-20px text-center">${item.qty}</span>
                                                                    <button type="button" class="btn btn-icon btn-sm btn-light-primary rounded-circle w-25px h-25px" onclick="updateQty(${item.id}, 1)">
                                                                        <i class="bi bi-plus fs-6"></i>
                                                                    </button>
                                                                    <button type="button" class="btn btn-icon btn-sm btn-light-danger rounded-circle w-25px h-25px ms-2" onclick="removeCartItem(${item.id})">
                                                                        <i class="bi bi-trash fs-7"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        `;
                container.append(itemHtml);
            });

            $('#cart_count_text').text(totalQty + ' item terpilih');
            calculateTotal();
        }

        function openCheckoutModal() {
            const total = getCartTotal();
            $('#modal_tagihan_text').text('Rp ' + formatRupiah(total));
            $('#cash_received').val('');
            $('#modal_kembalian_text').text('Rp 0');

            // Generate tombol quick cash sesuai total belanja
            updateQuickCashButtons(total);

            // Reset payment method radio button selection
            $('#pay_cash').prop('checked', true).trigger('change');

            $('#kt_modal_checkout').modal('show');
            setTimeout(() => {
                $('#cash_received').focus();
            }, 500);
        }

        function updateQuickCashButtons(total) {
            // Pecahan uang standar Rupiah
            const denominations = [10000, 20000, 50000, 100000, 150000, 200000, 500000, 1000000];

            // Tampilkan pecahan yang >= total DAN <= batas wajar
            // Batas: max(total * 3, 100.000) agar tombol tidak terlalu jauh dari total
            // Contoh: total 10k → batas 100k → tampil [10k, 20k, 50k, 100k]
            //         total 40k → batas 120k → tampil [50k, 100k]
            //         total 120k → batas 360k → tampil [150k, 200k]
            const batas = Math.max(total * 3, 100000);
            const filtered = denominations.filter(d => d >= total && d <= batas);

            // Format label (10000 → 10k, 150000 → 150k, 1000000 → 1jt)
            function formatLabel(amount) {
                if (amount >= 1000000) return (amount / 1000000) + 'jt';
                return (amount / 1000) + 'k';
            }

            // Hapus tombol quick cash lama, sisakan tombol Uang Pas
            $('#quick_cash_buttons .btn-quick-cash').remove();

            // Sisipkan tombol baru sebelum Uang Pas
            filtered.forEach(function (amount) {
                $('<button type="button" class="btn btn-sm btn-light-primary btn-quick-cash"></button>')
                    .attr('data-amount', amount)
                    .text(formatLabel(amount))
                    .insertBefore('#btn_exact_amount');
            });
        }

        function calculateChange() {
            const total = getCartTotal();
            const cash = parseInt($('#cash_received').val()) || 0;
            const change = cash - total;

            if (change >= 0) {
                $('#modal_kembalian_text').text('Rp ' + formatRupiah(change));
            } else {
                $('#modal_kembalian_text').text('Rp 0');
            }
        }

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }

        function showReceipt(id) {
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
        }

        // Print receipt via separate small window (konsisten dgn halaman Transaksi)
        $(document).on('click', '#btn_print_receipt_pos', function () {
            var printContent = document.getElementById('printable_receipt_area').innerHTML;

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

            var printWindow = window.open('', 'CetakStruk', 'width=420,height=650,left=100,top=100');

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

            printWindow.onload = function () {
                printWindow.focus();
                printWindow.print();
            };
            printWindow.onafterprint = function () {
                printWindow.close();
            };

            setTimeout(function () {
                if (printWindow && !printWindow.closed) {
                    printWindow.focus();
                    printWindow.print();
                }
            }, 500);
        });

        $(document).on('click', '.btn_close_detail_modal', function () {
            clearCart();
            $('#kt_transaction_detail_modal').modal('hide');
            window.location.reload();
        });
    </script>
@endpush