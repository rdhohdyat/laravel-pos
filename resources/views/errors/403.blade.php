<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>403 - Akses Ditolak | POS System</title>

    <meta name="description" content="Anda tidak memiliki hak akses untuk halaman ini." />

    <link rel="shortcut icon" href="{{ asset('assets/media/logos/logo-demo9.svg') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />

    <style>
        .error-number {
            font-size: 130px;
            font-weight: 900;
            line-height: 1;
            background: linear-gradient(135deg, #f1416c 0%, #d90429 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -4px;
        }

        .error-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        }

        .btn-home {
            border-radius: 10px;
            padding: 14px 36px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(241, 65, 108, 0.35);
        }

        .btn-back {
            border-radius: 10px;
            padding: 14px 36px;
            font-weight: 600;
            font-size: 15px;
        }

        .floating-icon {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }
    </style>
</head>

<body id="kt_body" class="bg-body">
    <div class="d-flex flex-column flex-root min-vh-100">
        <div class="d-flex flex-column flex-column-fluid bgi-position-y-bottom position-x-center bgi-no-repeat bgi-size-contain bgi-attachment-fixed"
            style="background-image: url('{{ asset('assets/media/illustrations/sigma-1/14.png') }}')">

            <div class="d-flex flex-center flex-column flex-column-fluid p-10 pb-lg-20">

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="mb-10">
                    <img alt="Logo POS System" src="{{ asset('assets/media/logos/logo-demo9.svg') }}" class="h-45px" />
                </a>

                {{-- Card --}}
                <div class="w-lg-600px bg-body rounded p-10 p-lg-15 mx-auto error-card">
                    <div class="text-center">

                        {{-- 403 Number --}}
                        <div class="error-number mb-3">403</div>

                        {{-- Title --}}
                        <h1 class="fw-bolder fs-2hx text-gray-900 mb-4">Akses Ditolak</h1>

                        {{-- Description --}}
                        <div class="fw-semibold fs-6 text-gray-500 mb-8">
                            Maaf, Anda tidak memiliki izin/hak akses untuk masuk ke halaman ini.<br />
                            Silakan kembali atau hubungi Administrator jika ini merupakan kesalahan.
                        </div>

                        {{-- URL yang coba diakses --}}
                        <div class="d-inline-block bg-light-danger rounded px-6 py-3 mb-10">
                            <span class="text-danger fw-bold fs-7">
                                <span class="svg-icon svg-icon-3 svg-icon-danger me-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                                        <rect x="11" y="14" width="2" height="2" rx="1" fill="currentColor"/>
                                        <rect x="11" y="8" width="2" height="4" rx="1" fill="currentColor"/>
                                    </svg>
                                </span>
                                {{ request()->getRequestUri() }}
                            </span>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-flex flex-center gap-4 flex-wrap">
                            <button onclick="history.back()" class="btn btn-light btn-back">
                                <span class="svg-icon svg-icon-3 me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M9.60001 11H21C21.6 11 22 11.4 22 12C22 12.6 21.6 13 21 13H9.60001V11Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M9.6 20L3.6 14C3 13.4 3 12.6 3.6 12L9.6 6V20Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                Kembali
                            </button>

                            <a href="{{ url('/') }}" class="btn btn-primary btn-home">
                                <span class="svg-icon svg-icon-3 me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M11.2657 11.4343L15.45 7.25C15.8642 6.83579 15.8642 6.16421 15.45 5.75C15.0358 5.33579 14.3642 5.33579 13.95 5.75L8.40002 11.3C8.01002 11.69 8.01002 12.32 8.40002 12.71L13.95 18.25C14.3642 18.6642 15.0358 18.6642 15.45 18.25C15.8642 17.8358 15.8642 17.1642 15.45 16.75L11.2657 12.5657C10.9533 12.2533 10.9533 11.7467 11.2657 11.4343Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                Ke Dashboard
                            </a>
                        </div>

                    </div>
                </div>

                {{-- Footer --}}
                <div class="d-flex align-items-center fw-semibold fs-7 text-gray-400 mt-8 gap-3">
                    <span>© {{ date('Y') }} POS System</span>
                    <span class="text-gray-300">|</span>
                    <a href="{{ url('/') }}" class="text-gray-400 text-hover-primary">Dashboard</a>
                    <span class="text-gray-300">|</span>
                    <a href="{{ url('/pos') }}" class="text-gray-400 text-hover-primary">POS Kasir</a>
                </div>

            </div>
        </div>
    </div>

    <script>var hostUrl = "{{ asset('assets') }}/";</script>
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
</body>

</html>
