<!DOCTYPE html>
<html lang="en" data-layout=horizontal>

<head>
	<meta charset="utf-8" />
	<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
	<title>{{$meta_title}}</title>
	<meta name="description" content="{{$meta_desc}}">
	<meta name="author" content="NBA Enugu Member Portal">
	<meta content="{{$meta_desc}}" name="description" />
	<meta content="{{$meta_title}}" property="og:title" />
	<meta content="{{$meta_desc}}" property="og:description" />
	<meta content="{{$meta_title}}" property="twitter:title" />
	<meta content="{{$meta_desc}}" property="twitter:description" />
	<meta content="{{$meta_image}}" property="og:image" />
	<meta content="{{$meta_image}}" property="twitter:image" />
	<meta property="og:type" content="website" />
	<meta content="summary_large_image" name="twitter:card" />
	<meta content="NBA Enugu Member Portal" name="generator" />
    <link rel="canonical" href="https://portal.nbaenugu.org.ng/">

    <!-- PWA Assets -->
	<link rel="apple-touch-icon" sizes="180x180" href="{{url('pwa_assets/apple-touch-icon.png?v='.env('CACHE_VERSION'))}}">
	<link rel="icon" type="image/png" sizes="32x32" href="{{url('pwa_assets/favicon-32x32.png?v='.env('CACHE_VERSION'))}}">
	<link rel="icon" type="image/png" sizes="194x194" href="{{url('pwa_assets/favicon-194x194.png?v='.env('CACHE_VERSION'))}}">
	<link rel="icon" type="image/png" sizes="192x192" href="{{url('pwa_assets/android-chrome-192x192.png?v='.env('CACHE_VERSION'))}}">
	<link rel="icon" type="image/png" sizes="16x16" href="{{url('pwa_assets/favicon-16x16.png?v='.env('CACHE_VERSION'))}}">
	<link rel="manifest" href="{{url('pwa_assets/site.webmanifest?v='.env('CACHE_VERSION'))}}">
	<link rel="mask-icon" href="{{url('pwa_assets/safari-pinned-tab.svg?v='.env('CACHE_VERSION'))}}" color="#5bbad5">
	<link rel="shortcut icon" href="{{url('favicon.ico?v='.env('CACHE_VERSION'))}}">
	<meta name="apple-mobile-web-app-title" content="NBA Enugu Member Portal">
	<meta name="application-name" content="NBA Enugu Member Portal">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="msapplication-TileImage" content="{{url('pwa_assets/mstile-144x144.png?v='.env('CACHE_VERSION'))}}">
	<meta name="msapplication-config" content="{{url('pwa_assets/browserconfig.xml?v='.env('CACHE_VERSION'))}}">
	<meta name="theme-color" content="#ffffff">
    <link rel="icon" type="image/x-icon" href="{{$meta_image}}" />
	<link rel="stylesheet" href="{{'assets/css/memberDash.css'}}">
	

    <!-- Libs CSS -->
	<link href="{{url('assets/libs/bootstrap-icons/font/bootstrap-icons.css?v='.env('CACHE_VERSION'))}}" rel="stylesheet" media="all">
	<link href="{{url('assets/libs/%40mdi/font/css/materialdesignicons.min.css?v='.env('CACHE_VERSION'))}}" rel="stylesheet" media="all">
	<link href="{{url('assets/libs/simplebar/dist/simplebar.min.css?v='.env('CACHE_VERSION'))}}" rel="stylesheet" media="all">
	<link href="{{url('assets/fonts/font-awesome/css/all.css?v='.env('CACHE_VERSION'))}}" rel="stylesheet" media="all">
	<!-- Theme CSS -->
	<link rel="stylesheet" href="{{url('assets/css/theme.min.css?v='.env('CACHE_VERSION'))}}" media="all">
	<script src="{{url('assets/libs/jquery/dist/jquery.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js?v='.env('CACHE_VERSION'))}}"></script>
    <script src="{{'assets/js/memberDash.js'}}"></script>

	<style>
		/* Works on Firefox */
		* {
			scrollbar-width: thin !important;
			scrollbar-color: #000 transparent !important;
		}

		/* Works on Chrome, Edge, and Safari */
		*::-webkit-scrollbar {
			width: 5px !important;
			height: 5px !important;
		}

		*::-webkit-scrollbar-track {
			background: transparent !important;
		}

		*::-webkit-scrollbar-thumb {
			background-color: #000 !important;
			border-radius: 20px !important;
			border: 3px solid transparent !important;
		}

		.iti, .country-select{
			display: block !important;
		}

       @media screen and (max-width: 400px) 
       {
            .logo-res{
                width: 150px !important;
            }
        
       }

	   @media screen and (max-width: 991px) 
       {
			.w-form-responsive{
				width: 100% !important;
			}
        
       }

       .logo-res{
            width: 200px;
        }

		.nav-link{
			color: white;
			font-weight: bolder;
		}

		.form-switch .form-check-input:checked{
			background-color: #198754;
			--dashui-border-opacity: 1;
			border-color: rgba(var(--dashui-success-rgb),var(--dashui-border-opacity))!important;
		}

		.nav-link:focus, .nav-link:hover {
			color: #d1d6db !important;
		}

		#cover-spin {
			position:fixed;
			width:100%;
			height:100%;
			background-color: rgba(255,255,255,4);
			z-index:999999;
			display:none;
			top: -10px;
		}

		@-webkit-keyframes spin {
			from {-webkit-transform:rotate(0deg);}
			to {-webkit-transform:rotate(360deg);}
		}

		@keyframes spin {
			from {transform:rotate(0deg);}
			to {transform:rotate(360deg);}
		}

		#cover-spin::after {
			content:'';
			display:block;
			position:absolute;
			left:48%;top:40%;
			width:40px;height:40px;
			border-style:solid;
			border-color:black;
			border-top-color:transparent;
			border-width: 4px;
			border-radius:50%;
			-webkit-animation: spin .8s linear infinite;
			animation: spin .8s linear infinite;
		}

		.footer {
            padding: 20px;
            /* Adjust padding to increase height */
            text-align: center;
            width: 100%;
            margin-top: 20px;
        }

		.jFiler-input{
			width: 100% !important;
		}
	</style>

</head>

<body>
	{{csrf_field()}}
	<div id="cover-spin"></div>

    <!-- Flexbox container for aligning the toasts -->
    <!-- <div id="msgNote" aria-live="polite" aria-atomic="true" class="d-flex justify-content-center align-items-center" style="min-height: 200px;">
        <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">Bootstrap</strong>
                <button type="button" class="ms-2 mb-1 btn-close" data-bs-dismiss="toast" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="toast-body">
                Hello, world! This is a toast message.
            </div>
        </div>
    </div> -->

	<main id="main-wrapper" class="main-wrapper">
		<div class="header">
			<!-- navbar -->
			<div class="navbar-custom navbar navbar-expand-lg">
				<div class="container-fluid px-0">
					<a class="navbar-brand d-block d-md-none" href="javascript:;"> <img src="{{url('assets/images/nba-logo-b.png')}}" class="logo-res" alt="Image"> </a>
					<!--Navbar nav -->
					<ul class="navbar-nav navbar-right-wrap ms-lg-auto d-flex nav-top-wrap align-items-center ms-4 ms-lg-0">
						<!-- List -->
						<li class="dropdown ms-2">
							<a class="rounded-circle" href="#!" role="button" id="dropdownUser" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<div class="avatar avatar-md avatar-indicators avatar-online"> 
									<img alt="avatar" src="{{session()->get('user_image')}}" class="rounded-circle"> 
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
								<div class="px-4 pb-0 pt-2">
									<div class="lh-1 ">
										<h5 class="mb-1"> {{session()->get('full_name')}}</h5> 
										<a href="javascript:;" class="text-inherit fs-6">{{strtoupper(session()->get('role'))}}</a> 
									</div>
									<div class=" dropdown-divider mt-3 mb-2"></div>
								</div>
								<ul class="list-unstyled">
									<li>
										<a class="dropdown-item d-flex align-items-center" href="{{$urlHead.'/my-profile'}}"> <i class="me-2 icon-xxs dropdown-item-icon" data-feather="user"></i>My Profile </a>
									</li>
									<li>
										<a class="dropdown-item" href="{{url('auth/logout')}}"> <i class="me-2 icon-xxs dropdown-item-icon" data-feather="power"></i>Sign Out </a>
									</li>
								</ul>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<!-- navbar horizontal -->
		<!-- navbar -->
		<div class="navbar-horizontal nav-dashboard bg-success">
			<div class="container-fluid ">
				<nav class="navbar navbar-expand-lg navbar-default navbar-dropdown p-0 py-lg-2">
					<div class="d-flex d-lg-block justify-content-between align-items-center w-100 w-lg-0 py-2  px-4 px-md-2 px-lg-0"> 
						<span class="d-lg-none text-white">Menu</span>
						<!-- Button -->
						<button class="border-white navbar-toggler collapsed ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-default" aria-controls="navbar-default" aria-expanded="false" aria-label="Toggle navigation"> 
							<span class="bg-white icon-bar top-bar mt-0"></span> 
							<span class="bg-white icon-bar middle-bar"></span> 
							<span class="bg-white icon-bar bottom-bar"></span> 
						</button>
					</div>
					<!-- Collapse -->
					<div class="collapse navbar-collapse  px-6 px-lg-0" id="navbar-default">
						<ul class="navbar-nav">
							<li class="nav-item"> 
								<a class="nav-link" href="{{$urlHead.'/dashboard'}}">
									<i class="fa-duotone fa-grid-horizontal"></i>
									&nbsp;
									Dashboard
								</a>
							</li>

							<li class="nav-item dropdown"> 
								<a class="nav-link dropdown-toggle" href="#" id="navbarDashboard" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-display="static">
									<i class="fa-duotone fa-money-bills"></i>
									&nbsp;
									Payments
								</a>
								<div class="dropdown-menu dropdown-menu-md" aria-labelledby="navbarDropdown">
									<div class="list-group">
										<a class="list-group-item list-group-item-action border-0" href="{{$urlHead.'/payments/make-a-payment'}}">
											<div class="d-flex align-items-center"> <i class="fa-duotone fa-credit-card"></i>
												<div class="ms-3">
													<h5 class="mb-0">Annual Branch Due</h5>
													<p class="mb-0 fs-6">Branch dues, levies etc</p>
												</div>
											</div>
										</a>

                                        <a class="list-group-item list-group-item-action border-0" href="{{route('dinner_dues')}}">
											<div class="d-flex align-items-center"> <i class="fa-duotone fa-utensils"></i>
												<div class="ms-3">
													<h5 class="mb-0">Dinner Dues</h5>
													<p class="mb-0 fs-6">Dinner dues, levies etc</p>
												</div>
											</div>
										</a>


										<a class="list-group-item list-group-item-action border-0" href="{{route('law_week_dues')}}">
											<div class="d-flex align-items-center"> <i class="fa-duotone fa-calendar-week"></i>
												<div class="ms-3">
													<h5 class="mb-0">Law Week Payment</h5>
													<p class="mb-0 fs-6">Law Week dues, levies etc</p>
												</div>
											</div>
										</a>


										<a class="list-group-item list-group-item-action border-0" href="{{route('building_levy')}}">
											<div class="d-flex align-items-center"> <i class="fa-duotone fa-building"></i>
												<div class="ms-3">
													<h5 class="mb-0">Building Levy</h5>
													<p class="mb-0 fs-6">Building levies etc</p>
												</div>
											</div>
										</a>


										<a class="list-group-item list-group-item-action border-0" href="{{$urlHead.'/payments/manage-transactions'}}">
											<div class="d-flex align-items-center"> <i class="fa-duotone fa-money-bill-transfer"></i>
												<div class="ms-3">
													<h5 class="mb-0">
														Manage Transactions 
													</h5>
													<p class="mb-0 fs-6">Track all your payments</p>
												</div>
											</div>
										</a>
									</div>
								</div>
								
							</li>

							<li class="nav-item"> 
								<a class="nav-link" href="{{$urlHead.'/explore-members'}}">
									<i class="fa-duotone fa-user-magnifying-glass"></i>
									&nbsp;
									Explore Members
								</a>
							</li>

							<li class="nav-item"> 
								<a class="nav-link" href="{{$urlHead.'/explore-firms'}}">
									<i class="fa-duotone fa-buildings"></i>
									&nbsp;
									Explore Firms
								</a>
							</li>

							<li class="nav-item"> 
								<a class="nav-link" href="{{$urlHead.'/branch-meetings'}}">
									<i class="fa-duotone fa-users-viewfinder"></i>
									&nbsp;
									Branch Meetings
								</a>
							</li>

							<li class="nav-item"> 
								<a class="nav-link" href="{{$urlHead.'/docs'}}">
									<i class="fa-duotone fa-folder-open"></i>
									&nbsp;
									Access Documents
								</a>
							</li>

							<li class="nav-item"> 
								<a class="nav-link" href="{{$urlHead.'/elections'}}">
									<i class="fa-duotone fa-flag"></i>
									&nbsp;
									Branch Elections
								</a>
							</li>
							
							<!-- <li class="nav-item dropdown">
								<a class="nav-link" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i data-feather="more-horizontal" class="icon-xxs"></i> </a>
								<div class="dropdown-menu dropdown-menu-md" aria-labelledby="navbarDropdown">
									<div class="list-group">
										<a class="list-group-item list-group-item-action border-0" href="../docs/index.html">
											<div class="d-flex align-items-center"> <i data-feather="file-text" class=" icon-sm text-primary"></i>
												<div class="ms-3">
													<h5 class="mb-0">Documentations</h5>
													<p class="mb-0 fs-6"> Browse the all documentation </p>
												</div>
											</div>
										</a>
										<a class="list-group-item list-group-item-action border-0" href="../docs/changelog.html">
											<div class="d-flex align-items-center"> <i data-feather="layers" class=" icon-sm text-primary"></i>
												<div class="ms-3">
													<h5 class="mb-0">
														Changelog <span class="text-primary ms-1">v1.0.0</span>
													</h5>
													<p class="mb-0 fs-6">See what's new</p>
												</div>
											</div>
										</a>
									</div>
								</div>
							</li> -->


						</ul>
					</div>
				</nav>
			</div>
		</div>

		@yield('content')

		<footer class="footer bg-dark text-white">
            (c) {{date('Y')}} NBA Enugu Member Portal | Developed & Managed by <a style="text-decoration: underline !important; color:white" href="https://teranium.co" target="_blank" rel="noopener noreferrer">Teranium Co</a>
        </footer>

	</main>
    <!-- Libs JS -->
	<script src="{{url('assets/libs/feather-icons/dist/feather.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/libs/simplebar/dist/simplebar.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<!-- Theme JS -->
	<script src="{{url('assets/js/theme.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/libs/jsvectormap/dist/js/jsvectormap.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/libs/jsvectormap/dist/maps/world.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/libs/apexcharts/dist/apexcharts.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/js/vendors/chart.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/js/vendors/counter.js?v='.env('CACHE_VERSION'))}}"></script>
	<link rel="stylesheet" type="text/css" href="{{url('iziToast/css/iziToast.min.css')}}">
	<script src="{{url('iziToast/js/iziToast.min.js')}}" type="text/javascript"></script>

    <script>
        $(document).ready(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN' : $('input[name="_token"]').val()
                }
            });

            <?php if(Session::has('message')){?>
            <?php echo session('message')?>
            <?php }?>
        })

        function showMsgNote(type, body) {
            if (type == 'success') {
                iziToast.success({
                    title: body,
                    position: 'topCenter',
                    theme: 'light',
                    timeout: 20000,
                });
            } else {
                iziToast.error({
                    title: body,
                    position: 'topCenter',
                    theme: 'light',
                    timeout: 20000,
                });
            }
            
        }


        function printErrorMsg (msg) {
            var errorText = "";
            $.each( msg, function( key, value ) {
            errorText += '<li>'+value+'</li>';
            });

            iziToast.error({
                title: errorText,
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });
        }

        function numberWithCommas(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

    </script>


</body>

</html>