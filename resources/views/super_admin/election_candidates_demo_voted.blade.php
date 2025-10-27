@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;

?>
<!-- page content -->
<div id="app-content">
	<div class="app-content-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-12">
					<!-- Page header -->
					<div class="mb-4">
						<h3 class="mb-0 ">#1 Election Candidates</h3> 
					</div>
				</div>
			</div>

			<h5 class="mb-5"><i class="fa-duotone fa-chevron-right"></i> Branch Executive Committee 2024/2026</h5>

			<div class="row min-vh-100 d-flex justify-content-center
      align-items-center">
			<!-- col -->
			<div class="col-12">
				<!-- content -->
				<div class="text-center">
					<div class="mb-3">
					<!-- text -->
                    <i class="fa-duotone fa-check-double text-success" style="font-size: 70px;"></i>
					<h3 class="display-6 ">Great Job! You have voted successfully</h3>
					<p class="mb-4">Results will be published on the website after election has been concluded</p>
                </div>
			</div>
		</div>

			

		</div>
	</div>
</div>

@endsection