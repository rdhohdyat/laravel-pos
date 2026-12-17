@extends('layouts.app')

@push('styles')
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.54.0/dist/apexcharts.css">
@endpush

@section('page-title')
	Dashboard
@endsection

@section('page-subtitle')
	Selamat datang Admin di Sistem Manajemen Penjualan POS.
@endsection

@section('content')
	<div class="row g-5 g-xl-8">
		<div class="col-xl-4">
			<div class="row mb-5 mb-xl-8 g-5 g-xl-8">
				<div class="col-6">
					<div class="card card-stretch">
						<a href="/pos"
							class="btn btn-flex btn-text-gray-800 btn-icon-gray-400 btn-active-color-primary bg-body flex-column justfiy-content-start align-items-start text-start w-100 p-10">
							<span class="svg-icon svg-icon-3x mb-5">
								<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
									fill="none">
									<path
										d="M21 10H13V11C13 11.6 12.6 12 12 12C11.4 12 11 11.6 11 11V10H3C2.4 10 2 10.4 2 11V13H22V11C22 10.4 21.6 10 21 10Z"
										fill="black" />
									<path opacity="0.3"
										d="M12 12C11.4 12 11 11.6 11 11V3C11 2.4 11.4 2 12 2C12.6 2 13 2.4 13 3V11C13 11.6 12.6 12 12 12Z"
										fill="black" />
									<path opacity="0.3"
										d="M18.1 21H5.9C5.4 21 4.9 20.6 4.8 20.1L3 13H21L19.2 20.1C19.1 20.6 18.6 21 18.1 21ZM13 18V15C13 14.4 12.6 14 12 14C11.4 14 11 14.4 11 15V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18ZM17 18V15C17 14.4 16.6 14 16 14C15.4 14 15 14.4 15 15V18C15 18.6 15.4 19 16 19C16.6 19 17 18.6 17 18ZM9 18V15C9 14.4 8.6 14 8 14C7.4 14 7 14.4 7 15V18C7 18.6 7.4 19 8 19C8.6 19 9 18.6 9 18Z"
										fill="black" />
								</svg>
							</span>
							<span class="fs-4 fw-bolder">POS Kasir</span>
						</a>
					</div>
				</div>
				@if(auth()->user()->role === 'admin')
				<div class="col-6">
					<div class="card card-stretch">
						<a href="/products"
							class="btn btn-flex btn-text-gray-800 btn-icon-gray-400 btn-active-color-primary bg-body flex-column justfiy-content-start align-items-start text-start w-100 p-10">
							<span class="svg-icon svg-icon-3x mb-5">
								<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
									fill="none">
									<path opacity="0.3"
										d="M11 6.5C11 9 9 11 6.5 11C4 11 2 9 2 6.5C2 4 4 2 6.5 2C9 2 11 4 11 6.5ZM17.5 2C15 2 13 4 13 6.5C13 9 15 11 17.5 11C20 11 22 9 22 6.5C22 4 20 2 17.5 2ZM6.5 13C4 13 2 15 2 17.5C2 20 4 22 6.5 22C9 22 11 20 11 17.5C11 15 9 13 6.5 13ZM17.5 13C15 13 13 15 13 17.5C13 20 15 22 17.5 22C20 22 22 20 22 17.5C22 15 20 13 17.5 13Z"
										fill="black" />
									<path
										d="M17.5 16C17.5 16 17.4 16 17.5 16L16.7 15.3C16.1 14.7 15.7 13.9 15.6 13.1C15.5 12.4 15.5 11.6 15.6 10.8C15.7 9.99999 16.1 9.19998 16.7 8.59998L17.4 7.90002H17.5C18.3 7.90002 19 7.20002 19 6.40002C19 5.60002 18.3 4.90002 17.5 4.90002C16.7 4.90002 16 5.60002 16 6.40002V6.5L15.3 7.20001C14.7 7.80001 13.9 8.19999 13.1 8.29999C12.4 8.39999 11.6 8.39999 10.8 8.29999C9.99999 8.19999 9.20001 7.80001 8.60001 7.20001L7.89999 6.5V6.40002C7.89999 5.60002 7.19999 4.90002 6.39999 4.90002C5.59999 4.90002 4.89999 5.60002 4.89999 6.40002C4.89999 7.20002 5.59999 7.90002 6.39999 7.90002H6.5L7.20001 8.59998C7.80001 9.19998 8.19999 9.99999 8.29999 10.8C8.39999 11.5 8.39999 12.3 8.29999 13.1C8.19999 13.9 7.80001 14.7 7.20001 15.3L6.5 16H6.39999C5.59999 16 4.89999 16.7 4.89999 17.5C4.89999 18.3 5.59999 19 6.39999 19C7.19999 19 7.89999 18.3 7.89999 17.5V17.4L8.60001 16.7C9.20001 16.1 9.99999 15.7 10.8 15.6C11.5 15.5 12.3 15.5 13.1 15.6C13.9 15.7 14.7 16.1 15.3 16.7L16 17.4V17.5C16 18.3 16.7 19 17.5 19C18.3 19 19 18.3 19 17.5C19 16.7 18.3 16 17.5 16Z"
										fill="black" />
								</svg>
							</span>
							<span class="fs-4 fw-bolder">Daftar Produk</span>
						</a>
					</div>
				</div>
				<div class="col-6">
					<div class="card card-stretch">
						<a href="/category"
							class="btn btn-flex btn-text-gray-800 btn-icon-gray-400 btn-active-color-primary bg-body flex-column justfiy-content-start align-items-start text-start w-100 p-10">
							<span class="svg-icon svg-icon-3x mb-5">
								<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
									fill="none">
									<path opacity="0.3"
										d="M21 10.7192H3C2.4 10.7192 2 11.1192 2 11.7192C2 12.3192 2.4 12.7192 3 12.7192H6V14.7192C6 18.0192 8.7 20.7192 12 20.7192C15.3 20.7192 18 18.0192 18 14.7192V12.7192H21C21.6 12.7192 22 12.3192 22 11.7192C22 11.1192 21.6 10.7192 21 10.7192Z"
										fill="black" />
									<path
										d="M11.6 21.9192C11.4 21.9192 11.2 21.8192 11 21.7192C10.6 21.4192 10.5 20.7191 10.8 20.3191C11.7 19.1191 12.3 17.8191 12.7 16.3191C12.8 15.8191 13.4 15.4192 13.9 15.6192C14.4 15.7192 14.8 16.3191 14.6 16.8191C14.2 18.5191 13.4 20.1192 12.4 21.5192C12.2 21.7192 11.9 21.9192 11.6 21.9192ZM8.7 19.7192C10.2 18.1192 11 15.9192 11 13.7192V8.71917C11 8.11917 11.4 7.71917 12 7.71917C12.6 7.71917 13 8.11917 13 8.71917V13.0192C13 13.6192 13.4 14.0192 14 14.0192C14.6 14.0192 15 13.6192 15 13.0192V8.71917C15 7.01917 13.7 5.71917 12 5.71917C10.3 5.71917 9 7.01917 9 8.71917V13.7192C9 15.4192 8.4 17.1191 7.2 18.3191C6.8 18.7191 6.9 19.3192 7.3 19.7192C7.5 19.9192 7.7 20.0192 8 20.0192C8.3 20.0192 8.5 19.9192 8.7 19.7192ZM6 16.7192C6.5 16.7192 7 16.2192 7 15.7192V8.71917C7 8.11917 7.1 7.51918 7.3 6.91918C7.5 6.41918 7.2 5.8192 6.7 5.6192C6.2 5.4192 5.59999 5.71917 5.39999 6.21917C5.09999 7.01917 5 7.81917 5 8.71917V15.7192V15.8191C5 16.3191 5.5 16.7192 6 16.7192ZM9 4.71917C9.5 4.31917 10.1 4.11918 10.7 3.91918C11.2 3.81918 11.5 3.21917 11.4 2.71917C11.3 2.21917 10.7 1.91916 10.2 2.01916C9.4 2.21916 8.59999 2.6192 7.89999 3.1192C7.49999 3.4192 7.4 4.11916 7.7 4.51916C7.9 4.81916 8.2 4.91918 8.5 4.91918C8.6 4.91918 8.8 4.81917 9 4.71917ZM18.2 18.9192C18.7 17.2192 19 15.5192 19 13.7192V8.71917C19 5.71917 17.1 3.1192 14.3 2.1192C13.8 1.9192 13.2 2.21917 13 2.71917C12.8 3.21917 13.1 3.81916 13.6 4.01916C15.6 4.71916 17 6.61917 17 8.71917V13.7192C17 15.3192 16.8 16.8191 16.3 18.3191C16.1 18.8191 16.4 19.4192 16.9 19.6192C17 19.6192 17.1 19.6192 17.2 19.6192C17.7 19.6192 18 19.3192 18.2 18.9192Z"
										fill="black" />
								</svg>
							</span>
							<span class="fs-4 fw-bolder">Kategori Produk</span>
						</a>
					</div>
				</div>
				@endif
				<div class="col-6">
					<div class="card card-stretch">
						<a href="/transaction"
							class="btn btn-flex btn-text-gray-800 btn-icon-gray-400 btn-active-color-primary bg-body flex-column justfiy-content-start align-items-start text-start w-100 p-10">
							<span class="svg-icon svg-icon-3x mb-5">
								<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
									fill="none">
									<path
										d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z"
										fill="black" />
									<path opacity="0.3"
										d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z"
										fill="black" />
								</svg>
							</span>
							<span class="fs-4 fw-bolder">Riwayat Transaksi</span>
						</a>
					</div>
				</div>
			</div>

			<div class="col-xl-12 mb-5 mb-xl-8">
				<div class="card">
					<div class="card-header border-0 pt-5">
						<h3 class="card-title align-items-start flex-column">
							<span class="card-label fw-bolder text-dark fs-3">Metode Pembayaran</span>
							<span class="text-muted mt-1 fw-bold fs-7">Distribusi bulan ini</span>
						</h3>
					</div>
					<div class="card-body pt-2 pb-5 d-flex flex-column align-items-center">
						<div id="chart_payment_methods" style="height: 280px; width: 100%;"></div>
						<div class="d-flex flex-wrap justify-content-center gap-5 mt-2">
							@php $pmColors = ['#009EF7', '#50CD89', '#F1416C', '#7239EA']; @endphp
							@foreach($paymentLabels as $idx => $label)
								<div class="d-flex align-items-center gap-2">
									<span
										style="width:10px;height:10px;border-radius:50%;background:{{ $pmColors[$idx % 4] }};display:inline-block;"></span>
									<span class="text-gray-700 fw-bold fs-7">{{ $label }}</span>
									<span class="text-muted fs-7">({{ $paymentCounts[$idx] }})</span>
								</div>
							@endforeach
						</div>
					</div>
				</div>
			</div>
			{{-- Activity Log --}}
			<div class="card ">
				<div class="card-header align-items-center border-0 mt-4">
					<h3 class="card-title align-items-start flex-column">
						<span class="fw-bolder mb-2 text-dark">Log Aktivitas POS</span>
						<span class="text-muted fw-bold fs-7">Transaksi terbaru</span>
					</h3>
				</div>
				<div class="card-body pt-5">
					<div class="timeline-label">
						@forelse($recentTransactions as $log)
							<div class="timeline-item">
								<div class="timeline-label fw-bolder text-gray-800 fs-6">{{ $log['time'] }}</div>
								<div class="timeline-badge">
									<i class="fa fa-genderless text-{{ $log['badge_color'] }} fs-1"></i>
								</div>
								<div class="fw-mormal timeline-content text-muted ps-3">{!! $log['content'] !!}</div>
							</div>
						@empty
							<div class="text-center text-muted py-6">
								<i class="bi bi-inbox fs-3x d-block text-gray-300 mb-3"></i>
								Belum ada aktivitas
							</div>
						@endforelse
					</div>
				</div>
			</div>

			{{-- Chart: Metode Pembayaran --}}
			
		</div>

		<div class="col-xl-8 ps-xl-12">
			{{-- Hero Banner --}}
			<div class="card bgi-position-y-bottom bgi-position-x-end bgi-no-repeat bgi-size-cover min-h-250px bg-primary mb-5 mb-xl-8"
				style="background-position: 100% 50px;background-size: 500px auto;background-image:url('{{ asset('assets/media/misc/city.png') }}')">
				<div class="card-body d-flex flex-column justify-content-center">
					<h3 class="text-white fs-2x fw-bolder line-height-lg mb-5">Aplikasi POS Kasir
						<br />Modern &amp; Efisien
					</h3>
					<div class="d-flex gap-4 align-items-center">
						<a href='/pos' class="btn btn-success fw-bold px-6 py-3">Buka POS Kasir</a>
						<div class="d-flex gap-5 ms-4">
							<div class="text-white">
								<div class="fs-2x fw-bolder">{{ $todayTransactions }}</div>
								<div class="fs-7 opacity-80">Transaksi Hari Ini</div>
							</div>
							<div class="text-white">
								<div class="fs-2x fw-bolder">Rp {{ number_format($todayRevenue / 1000, 0, ',', '.') }}rb
								</div>
								<div class="fs-7 opacity-80">Pendapatan Hari Ini</div>
							</div>
							<div class="text-white">
								<div class="fs-2x fw-bolder {{ $lowStockProducts > 0 ? 'text-warning' : '' }}">
									{{ $lowStockProducts }}
								</div>
								<div class="fs-7 opacity-80">Stok Rendah</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			{{-- Produk Terlaris --}}
			<div class="card mb-xl-8">
				<div class="card-header border-0 pt-5">
					<h3 class="card-title align-items-start flex-column">
						<span class="card-label fw-bolder fs-3 mb-1">Produk Terlaris</span>
						<span class="text-muted mt-1 fw-bold fs-7">Berdasarkan total penjualan</span>
					</h3>
					<div class="card-toolbar">
						<ul class="nav">
							<li class="nav-item">
								<a class="nav-link btn btn-sm btn-color-muted btn-active btn-active-dark active fw-bolder px-4 me-1"
									data-bs-toggle="tab" href="#kt_table_widget_5_tab_1">Bulan</a>
							</li>
							<li class="nav-item">
								<a class="nav-link btn btn-sm btn-color-muted btn-active btn-active-dark fw-bolder px-4 me-1"
									data-bs-toggle="tab" href="#kt_table_widget_5_tab_2">Minggu</a>
							</li>
							<li class="nav-item">
								<a class="nav-link btn btn-sm btn-color-muted btn-active btn-active-dark fw-bolder px-4"
									data-bs-toggle="tab" href="#kt_table_widget_5_tab_3">Hari</a>
							</li>
						</ul>
					</div>
				</div>
				<div class="card-body py-3">
					<div class="tab-content">
						@foreach(['kt_table_widget_5_tab_1' => $topProductsMonth, 'kt_table_widget_5_tab_2' => $topProductsWeek, 'kt_table_widget_5_tab_3' => $topProductsDay] as $tabId => $products)
							<div class="tab-pane fade {{ $tabId === 'kt_table_widget_5_tab_1' ? 'show active' : '' }}"
								id="{{ $tabId }}">
								<div class="table-responsive">
									<table class="table table-row-dashed table-row-gray-200 align-middle gs-0 gy-4">
										<thead>
											<tr class="border-0">
												<th class="p-0 w-50px"></th>
												<th class="p-0 min-w-150px"></th>
												<th class="p-0 min-w-140px"></th>
												<th class="p-0 min-w-110px"></th>
												<th class="p-0 min-w-50px"></th>
											</tr>
										</thead>
										<tbody>
											@forelse($products as $product)
												<tr>
													<td>
														<div class="symbol symbol-45px me-2">
															@if($product->product_image)
																<img src="{{ asset('storage/' . $product->product_image) }}"
																	class="object-fit-cover rounded"
																	alt="{{ $product->product_name }}" />
															@else
																<span class="symbol-label bg-light-primary">
																	<span
																		class="text-primary fw-bolder fs-5">{{ strtoupper(substr($product->product_name, 0, 1)) }}</span>
																</span>
															@endif
														</div>
													</td>
													<td>
														<a href="#"
															class="text-dark fw-bolder text-hover-primary mb-1 fs-6">{{ $product->product_name }}</a>
														<span
															class="text-muted fw-bold d-block">{{ $product->category_name ?? '-' }}</span>
													</td>
													<td class="text-end text-muted fw-bold">Rp
														{{ number_format($product->selling_price, 0, ',', '.') }}
													</td>
													<td class="text-end">
														<span class="badge badge-light-success">{{ $product->total_qty }}
															terjual</span>
													</td>
													<td class="text-end">
														<a href="/products"
															class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary">
															<span class="svg-icon svg-icon-2">
																<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
																	viewBox="0 0 24 24" fill="none">
																	<rect opacity="0.5" x="18" y="13" width="13" height="2" rx="1"
																		transform="rotate(-180 18 13)" fill="black" />
																	<path
																		d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z"
																		fill="black" />
																</svg>
															</span>
														</a>
													</td>
												</tr>
											@empty
												<tr>
													<td colspan="5" class="text-center text-muted py-8">
														<i class="bi bi-bar-chart fs-2x d-block text-gray-300 mb-2"></i>
														Belum ada data penjualan
													</td>
												</tr>
											@endforelse
										</tbody>
									</table>
								</div>
							</div>
						@endforeach
					</div>
				</div>
			</div>

			<div class="row g-5 g-xl-8">
				{{-- Chart: Tren Penjualan 7 Hari --}}
				<div class="col-xl-12">
					<div class="card">
						<div class="card-header border-0 pt-5">
							<h3 class="card-title align-items-start flex-column">
								<span class="card-label fw-bolder text-dark fs-3">Tren Penjualan</span>
								<span class="text-muted mt-1 fw-bold fs-7">Pendapatan 7 hari terakhir</span>
							</h3>
							<div class="card-toolbar">
								<a href="/transaction" class="btn btn-sm btn-light-primary fw-bolder">Lihat Transaksi</a>
							</div>
						</div>
						<div class="card-body pt-2 pb-5">
							<div id="chart_sales_trend" style="height: 300px;"></div>
						</div>
					</div>
				</div>

				{{-- Chart: Penjualan per Kategori --}}
				<div class="col-xl-12 mt-5">
					<div class="card">
						<div class="card-header border-0 pt-5">
							<h3 class="card-title align-items-start flex-column">
								<span class="card-label fw-bolder text-dark fs-3">Penjualan per Kategori</span>
								<span class="text-muted mt-1 fw-bold fs-7">Jumlah unit terjual & omset bulan ini</span>
							</h3>
							<div class="card-toolbar">
								<a href="/category" class="btn btn-sm btn-light-primary fw-bolder">Kelola Kategori</a>
							</div>
						</div>
						<div class="card-body pt-2 pb-5">
							<div id="chart_category_sales" style="height: 300px;"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	{{-- ── Charts di Bawah ─────────────────────────────────────────────────── --}}

@endsection

@push('scripts')
	<!-- <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.0/dist/apexcharts.min.js"></script> -->
	<script>
		// ── Chart: Tren Penjualan 7 Hari ──────────────────────────────────────
		(function () {
			var labels = {!! json_encode($salesLabels) !!};
			var data = {!! json_encode($salesData) !!};

			var chart = new ApexCharts(document.querySelector('#chart_sales_trend'), {
				series: [{ name: 'Pendapatan', data: data }],
				chart: { type: 'area', height: 300, toolbar: { show: false }, fontFamily: 'Poppins, sans-serif', zoom: { enabled: false } },
				colors: ['#009EF7'],
				fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.45, opacityTo: 0.02, stops: [0, 90, 100] } },
				stroke: { curve: 'smooth', width: 3 },
				dataLabels: { enabled: false },
				grid: { borderColor: '#f0f0f0', strokeDashArray: 4 },
				markers: { size: 5, strokeWidth: 2, strokeColors: '#fff', colors: ['#009EF7'], hover: { size: 7 } },
				xaxis: {
					categories: labels,
					axisBorder: { show: false },
					axisTicks: { show: false },
					labels: { style: { fontSize: '12px', fontFamily: 'Poppins, sans-serif', colors: '#99A1B7' } }
				},
				yaxis: {
					labels: {
						style: { fontSize: '11px', fontFamily: 'Poppins, sans-serif', colors: '#99A1B7' },
						formatter: function (v) {
							if (v >= 1000000) return 'Rp ' + (v / 1000000).toFixed(1) + 'jt';
							if (v >= 1000) return 'Rp ' + (v / 1000).toFixed(0) + 'rb';
							return 'Rp ' + v;
						}
					}
				},
				tooltip: { y: { formatter: function (v) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(v); } } }
			});
			chart.render();
		})();

		// ── Chart: Metode Pembayaran Donut ────────────────────────────────────
		(function () {
			var labels = {!! json_encode($paymentLabels) !!};
			var counts = {!! json_encode($paymentCounts) !!};

			var chart = new ApexCharts(document.querySelector('#chart_payment_methods'), {
				series: counts,
				chart: { type: 'donut', height: 280, fontFamily: 'Poppins, sans-serif' },
				labels: labels,
				colors: ['#009EF7', '#50CD89', '#F1416C', '#7239EA'],
				legend: { show: false },
				plotOptions: {
					pie: {
						donut: {
							size: '68%',
							labels: {
								show: true,
								total: {
									show: true,
									label: 'Total',
									fontSize: '13px',
									fontFamily: 'Poppins, sans-serif',
									color: '#99A1B7',
									formatter: function (w) {
										var total = w.globals.seriesTotals.reduce(function (a, b) { return a + b; }, 0);
										return total + ' Trx';
									}
								}
							}
						}
					}
				},
				dataLabels: { enabled: false },
				stroke: { width: 0 },
				tooltip: { y: { formatter: function (v) { return v + ' Transaksi'; } } }
			});
			chart.render();
		})();

		// ── Chart: Penjualan per Kategori Produk ─────────────────────────────
		(function () {
			var labels = {!! json_encode($categoryLabels) !!};
			var qtyData = {!! json_encode($categoryQtyData) !!};
			var amountData = {!! json_encode($categoryAmountData) !!};

			var chart = new ApexCharts(document.querySelector('#chart_category_sales'), {
				series: [
					{ name: 'Jumlah Terjual (Pcs)', data: qtyData },
					{ name: 'Total Omset (Rp)', data: amountData }
				],
				chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'Poppins, sans-serif' },
				plotOptions: {
					bar: { horizontal: false, columnWidth: '45%', borderRadius: 6 }
				},
				colors: ['#50CD89', '#7239EA'],
				dataLabels: { enabled: false },
				grid: { borderColor: '#f0f0f0', strokeDashArray: 4 },
				xaxis: {
					categories: labels,
					axisBorder: { show: false },
					axisTicks: { show: false },
					labels: { style: { fontSize: '12px', fontFamily: 'Poppins, sans-serif', colors: '#99A1B7' } }
				},
				yaxis: [
					{
						title: { text: 'Pcs', style: { color: '#50CD89', fontWeight: 600 } },
						labels: { style: { colors: '#99A1B7' }, formatter: function(v) { return Math.round(v) + ' pcs'; } }
					},
					{
						opposite: true,
						title: { text: 'Omset', style: { color: '#7239EA', fontWeight: 600 } },
						labels: {
							style: { colors: '#99A1B7' },
							formatter: function(v) {
								if (v >= 1000000) return 'Rp ' + (v / 1000000).toFixed(1) + 'jt';
								if (v >= 1000) return 'Rp ' + (v / 1000).toFixed(0) + 'rb';
								return 'Rp ' + v;
							}
						}
					}
				],
				tooltip: {
					shared: true,
					intersect: false,
					y: {
						formatter: function (y, { seriesIndex }) {
							if (typeof y !== "undefined") {
								if (seriesIndex === 0) return y + " pcs";
								return 'Rp ' + new Intl.NumberFormat('id-ID').format(y);
							}
							return y;
						}
					}
				}
			});
			chart.render();
		})();
	</script>
@endpush