<!DOCTYPE html>
<html lang="en">

<head>
	<base href="">
	<title>@yield('title', 'POS System')</title>

	<meta name="description"
		content="Sistem Point of Sale (POS) modern untuk mengelola transaksi penjualan, produk, stok, laporan, dan aktivitas kasir secara mudah dan efisien." />

	<meta name="keywords"
		content="POS System, Point of Sale, Kasir Digital, Sistem Kasir, Manajemen Penjualan, Inventori Produk, Laporan Penjualan, Aplikasi Kasir" />

	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta charset="utf-8" />

	<meta property="og:locale" content="id_ID" />
	<meta property="og:type" content="website" />
	<meta property="og:title" content="POS System - Sistem Kasir dan Manajemen Penjualan" />
	<meta property="og:description"
		content="Kelola transaksi, produk, stok, dan laporan penjualan dengan sistem POS yang cepat, mudah, dan terintegrasi." />
	<meta property="og:url" content="{{ url('/') }}" />
	<meta property="og:site_name" content="POS System" />

	<link rel="canonical" href="{{ url('/') }}" />
	<link rel="shortcut icon" href="{{ asset('assets/media/logos/logo-demo9.svg') }}" />

	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
	<link href="{{ asset('assets/plugins/custom/leaflet/leaflet.bundle.css') }}" rel="stylesheet" type="text/css" />
	<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
	<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
	<style>
		.no-scroll::-webkit-scrollbar {
			display: none;
		}

		</style>
	@stack('styles')
</head>

<body id="kt_body" class="no-scroll header-fixed header-tablet-and-mobile-fixed aside-fixed aside-secondary-disabled">
	<div class="d-flex flex-column flex-root">
		<div class="page d-flex flex-row flex-column-fluid">
			<div id="kt_aside" class="aside" data-kt-drawer="true" data-kt-drawer-name="aside"
				data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
				data-kt-drawer-width="auto" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_toggle">
				<div class="aside-logo flex-column-auto pt-10 pt-lg-20" id="kt_aside_logo">
					<a href="/">
						<img alt="Logo" src="{{ asset('assets/media/logos/logo-demo9.svg') }}" class="h-40px" />
					</a>
				</div>
				<div class="aside-menu flex-column-fluid pt-0 pb-5 py-lg-5" id="kt_aside_menu">
					<div id="kt_aside_menu_wrapper" class="w-100 hover-scroll-overlay-y scroll-ps d-flex"
						data-kt-scroll="true" data-kt-scroll-height="auto"
						data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer"
						data-kt-scroll-wrappers="#kt_aside, #kt_aside_menu" data-kt-scroll-offset="0">
						<div id="kt_aside_menu"
							class="menu menu-column menu-title-gray-600 menu-state-primary menu-state-icon-primary menu-state-bullet-primary menu-icon-gray-400 menu-arrow-gray-400 fw-bold fs-6"
							data-kt-menu="true">
							<div class="menu-item py-3">
								<a class="menu-link {{ request()->is('/') ? 'active' : '' }}" href="/" title="Dashboard"
									data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click"
									data-bs-placement="right">
									<span class="menu-icon">
										<span class="svg-icon svg-icon-2x">
											<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
												viewBox="0 0 24 24" fill="none">
												<rect x="2" y="2" width="9" height="9" rx="2" fill="black" />
												<rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2"
													fill="black" />
												<rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2"
													fill="black" />
												<rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2"
													fill="black" />
											</svg>
										</span>
									</span>
								</a>
							</div>
							@if(auth()->user()->role === 'admin')
								<div data-kt-menu-trigger="hover" data-kt-menu-placement="right-start"
									class="menu-item py-3 {{ request()->is('products') || request()->is('category') || request()->is('users') ? 'here show' : '' }}">
									<span
										class="menu-link {{ request()->is('products') || request()->is('category') || request()->is('users') ? 'active' : '' }}"
										data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
										<span class="menu-icon">
											<span class="svg-icon svg-icon-muted svg-icon-2x"><svg
													xmlns="http://www.w3.org/2000/svg" width="24" height="24"
													viewBox="0 0 24 24" fill="none">
													<path opacity="0.3"
														d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z"
														fill="black" />
													<path
														d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z"
														fill="black" />
												</svg></span>
										</span>
									</span>
									<div class="menu-sub menu-sub-dropdown w-225px px-1 py-4">
										<div class="menu-item">
											<div class="menu-content">
												<span class="menu-section fs-5 fw-bolder ps-1 py-1">Master Data</span>
											</div>
										</div>
										<div class="menu-item menu-accordion">
											<a href="/products"
												class="menu-link {{ request()->is('products') ? 'active' : '' }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
												<span class="menu-title">Produk</span>
											</a>
											<a href="/category"
												class="menu-link {{ request()->is('category') ? 'active' : '' }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
												<span class="menu-title">Kategori</span>
											</a>
											<a href="{{ route('users.index') }}"
												class="menu-link {{ request()->is('users') ? 'active' : '' }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
												<span class="menu-title">Pengguna</span>
											</a>
										</div>
									</div>
								</div>
							@endif
							<div class="menu-item py-3">
								<a href="/pos" class="menu-link {{ request()->is('pos') ? 'active' : '' }}"
									title="POS Kasir" data-bs-toggle="tooltip" data-bs-trigger="hover"
									data-bs-dismiss="click" data-bs-placement="right">
									<span class="menu-icon">
										<span class="svg-icon svg-icon-muted svg-icon-2x"><svg
												xmlns="http://www.w3.org/2000/svg" width="24" height="24"
												viewBox="0 0 24 24" fill="none">
												<path
													d="M21 10H13V11C13 11.6 12.6 12 12 12C11.4 12 11 11.6 11 11V10H3C2.4 10 2 10.4 2 11V13H22V11C22 10.4 21.6 10 21 10Z"
													fill="black" />
												<path opacity="0.3"
													d="M12 12C11.4 12 11 11.6 11 11V3C11 2.4 11.4 2 12 2C12.6 2 13 2.4 13 3V11C13 11.6 12.6 12 12 12Z"
													fill="black" />
												<path opacity="0.3"
													d="M18.1 21H5.9C5.4 21 4.9 20.6 4.8 20.1L3 13H21L19.2 20.1C19.1 20.6 18.6 21 18.1 21ZM13 18V15C13 14.4 12.6 14 12 14C11.4 14 11 14.4 11 15V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18ZM17 18V15C17 14.4 16.6 14 16 14C15.4 14 15 14.4 15 15V18C15 18.6 15.4 19 16 19C16.6 19 17 18.6 17 18ZM9 18V15C9 14.4 8.6 14 8 14C7.4 14 7 14.4 7 15V18C7 18.6 7.4 19 8 19C8.6 19 9 18.6 9 18Z"
													fill="black" />
											</svg></span>
									</span>
								</a>
							</div>
							<div class="menu-item py-3">
								<a href="/transaction"
									class="menu-link {{ request()->is('transaction') ? 'active' : '' }}"
									title="Transaksi" data-bs-toggle="tooltip" data-bs-trigger="hover"
									data-bs-dismiss="click" data-bs-placement="right">
									<span class="menu-icon">
										<span class="svg-icon svg-icon-2x">
											<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
												viewBox="0 0 24 24" fill="none">
												<path opacity="0.3"
													d="M6 2H18C18.6 2 19 2.4 19 3V22L16.5 20L14 22L11.5 20L9 22L6.5 20L4 22V3C4 2.4 4.4 2 5 2H6Z"
													fill="black" />
												<rect x="7" y="6" width="10" height="1.5" fill="black" />
												<rect x="7" y="10" width="10" height="1.5" fill="black" />
												<rect x="7" y="14" width="6" height="1.5" fill="black" />
											</svg>
										</span>
									</span>
								</a>
							</div>
							@if(auth()->user()->role === 'admin')
								<div class="menu-item py-3">
									<a href="/setting" class="menu-link {{ request()->is('setting') ? 'active' : '' }}"
										title="Pengaturan" data-bs-toggle="tooltip" data-bs-trigger="hover"
										data-bs-dismiss="click" data-bs-placement="right">
										<span class="menu-icon">
											<span class="svg-icon svg-icon-2x">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
													viewBox="0 0 24 24" fill="none">
													<path opacity="0.3"
														d="M22.1 11.5V12.6C22.1 13.2 21.7 13.6 21.2 13.7L19.9 13.9C19.7 14.7 19.4 15.5 18.9 16.2L19.7 17.2999C20 17.6999 20 18.3999 19.6 18.7999L18.8 19.6C18.4 20 17.8 20 17.3 19.7L16.2 18.9C15.5 19.3 14.7 19.7 13.9 19.9L13.7 21.2C13.6 21.7 13.1 22.1 12.6 22.1H11.5C10.9 22.1 10.5 21.7 10.4 21.2L10.2 19.9C9.4 19.7 8.6 19.4 7.9 18.9L6.8 19.7C6.4 20 5.7 20 5.3 19.6L4.5 18.7999C4.1 18.3999 4.1 17.7999 4.4 17.2999L5.2 16.2C4.8 15.5 4.4 14.7 4.2 13.9L2.9 13.7C2.4 13.6 2 13.1 2 12.6V11.5C2 10.9 2.4 10.5 2.9 10.4L4.2 10.2C4.4 9.39995 4.7 8.60002 5.2 7.90002L4.4 6.79993C4.1 6.39993 4.1 5.69993 4.5 5.29993L5.3 4.5C5.7 4.1 6.3 4.10002 6.8 4.40002L7.9 5.19995C8.6 4.79995 9.4 4.39995 10.2 4.19995L10.4 2.90002C10.5 2.40002 11 2 11.5 2H12.6C13.2 2 13.6 2.40002 13.7 2.90002L13.9 4.19995C14.7 4.39995 15.5 4.69995 16.2 5.19995L17.3 4.40002C17.7 4.10002 18.4 4.1 18.8 4.5L19.6 5.29993C20 5.69993 20 6.29993 19.7 6.79993L18.9 7.90002C19.3 8.60002 19.7 9.39995 19.9 10.2L21.2 10.4C21.7 10.5 22.1 11 22.1 11.5ZM12.1 8.59998C10.2 8.59998 8.6 10.2 8.6 12.1C8.6 14 10.2 15.6 12.1 15.6C14 15.6 15.6 14 15.6 12.1C15.6 10.2 14 8.59998 12.1 8.59998Z"
														fill="black" />
													<path
														d="M17.1 12.1C17.1 14.9 14.9 17.1 12.1 17.1C9.30001 17.1 7.10001 14.9 7.10001 12.1C7.10001 9.29998 9.30001 7.09998 12.1 7.09998C14.9 7.09998 17.1 9.29998 17.1 12.1ZM12.1 10.1C11 10.1 10.1 11 10.1 12.1C10.1 13.2 11 14.1 12.1 14.1C13.2 14.1 14.1 13.2 14.1 12.1C14.1 11 13.2 10.1 12.1 10.1Z"
														fill="black" />
												</svg>
											</span>
										</span>
									</a>
								</div>
							@endif
						</div>
					</div>
				</div>
				<div class="aside-footer flex-column-auto pb-5 pb-lg-10" id="kt_aside_footer">
					<div class="d-flex flex-center w-100 scroll-px " data-bs-toggle="tooltip" data-bs-placement="right"
						data-bs-dismiss="click" title="Keluar">
						{{-- Logout form (POST required by Laravel) --}}
						<form id="kt_logout_form" action="{{ route('logout') }}" method="POST" class="d-none">
							@csrf
						</form>
						<button type="button" class="btn btn-custom kt_logout_btn">
							<span class="svg-icon svg-icon-2x">
								<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
									fill="none">
									<rect opacity="0.3" width="12" height="2" rx="1"
										transform="matrix(-1 0 0 1 15.5 11)" fill="black" />
									<path
										d="M13.6313 11.6927L11.8756 10.2297C11.4054 9.83785 11.3732 9.12683 11.806 8.69401C12.1957 8.3043 12.8216 8.28591 13.2336 8.65206L16.1592 11.2526C16.6067 11.6504 16.6067 12.3496 16.1592 12.7474L13.2336 15.3479C12.8216 15.7141 12.1957 15.6957 11.806 15.306C11.3732 14.8732 11.4054 14.1621 11.8756 13.7703L13.6313 12.3073C13.8232 12.1474 13.8232 11.8526 13.6313 11.6927Z"
										fill="black" />
									<path
										d="M8 5V6C8 6.55228 8.44772 7 9 7C9.55228 7 10 6.55228 10 6C10 5.44772 10.4477 5 11 5H18C18.5523 5 19 5.44772 19 6V18C19 18.5523 18.5523 19 18 19H11C10.4477 19 10 18.5523 10 18C10 17.4477 9.55228 17 9 17C8.44772 17 8 17.4477 8 18V19C8 20.1046 8.89543 21 10 21H19C20.1046 21 21 20.1046 21 19V5C21 3.89543 20.1046 3 19 3H10C8.89543 3 8 3.89543 8 5Z"
										fill="#C4C4C4" />
								</svg>
							</span>
						</button>
					</div>
				</div>
			</div>
			<div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
				<div class="header-mobile py-3">
					<div class="container d-flex flex-stack">
						<div class="d-flex align-items-center grow flex-lg-grow-0">
							<a href="/">
								<img alt="Logo" src="{{ asset('assets/media/logos/logo-demo9.svg') }}" class="h-35px" />
							</a>
						</div>
						<button class="btn btn-icon btn-active-color-primary" id="kt_aside_toggle">
							<span class="svg-icon svg-icon-2x me-n1">
								<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
									fill="none">
									<path
										d="M21 7H3C2.4 7 2 6.6 2 6V4C2 3.4 2.4 3 3 3H21C21.6 3 22 3.4 22 4V6C22 6.6 21.6 7 21 7Z"
										fill="black" />
									<path opacity="0.3"
										d="M21 14H3C2.4 14 2 13.6 2 13V11C2 10.4 2.4 10 3 10H21C21.6 10 22 10.4 22 11V13C22 13.6 21.6 14 21 14ZM22 20V18C22 17.4 21.6 17 21 17H3C2.4 17 2 17.4 2 18V20C2 20.6 2.4 21 3 21H21C21.6 21 22 20.6 22 20Z"
										fill="black" />
								</svg>
							</span>
						</button>
					</div>
				</div>
				<div id="kt_header" class="header py-6 py-lg-0" data-kt-sticky="true" data-kt-sticky-name="header"
					data-kt-sticky-offset="{lg: '300px'}">
					<div class="header-container container-xxl">
						<div
							class="page-title d-flex flex-column align-items-start justify-content-center flex-wrap me-lg-20 py-3 py-lg-0 me-3">
							<h1 class="d-flex flex-column text-dark fw-bolder my-1">
								<span class="text-white fs-1">@yield('page-title', 'Dashboard')</span>
								<small class="text-gray-600 fs-6 fw-normal pt-2">@yield('page-subtitle')</small>
							</h1>
						</div>
						<div class="d-flex align-items-center flex-wrap">
							<div class="header-search py-3 py-lg-0">
								<div id="kt_header_search" class="d-flex align-items-center"
									data-kt-search-keypress="true" data-kt-search-min-length="2"
									data-kt-search-enter="enter" data-kt-search-layout="menu"
									data-kt-menu-trigger="auto" data-kt-menu-permanent="true"
									data-kt-menu-placement="bottom-start" data-kt-menu-flip="bottom">
									<form data-kt-search-element="form" class="w-100 position-relative me-3"
										autocomplete="off">
										<input type="hidden" />
										<span
											class="svg-icon svg-icon-2 search-icon position-absolute top-50 translate-middle-y ms-4">
											<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
												viewBox="0 0 24 24" fill="none">
												<path
													d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z"
													fill="black" />
												<path opacity="0.3"
													d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z"
													fill="black" />
											</svg>
										</span>
										<input type="text" class="form-control custom-form-control ps-13" name="search"
											value="" placeholder="Pencarian..." data-kt-search-element="input" />
										<span class="position-absolute top-50 end-0 translate-middle-y lh-0 d-none me-5"
											data-kt-search-element="spinner">
											<span
												class="spinner-border h-15px w-15px align-middle text-gray-400"></span>
										</span>
										<span
											class="btn btn-flush btn-active-color-primary position-absolute top-50 end-0 translate-middle-y lh-0 d-none me-4"
											data-kt-search-element="clear">
											<span class="svg-icon svg-icon-2 svg-icon-lg-1 me-0">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
													viewBox="0 0 24 24" fill="none">
													<rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
														transform="rotate(-45 6 17.3137)" fill="black" />
													<rect x="7.41422" y="6" width="16" height="2" rx="1"
														transform="rotate(45 7.41422 6)" fill="black" />
												</svg>
											</span>
										</span>
									</form>
									<div data-kt-search-element="content"
										class="menu menu-sub menu-sub-dropdown w-300px w-md-350px py-7 px-7 overflow-hidden">
										<div data-kt-search-element="wrapper">
											<div data-kt-search-element="results" class="d-none">
												<div class="scroll-y mh-200px mh-lg-350px">
												</div>
											</div>
											<div data-kt-search-element="main">
												<div class="d-flex flex-stack fw-bold mb-5">
													<span class="text-muted fs-6 me-2">Recently Searched</span>
												</div>
												<div class="scroll-y mh-200px mh-lg-325px">
													<div class="d-flex align-items-center mb-5">
														<div class="symbol symbol-40px me-4">
															<span class="symbol-label bg-light">
																<span class="svg-icon svg-icon-2 svg-icon-primary">
																	<svg xmlns="http://www.w3.org/2000/svg" width="24"
																		height="24" viewBox="0 0 24 24" fill="none">
																		<path
																			d="M2 16C2 16.6 2.4 17 3 17H21C21.6 17 22 16.6 22 16V15H2V16Z"
																			fill="black" />
																		<path opacity="0.3"
																			d="M21 3H3C2.4 3 2 3.4 2 4V15H22V4C22 3.4 21.6 3 21 3Z"
																			fill="black" />
																		<path opacity="0.3" d="M15 17H9V20H15V17Z"
																			fill="black" />
																	</svg>
																</span>
															</span>
														</div>
														<div class="d-flex flex-column">
															<a href="#"
																class="fs-6 text-gray-800 text-hover-primary fw-bold">BoomApp
																by Keenthemes</a>
															<span class="fs-7 text-muted fw-bold">#45789</span>
														</div>
													</div>
												</div>
											</div>
											<div data-kt-search-element="empty" class="text-center d-none">
												<div class="pt-10 pb-10">
													<span class="svg-icon svg-icon-4x opacity-50">
														<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
															viewBox="0 0 24 24" fill="none">
															<path opacity="0.3"
																d="M14 2H6C4.89543 2 4 2.89543 4 4V20C4 21.1046 4.89543 22 6 22H18C19.1046 22 20 21.1046 20 20V8L14 2Z"
																fill="black" />
															<path d="M20 8L14 2V6C14 7.10457 14.8954 8 16 8H20Z"
																fill="black" />
															<rect x="13.6993" y="13.6656" width="4.42828"
																height="1.73089" rx="0.865447"
																transform="rotate(45 13.6993 13.6656)" fill="black" />
															<path
																d="M15 12C15 14.2 13.2 16 11 16C8.8 16 7 14.2 7 12C7 9.8 8.8 8 11 8C13.2 8 15 9.8 15 12ZM11 9.6C9.68 9.6 8.6 10.68 8.6 12C8.6 13.32 9.68 14.4 11 14.4C12.32 14.4 13.4 13.32 13.4 12C13.4 10.68 12.32 9.6 11 9.6Z"
																fill="black" />
														</svg>
													</span>
												</div>
												<div class="pb-15 fw-bold">
													<h3 class="text-gray-600 fs-5 mb-2">No result found</h3>
													<div class="text-muted fs-7">Please try again with a different query
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="d-flex align-items-center py-3 py-lg-0">
								<div class="me-3">
									<a href="#"
										class="btn btn-icon btn-custom btn-active-color-primary position-relative"
										data-kt-menu-trigger="click" data-kt-menu-attach="parent"
										data-kt-menu-placement="bottom-end">
										<span class="svg-icon svg-icon-1 svg-icon-white">
											<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
												viewBox="0 0 24 24" fill="none">
												<path opacity="0.3"
													d="M12 22C13.6569 22 15 20.6569 15 19C15 17.3431 13.6569 16 12 16C10.3431 16 9 17.3431 9 19C9 20.6569 10.3431 22 12 22Z"
													fill="black" />
												<path
													d="M19 15V18C19 18.6 18.6 19 18 19H6C5.4 19 5 18.6 5 18V15C6.1 15 7 14.1 7 13V10C7 7.6 8.7 5.6 11 5.1V3C11 2.4 11.4 2 12 2C12.6 2 13 2.4 13 3V5.1C15.3 5.6 17 7.6 17 10V13C17 14.1 17.9 15 19 15ZM11 10C11 9.4 11.4 9 12 9C12.6 9 13 8.6 13 8C13 7.4 12.6 7 12 7C10.3 7 9 8.3 9 10C9 10.6 9.4 11 10 11C10.6 11 11 10.6 11 10Z"
													fill="black" />
											</svg>
										</span>
										<span
											class="bullet bullet-dot bg-success h-6px w-6px position-absolute translate-middle top-0 start-100 animation-blink"></span>
									</a>
									<div class="menu menu-sub menu-sub-dropdown menu-column w-350px w-lg-375px"
										data-kt-menu="true">

										<!-- Header -->
										<div class="d-flex flex-column bgi-no-repeat rounded-top"
											style="background-image:url('assets/media/misc/pattern-1.jpg')">
											<h3 class="text-white fw-bold px-9 mt-10 mb-6">
												Notifications
											</h3>
										</div>

										<!-- Empty State -->
										<div
											class="d-flex flex-column justify-content-center align-items-center py-15 px-10">
											<span class="svg-icon svg-icon-3x  mb-5">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
													viewBox="0 0 24 24" fill="none">
													<path opacity="0.3"
														d="M19 17H5L6.4 15.6C6.8 15.2 7 14.7 7 14.2V10C7 7.2 8.9 4.8 11.5 4.1V3C11.5 2.2 12.2 1.5 13 1.5C13.8 1.5 14.5 2.2 14.5 3V4.1C17.1 4.8 19 7.2 19 10V14.2C19 14.7 19.2 15.2 19.6 15.6L21 17H19Z"
														fill="black" />
													<path
														d="M10.5 19C10.8 20.2 11.8 21 13 21C14.2 21 15.2 20.2 15.5 19H10.5Z"
														fill="black" />
												</svg>
											</span>

											<div class="fs-5 fw-bold text-gray-700 mb-1">
												Tidak ada notifikasi
											</div>

											<div class="fs-7 text-gray-500 text-center">
												Semua notifikasi akan muncul di sini.
											</div>
										</div>

									</div>
								</div>

								<!-- THEME TOGGLE (Moon/Sun) -->
								<div class="me-3">
									<a href="#" id="themeToggleBtn"
										class="btn btn-icon btn-custom btn-active-color-primary">
										<span class="svg-icon svg-icon-1 svg-icon-white">
											<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
												viewBox="0 0 24 24" fill="none">
												<path
													d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z"
													fill="black" />
												<path opacity="0.3"
													d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z"
													fill="black" />
											</svg>
										</span>
									</a>
								</div>
								<div class="me-3">
									<a href="#" class="btn btn-icon btn-custom btn-active-color-primary"
										data-kt-menu-trigger="click" data-kt-menu-attach="parent"
										data-kt-menu-placement="bottom-end">
										<span class="svg-icon svg-icon-1 svg-icon-white">
											<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
												viewBox="0 0 24 24" fill="none">
												<path
													d="M6.28548 15.0861C7.34369 13.1814 9.35142 12 11.5304 12H12.4696C14.6486 12 16.6563 13.1814 17.7145 15.0861L19.3493 18.0287C20.0899 19.3618 19.1259 21 17.601 21H6.39903C4.87406 21 3.91012 19.3618 4.65071 18.0287L6.28548 15.0861Z"
													fill="black" />
												<rect opacity="0.3" x="8" y="3" width="8" height="8" rx="4"
													fill="black" />
											</svg>
										</span>
									</a>
									<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-275px"
										data-kt-menu="true">
										<div class="menu-item px-3">
											<div class="menu-content d-flex align-items-center px-3">
												<div class="symbol symbol-50px me-5">
													<img alt="Logo"
														src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('assets/media/avatars/blank.png') }}" />
												</div>
												<div class="d-flex flex-column">
													<div class="fw-bolder d-flex align-items-center fs-5">
														{{ auth()->user()->name }}
														<span
															class="badge badge-light-success fw-bolder fs-8 px-2 py-1 ms-2">{{ auth()->user()->role }}</span>
													</div>
													<a href="#"
														class="fw-bold text-muted text-hover-primary fs-7">{{ auth()->user()->email }}</a>
												</div>
											</div>
										</div>
										<div class="separator my-2"></div>
										<div class="menu-item px-5">
											<a href="{{ route('profile') }}" class="menu-link px-5">Profil Saya</a>
										</div>
										<div class="separator my-2"></div>
										<div class="menu-item px-5" data-kt-menu-trigger="hover"
											data-kt-menu-placement="right-start">
											<a href="#" class="menu-link px-5">
												<span class="menu-title position-relative">Bahasa
													<span
														class="fs-8 rounded bg-light px-3 py-2 position-absolute translate-middle-y top-50 end-0">Indonesia
														<img class="w-15px h-15px rounded-1 ms-2"
															src="{{ asset('assets/media/flags/indonesia.svg') }}"
															alt="" /></span></span>
											</a>
											<div class="menu-sub menu-sub-dropdown w-175px py-4">
												<div class="menu-item px-3">
													<a href="" class="menu-link d-flex px-5 active">
														<span class="symbol symbol-20px me-4">
															<img class="rounded-1"
																src="{{ asset('assets/media/flags/indonesia.svg') }}"
																alt="" />
														</span>Indonesia</a>
												</div>
												<div class="menu-item px-3">
													<a href="" class="menu-link d-flex px-5 active">
														<span class="symbol symbol-20px me-4">
															<img class="rounded-1"
																src="{{ asset('assets/media/flags/united-states.svg') }}"
																alt="" />
														</span>Inggris</a>
												</div>
											</div>
										</div>
										<div class="menu-item px-5">
											<a class="menu-link px-5 kt_logout_btn">Keluar</a>
										</div>
									</div>
								</div>

							</div>
						</div>
					</div>
					<div class="header-offset"></div>
				</div>
				<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
					<div class="container-xxl" id="kt_content_container">
						@yield('content')
					</div>
				</div>
			</div>
		</div>
	</div>
	<script>var hostUrl = "{{ asset('assets') }}/";</script>
	<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
	<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
	<script src="{{ asset('assets/plugins/custom/leaflet/leaflet.bundle.js') }}"></script>
	<script src="{{ asset('assets/js/custom/modals/select-location.js') }}"></script>
	<script src="{{ asset('assets/js/custom/widgets.js') }}"></script>
	<script src="{{ asset('assets/js/custom/apps/chat/chat.js') }}"></script>
	<script src="{{ asset('assets/js/custom/modals/create-app.js') }}"></script>
	<script src="{{ asset('assets/js/custom/modals/upgrade-plan.js') }}"></script>
	<script>
		$(document).ready(function () {
			$('.kt_logout_btn').on('click', function (e) {
				e.preventDefault();
				Swal.fire({
					text: "Apakah Anda yakin ingin keluar dari sistem?",
					icon: "warning",
					showCancelButton: true,
					buttonsStyling: false,
					confirmButtonText: "Ya, Keluar",
					cancelButtonText: "Batal",
					customClass: {
						confirmButton: "btn btn-danger",
						cancelButton: "btn btn-light"
					}
				}).then(function (result) {
					if (result.isConfirmed) {
						document.getElementById('kt_logout_form').submit();
					}
				});
			});

			// ── KTSearch Menu Filter Integration ──────────────────────────
			var searchElement = document.querySelector('#kt_header_search');
			if (searchElement) {
				var searchObj = KTSearch.getInstance(searchElement);

				// Parse menu items dynamically from sidebar
				var menuItems = [];
				$('#kt_aside_menu a').each(function () {
					var href = $(this).attr('href');
					if (!href || href === '#' || href.startsWith('javascript:')) return;

					var title = $(this).find('.menu-title').text().trim();
					if (!title) {
						title = $(this).attr('title') || $(this).attr('data-bs-original-title') || '';
					}
					title = title.trim();

					if (title && !menuItems.some(item => item.href === href)) {
						menuItems.push({ href: href, title: title });
					}
				});

				// Add extra routes if not already parsed
				if (!menuItems.some(item => item.href === '/profile')) {
					menuItems.push({ href: '/profile', title: 'Profil Saya' });
				}

				// Populate default menus in main container (recently searched area)
				var mainContainer = searchElement.querySelector('[data-kt-search-element="main"]');
				var mainScrollContainer = mainContainer ? mainContainer.querySelector('.scroll-y') : null;
				if (mainScrollContainer) {
					var headerSpan = mainContainer.querySelector('.text-muted');
					if (headerSpan) headerSpan.textContent = 'Daftar Menu';

					var defaultHtml = '';
					menuItems.forEach(function (item) {
						defaultHtml += `
							<div class="d-flex align-items-center mb-5">
								<div class="symbol symbol-40px me-4">
									<span class="symbol-label bg-light">
										<span class="svg-icon svg-icon-2 svg-icon-primary">
											<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
												<rect x="2" y="2" width="9" height="9" rx="2" fill="black" />
												<rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="black" />
												<rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="black" />
												<rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="black" />
											</svg>
										</span>
									</span>
								</div>
								<div class="d-flex flex-column">
									<a href="${item.href}" class="fs-6 text-gray-800 text-hover-primary fw-bold">${item.title}</a>
									<span class="fs-7 text-muted fw-bold">Navigasi Menu</span>
								</div>
							</div>
						`;
					});
					mainScrollContainer.innerHTML = defaultHtml;
				}

				// Handle typing events in KTSearch
				searchObj.on('kt.search.process', function (search) {
					var query = search.getQuery().toLowerCase().trim();
					var resultsContainer = searchElement.querySelector('[data-kt-search-element="results"]');
					var mainContainer = searchElement.querySelector('[data-kt-search-element="main"]');
					var emptyContainer = searchElement.querySelector('[data-kt-search-element="empty"]');
					var scrollContainer = resultsContainer.querySelector('.scroll-y');

					if (query.length < 2) {
						search.hide();
						return;
					}

					// Filter matching menu items
					var matches = menuItems.filter(function (item) {
						return item.title.toLowerCase().indexOf(query) !== -1;
					});

					if (matches.length > 0) {
						var html = '';
						matches.forEach(function (item) {
							html += `
								<div class="d-flex align-items-center mb-5">
									<div class="symbol symbol-40px me-4">
										<span class="symbol-label bg-light">
											<span class="svg-icon svg-icon-2 svg-icon-primary">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
													<path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="black" />
													<path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="black" />
												</svg>
											</span>
										</span>
									</div>
									<div class="d-flex flex-column">
										<a href="${item.href}" class="fs-6 text-gray-800 text-hover-primary fw-bold">${item.title}</a>
										<span class="fs-7 text-muted fw-bold">Navigasi Menu</span>
									</div>
								</div>
							`;
						});
						scrollContainer.innerHTML = html;
						resultsContainer.classList.remove('d-none');
						mainContainer.classList.add('d-none');
						if (emptyContainer) emptyContainer.classList.add('d-none');
					} else {
						resultsContainer.classList.add('d-none');
						mainContainer.classList.add('d-none');
						if (emptyContainer) emptyContainer.classList.remove('d-none');
					}

					search.complete();
				});

				// Handle clear event
				searchObj.on('kt.search.clear', function (search) {
					var resultsContainer = searchElement.querySelector('[data-kt-search-element="results"]');
					var mainContainer = searchElement.querySelector('[data-kt-search-element="main"]');
					var emptyContainer = searchElement.querySelector('[data-kt-search-element="empty"]');
					resultsContainer.classList.add('d-none');
					if (emptyContainer) emptyContainer.classList.add('d-none');
					mainContainer.classList.remove('d-none');
				});
			}
		});
	</script>
	@stack('scripts')
</body>

</html>