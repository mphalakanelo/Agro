<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>Botswana Services</title>
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-00K74NHT3S"></script>
	<script>
		window.dataLayer = window.dataLayer || [];

		function gtag() {
			dataLayer.push(arguments);
		}
		gtag('js', new Date());

		gtag('config', 'G-00K74NHT3S');
	</script>
	@include('layouts.partials.css-links')
</head>

<body>

	@include('layouts.partials.pre-loader')

	@include('layouts.partials.header')

	@include('layouts.partials.sidebar')

	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20">
			{{-- <div class="card-box pd-20 height-100-p mb-30">
				<div class="row align-items-center">
					<div class="col-md-4">
						<img src="https://via.placeholder.com/300" alt="">
					</div>
					<div class="col-md-8">
						<h4 class="font-20 weight-500 mb-10 text-capitalize">
							Welcome back <div class="weight-600 font-30 text-blue">{{ is_string(auth()->user()->profile->firstname) ? auth()->user()->profile->firstname }}
		</div>
		</h4>
		<p class="font-18 max-width-600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Unde hic non repellendus debitis iure, doloremque assumenda. Autem modi, corrupti, nobis ea iure fugiat, veniam non quaerat mollitia animi error corporis.</p>
	</div>
	</div>
	</div> --}}
	<div class="row">
		<div class="col-xl-3 mb-30">
			<div class="card-box height-100-p widget-style1">
				<div class="d-flex flex-wrap align-items-center">
					<div class="progress-data">
						<div id="chart"></div>
					</div>
					<div class="widget-data">
						<div class="h4 mb-0">{{ $countRegisteredBusiness }}</div>
						<div class="weight-600 font-14">Registered Business</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-xl-3 mb-30">
			<div class="card-box height-100-p widget-style1">
				<div class="d-flex flex-wrap align-items-center">
					<div class="progress-data">
						<div id="chart2"></div>
					</div>
					<div class="widget-data">
						<div class="h4 mb-0">{{ $countCategories }}</div>
						<div class="weight-600 font-14">Business Categories</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-xl-3 mb-30">
			<div class="card-box height-100-p widget-style1">
				<div class="d-flex flex-wrap align-items-center">
					<div class="progress-data">
						<div id="chart3"></div>
					</div>
					<div class="widget-data">
						<div class="h4 mb-0">{{ $countLeads }}</div>
						<div class="weight-600 font-14">Leads</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-xl-3 mb-30">
			<div class="card-box height-100-p widget-style1">
				<div class="d-flex flex-wrap align-items-center">
					<div class="progress-data">
						<div id="chart4"></div>
					</div>
					<div class="widget-data">
						<div class="h4 mb-0">{{ $userCount }}</div>
						<div class="weight-600 font-14">Users in the System</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-xl-8 mb-30">
			<div class="card-box height-100-p pd-20">
				<h2 class="h4 mb-20">Agent Registration Activity</h2>
				<div id="chart5"></div>
			</div>
		</div>
		<div class="col-xl-4 mb-30">
			<div class="card-box height-100-p pd-20">
				<h2 class="h4 mb-20">Registration Target</h2>
				<p>{{ $countRegisteredBusiness }} out of {{ $registrationTarget }}</p>
				<div id="chart6"></div>
			</div>
		</div>
	</div>
	<div class="card-box mb-30">
		<h2 class="h4 pd-20">Best Selling Products</h2>
		<table class="data-table table nowrap">
			<thead>
				<tr>
					<th class="table-plus datatable-nosort">Product</th>
					<th>Name</th>
					<th>Color</th>
					<th>Size</th>
					<th>Price</th>
					<th>Oty</th>
					<th class="datatable-nosort">Action</th>
				</tr>
			</thead>
			<tbody>





			</tbody>
		</table>
	</div>
	@include('layouts.partials.footer')
	</div>
	</div>


	<script>
		var appSettings = {
			currentRegistered: '{{ $countRegisteredBusiness  }}',
			registrationTarget: '{{ $registrationTarget }}',
			currentLeads: '{{ $countLeads }}',
			leadTarget: '{{ $leadTarget }}',
		};
	</script>
	<!-- js -->
	<script src="{{ asset('template/vendors/scripts/core.js') }}" defer></script>
	<script src="{{ asset('template/vendors/scripts/script.min.js') }}" defer></script>
	<script src="{{ asset('template/vendors/scripts/process.js') }}" defer></script>
	<script src="{{ asset('template/vendors/scripts/layout-settings.js') }}" defer></script>
	<script src="{{ asset('template/src/plugins/apexcharts/apexcharts.min.js') }}" defer></script>
	<script src="{{ asset('template/src/plugins/datatables/js/jquery.dataTables.min.js') }}" defer></script>
	<script src="{{ asset('template/src/plugins/datatables/js/dataTables.bootstrap4.min.js') }}" defer></script>
	<script src="{{ asset('template/src/plugins/datatables/js/dataTables.responsive.min.js') }}" defer></script>
	<script src="{{ asset('template/src/plugins/datatables/js/responsive.bootstrap4.min.js') }}" defer></script>
	<script src="{{ asset('template/vendors/scripts/dashboard.js') }}" defer></script>
</body>

</html>