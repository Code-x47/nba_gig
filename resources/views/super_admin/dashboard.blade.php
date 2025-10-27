@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;

$hour = date( "G" );

if ( $hour >= 5 && $hour < 12 ) {
	$greeting = "<i class='fa-duotone fa-sun'></i> Good morning";
} elseif ( $hour >= 12 && $hour < 18 ) {
	$greeting = "<i class='fa-duotone fa-sun-bright'></i> Good afternoon";
} elseif ( $hour >= 18 && $hour < 22 ) {
	// $greeting = "<i class='fa-duotone fa-sunset'></i> Good evening";
	$greeting = "<i class='fa-duotone fa-sun-cloud'></i> Good evening";
} else {
	$greeting = "<i class='fa-duotone fa-house-night'></i> Good night";
}
?>


<!--Payment Option Css Here-->

	<style>
		.payment-options {
				background-color: #1e1e2dff;
				color: #64748b;
				border-radius: 12px;
				border: 1px solid rgba(255, 255, 255, 0.1);
				max-height: 0;
				opacity: 0;
				overflow: hidden;
				transition: all 0.6s ease-in-out;
		}  
		.payment-options.show {
				max-height: 300px;
				opacity: 1;
		}
	</style>

<!--Payment Option Css Ends Here-->

<!-- page content -->
<div id="app-content">
	<div class="app-content-area">
		<div class="container-fluid">
			<div class="bg-dark rounded-3">
				<div class="row mb-5 ">
					<div class="col-lg-12 col-md-12 col-12">
						<div class="p-6 d-lg-flex justify-content-between align-items-center ">
							<div class="d-md-flex align-items-center"> 
								<!-- <img style="filter: brightness(0) invert(1);" src="{{url('assets/images/user-male-circle.png')}}" alt="Image" class="rounded-circle avatar avatar-xl"> -->
								<div class="ms-md-4 mt-3 mt-md-0 lh-1">
									<h3 class="text-white mb-0"><?php echo $greeting;?>, {{session()->get('full_name')}}</h3> 
									<small class="text-white"> Here is your dashboard</small> 
								</div>
							</div>
							<div class="mt-4"> <a href="#" class="btn btn-white" id="makePaymentBtn">Make A Payment</a> </div>
						</div>
					</div>
				</div>
			</div>



 <!-- Payment Options New Feature Added Here and it is (Hidden by default) -->
 <div id="paymentOptions" class="payment-options mt-4 mb-4 rounded-3 overflow-hidden" style="display: none;">
	    <div class="d-flex flex-lg-row flex-column justify-content-around align-items-center p-4">
					<div class="payment-item text-center my-2">
						    <a href="{{route('sa_annual_branch_due')}}">
							<i class="fa-duotone fa-sack-dollar fa-2x mb-2"></i>
							<h5 class="mb-0">Annual Bar Due</h5>
							</a>
					</div>
					<div class="payment-item text-center my-2">
						    <a href="{{route('sa_dinner_dues')}}">
							<i class="fa-duotone fa-utensils fa-2x mb-2"></i>
							<h5 class="mb-0">Dinner Dues</h5>
							</a>
					</div>
					<div class="payment-item text-center my-2">
						    <a href="{{route('sa_law_week_dues')}}">
							<i class="fa-duotone fa-calendar-week fa-2x mb-2"></i>
							<h5 class="mb-0">Law Week Dues</h5>
							</a>
					</div>
					<div class="payment-item text-center my-2">
						    <a href="{{route('sa_building_levy')}}">
							<i class="fa-duotone fa-building-columns fa-2x mb-2"></i>
							<h5 class="mb-0">Building Levy</h5>
							</a>
					</div>
	   </div>
  </div>



			<!-- General Stats -->
			<div class="row">
				<div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
					<div class="card h-100 card-lift">
						<div class="card-body">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<div>
									<h4 class="mb-0">Members</h4> 
								</div>
								<div class="icon-shape icon-md bg-dark-soft text-dark rounded-2">
									<i class="fa-duotone fa-users"></i>
								</div>
							</div>
							<div class="lh-1">
								<h1 class="mb-1 fw-bold counter-value" data-target="{{$countUsers}}"></h1>
								<!-- <p class="mb-0"><span class="text-dark me-2">2</span>...</p> -->
							</div>
						</div>
					</div>
				</div>


				<div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
					<div class="card h-100 card-lift">
						<div class="card-body">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<div>
									<h4 class="mb-0">Firms</h4> 
								</div>
								<div class="icon-shape icon-md bg-dark-soft text-dark rounded-2">
									<i class="fa-duotone fa-buildings"></i>
								</div>
							</div>
							<div class="lh-1">
								<h1 class="mb-1 fw-bold counter-value" data-target="{{$countFirms}}"></h1>
								<!-- <p class="mb-0"><span class="text-dark me-2">2</span>...</p> -->
							</div>
						</div>
					</div>
				</div>

				<div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
					<div class="card h-100 card-lift">
						<div class="card-body">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<div>
									<h4 class="mb-0">Docs</h4> 
								</div>
								<div class="icon-shape icon-md bg-dark-soft text-dark rounded-2">
									<i class="fa-duotone fa-files"></i>
								</div>
							</div>
							<div class="lh-1">
								<h1 class="mb-1 fw-bold counter-value" data-target="{{$countDocs}}"></h1>
								<!-- <p class="mb-0"><span class="text-dark me-2">2</span>...</p> -->
							</div>
						</div>
					</div>
				</div>

				<div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
					<div class="card h-100 card-lift">
						<div class="card-body">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<div>
									<h4 class="mb-0">Meetings</h4> 
								</div>
								<div class="icon-shape icon-md bg-dark-soft text-dark rounded-2">
									<i class="fa-duotone fa-users-viewfinder"></i>
								</div>
							</div>
							<div class="lh-1">
								<h1 class="mb-1 fw-bold counter-value" data-target="{{$countMeetings}}"></h1>
								<!-- <p class="mb-0"><span class="text-dark me-2">2</span>...</p> -->
							</div>
						</div>
					</div>
				</div>
				
			</div>


			<!-- YOUR Annual Dues Stats -->
			<div class="col-12 mb-5">
				<div class="card h-100">
					<div class="card-body"> 
						<div class="d-flex justify-content-between">
							<div>
							<small><strong>Your Payments Summary ({{$year}})</strong></small>
							</div>
							<div class="text-end">
								<div class="dropdown"> 
									<a class="btn btn-outline-white btn-sm dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
										Select Year
									</a>
									<ul class="dropdown-menu dropdown-menu-end " style="overflow-y: scroll; height: 150px;">
										<?php for ($yr=(session()->get("year_of_call")+1); $yr <= date('Y'); $yr++) {?>
										<li><a class="dropdown-item" href="{{$urlHead.'/dashboard?year='.$yr}}">{{$yr}}</a></li>
										<?php } ?>
									</ul>
								</div>
							</div>
						</div>
						<div class="d-flex justify-content-between mt-3 mb-8">
							<div>
								<h3 class="mb-0">Paid {{$paidCount}} out of {{$allCount}}</h3> 
							</div>

							<div class="text-end">
								<h3 class="mb-0">
									<span class="text-muted me-1">₦</span>{{number_format($allSum)}}
								</h3> <small>Expected Funds</small> 
							</div>
						</div>
						<div class="d-flex justify-content-between">
							<div class="d-flex">
								<div class="d-flex align-items-center">
									<div class="icon-md icon-shape bg-success-soft rounded-3 text-success">
										<i class="fa-duotone fa-arrow-up"></i>
									</div>
									<div class="ms-2 lh-1">
										<h4 class="mb-0">₦{{number_format($paidSum)}}</h4> <small>Paid</small> 
									</div>
								</div>
								<div class="d-flex align-items-center ms-6">
									<div class="icon-md icon-shape bg-danger-soft text-danger rounded-3">
										<i class="fa-duotone fa-arrow-down"></i>
									</div>
									<div class="ms-2 lh-1">
										<h4 class="mb-0">₦{{number_format($unpaidSum)}}</h4> <small>Unpaid</small> 
									</div>
								</div>
							</div>
							<!-- <div class="d-none d-md-block"> <a href="#!" class="btn btn-primary"> + Add Money</a> </div> -->
						</div>
					</div>
				</div>
			</div>
			
			
		</div>
	</div>
</div>


<script>
(function() {
    // Run safely even if other scripts fail
    document.addEventListener("DOMContentLoaded", function () {
        const makePaymentBtn = document.getElementById("makePaymentBtn");
        const paymentOptions = document.getElementById("paymentOptions");

        if (!makePaymentBtn || !paymentOptions) {
            console.warn("Payment toggle elements not found.");
            return;
        }

        makePaymentBtn.addEventListener("click", function (e) {
            e.preventDefault();

            if (paymentOptions.style.display === "none" || paymentOptions.style.display === "") {
                paymentOptions.style.display = "block";
                setTimeout(() => paymentOptions.classList.add("show"), 10);
            } else {
                paymentOptions.classList.remove("show");
                setTimeout(() => paymentOptions.style.display = "none", 600);
            }
        });
    });
})();
</script>


@endsection