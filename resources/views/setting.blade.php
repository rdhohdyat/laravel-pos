@extends('layouts.app')

@section('page-title')
    Pengaturan
@endsection

@section('page-subtitle')
    Kelola konfigurasi bisnis dan sistem POS Anda
@endsection

@push('styles')
<style>
    .setting-section-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .toggle-switch-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f9f9f9;
        border-radius: 10px;
        padding: 14px 18px;
        border: 1px solid #ebebeb;
    }
    .toggle-switch-wrapper:hover { background: #f1faff; border-color: #009ef7; }
    .form-check-input[type="checkbox"] { cursor: pointer; }

    .logo-preview-wrap {
        position: relative;
        width: 120px;
        height: 120px;
        border-radius: 16px;
        overflow: hidden;
        border: 2px dashed #d0d5dd;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .2s;
    }
    .logo-preview-wrap:hover { border-color: #009ef7; background: #f1faff; }
    .logo-preview-wrap img { width: 100%; height: 100%; object-fit: contain; }
    .logo-placeholder { text-align: center; color: #a1a5b7; }

    .section-divider {
        border: none;
        border-top: 1px dashed #e4e6ef;
        margin: 24px 0;
    }
</style>
@endpush

@section('content')

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center p-5 mb-8">
            <i class="bi bi-check-circle-fill text-success me-4 fs-2"></i>
            <div>
                <h5 class="mb-0">Berhasil!</h5>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger d-flex align-items-center p-5 mb-8">
            <i class="bi bi-exclamation-triangle-fill text-danger me-4 fs-2"></i>
            <div>
                <h5 class="mb-1">Ada kesalahan:</h5>
                <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            </div>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('setting.update') }}" method="POST" enctype="multipart/form-data" id="setting_form">
            @csrf

            <div class="card-header border-0 pt-6">
                <div class="d-flex align-items-center gap-4">
                    <div>
                        <h3 class="card-title mb-0">Konfigurasi Sistem & Toko</h3>
                        <span class="text-muted fs-6">Sesuaikan data identitas toko dan pengaturan pajak</span>
                    </div>
                </div>
            </div>

            <div class="card-body pt-4">
                {{-- Logo --}}
                <div class="mb-8">
                    <label class="fs-6 fw-bold mb-4 d-block">Logo Toko</label>
                    <div class="d-flex align-items-center gap-6">
                        <div class="logo-preview-wrap" id="logo_preview_wrap" onclick="document.getElementById('store_logo_input').click()">
                            @if($setting->store_logo)
                                <img src="{{ asset($setting->store_logo) }}" id="logo_img_preview" alt="Logo" />
                            @else
                                <div class="logo-placeholder" id="logo_placeholder">
                                    <i class="bi bi-image fs-1 mb-2 d-block"></i>
                                    <span class="fs-8">Klik untuk upload</span>
                                </div>
                                <img src="" id="logo_img_preview" alt="Logo" style="display:none;" />
                            @endif
                        </div>
                        <div>
                            <input type="file" id="store_logo_input" name="store_logo" accept="image/*" class="d-none" />
                            <input type="hidden" name="remove_logo" id="remove_logo_input" value="0" />
                            <button type="button" class="btn btn-light-primary btn-sm mb-2 w-100" onclick="document.getElementById('store_logo_input').click()">
                                <i class="bi bi-upload me-1"></i> Upload Logo
                            </button>
                            @if($setting->store_logo)
                            <button type="button" class="btn btn-light-danger btn-sm w-100" id="remove_logo_btn">
                                <i class="bi bi-trash me-1"></i> Hapus Logo
                            </button>
                            @endif
                            <div class="text-muted fs-8 mt-2">PNG, JPG, WEBP. Maks. 2MB</div>
                        </div>
                    </div>
                </div>

                <hr class="section-divider">

                {{-- Informasi Toko --}}
                <div class="row g-5 mb-8">
                    <div class="col-md-6">
                        <label class="required fs-6 fw-bold mb-2">Nama Toko</label>
                        <input type="text" name="store_name" class="form-control form-control-solid"
                            value="{{ old('store_name', $setting->store_name) }}" required
                            placeholder="Contoh: SIPPOS" />
                    </div>
                    <div class="col-md-6">
                        <label class="required fs-6 fw-bold mb-2">Nomor Telepon</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-telephone"></i></span>
                            <input type="text" name="phone_number" class="form-control form-control-solid"
                                value="{{ old('phone_number', $setting->phone_number) }}" required
                                placeholder="08xxxxxxxxxx" />
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="required fs-6 fw-bold mb-2">Alamat Toko</label>
                        <textarea name="store_address" class="form-control form-control-solid" rows="3"
                            placeholder="Jl. Contoh No. 1, Kota...">{{ old('store_address', $setting->store_address) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="fs-6 fw-bold mb-2">Catatan Footer Struk <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea name="receipt_footer" class="form-control form-control-solid" rows="2"
                            placeholder="Terima kasih telah berkunjung!">{{ old('receipt_footer', $setting->receipt_footer) }}</textarea>
                        <div class="text-muted fs-8 mt-1">Teks ini akan muncul di bagian bawah struk transaksi.</div>
                    </div>
                </div>

                <hr class="section-divider">

                {{-- Pajak --}}
                <div class="toggle-switch-wrapper mb-6">
                    <div>
                        <div class="fw-bold text-gray-800 fs-6 mb-1">Aktifkan Pajak</div>
                        <div class="text-muted fs-7">Pajak akan dihitung otomatis pada setiap transaksi</div>
                    </div>
                    <div class="form-check form-switch ms-4">
                        <input class="form-check-input w-45px h-25px" type="checkbox"
                            name="tax_enabled" id="tax_enabled"
                            {{ $setting->tax_enabled ? 'checked' : '' }}
                            onchange="toggleSection('tax_detail', this.checked)" />
                    </div>
                </div>

                <div id="tax_detail" class="{{ $setting->tax_enabled ? '' : 'd-none' }} bg-light rounded-2 p-6">
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label class="required fs-6 fw-bold mb-2">Nama Pajak</label>
                            <input type="text" name="tax_name" class="form-control form-control-solid"
                                value="{{ old('tax_name', $setting->tax_name) }}"
                                placeholder="PPN" required />
                        </div>
                        <div class="col-md-6">
                            <label class="required fs-6 fw-bold mb-2">Persentase Pajak (%)</label>
                            <div class="input-group">
                                <input type="number" name="tax_percentage" class="form-control form-control-solid"
                                    value="{{ old('tax_percentage', $setting->tax_percentage) }}"
                                    min="0" max="100" step="0.01" placeholder="11" required />
                                <span class="input-group-text bg-light border-0 fw-bold">%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end border-0 pt-0 pb-6 pe-6">
                <button type="submit" class="btn btn-primary px-8">
                    <i class="bi bi-floppy me-2"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
<script>
    // Toggle collapsible section ketika switch diubah
    function toggleSection(sectionId, isChecked) {
        const el = document.getElementById(sectionId);
        if (isChecked) {
            el.classList.remove('d-none');
        } else {
            el.classList.add('d-none');
        }
    }

    // Preview logo saat file dipilih
    document.getElementById('store_logo_input').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.getElementById('logo_img_preview');
            const placeholder = document.getElementById('logo_placeholder');
            img.src = e.target.result;
            img.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
            document.getElementById('remove_logo_input').value = '0';
        };
        reader.readAsDataURL(file);
    });

    // Hapus logo
    const removeBtn = document.getElementById('remove_logo_btn');
    if (removeBtn) {
        removeBtn.addEventListener('click', function () {
            document.getElementById('remove_logo_input').value = '1';
            const img = document.getElementById('logo_img_preview');
            img.src = '';
            img.style.display = 'none';
            document.getElementById('store_logo_input').value = '';
            // Tampilkan placeholder
            const wrap = document.getElementById('logo_preview_wrap');
            let ph = document.getElementById('logo_placeholder');
            if (!ph) {
                ph = document.createElement('div');
                ph.id = 'logo_placeholder';
                ph.className = 'logo-placeholder';
                ph.innerHTML = '<i class="bi bi-image fs-1 mb-2 d-block"></i><span class="fs-8">Klik untuk upload</span>';
                wrap.insertBefore(ph, img);
            }
            ph.style.display = 'block';
            this.style.display = 'none';
        });
    }
</script>
@endpush