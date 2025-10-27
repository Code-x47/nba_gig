<!DOCTYPE html>
<html lang="en" data-layout="horizontal">

<head>
<meta charset="utf-8" />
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

    <!-- Libs CSS -->
	<link href="{{url('assets/libs/bootstrap-icons/font/bootstrap-icons.css?v='.env('CACHE_VERSION'))}}" rel="stylesheet">
	<link href="{{url('assets/libs/%40mdi/font/css/materialdesignicons.min.css?v='.env('CACHE_VERSION'))}}" rel="stylesheet">
	<link href="{{url('assets/libs/simplebar/dist/simplebar.min.css?v='.env('CACHE_VERSION'))}}" rel="stylesheet">
	<link href="{{url('assets/fonts/font-awesome/css/all.css?v='.env('CACHE_VERSION'))}}" rel="stylesheet">
	<!-- Theme CSS -->
	<link rel="stylesheet" href="{{url('assets/css/theme.min.css?v='.env('CACHE_VERSION'))}}">
	<script src="{{url('assets/libs/jquery/dist/jquery.min.js?v='.env('CACHE_VERSION'))}}"></script>

<!-- 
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

       @media screen and (max-width: 300px) 
       {
            .logo-res{
                width: 212px !important;
            }
        
       }

       .logo-res{
            width: 300px;
        }

        body{
            background: 
                url('<?php echo url('assets/images/1.png');?>') no-repeat right bottom, 
                url('<?php echo url('assets/images/3.png');?>') no-repeat left top, var(--dashui-body-bg);
        }
	</style> -->
</head>

<body>
	<!-- Error page -->
	<main class="container min-vh-100 d-flex justify-content-center
      align-items-center">
		<!-- row -->
		<div class="row">
			<!-- col -->
			<div class="col-12">
				<!-- content -->
				<div class="text-center">
					<div class="mb-3">
					<!-- text -->
                    <i class="fa-duotone fa-user-slash" style="font-size: 70px;"></i>
					<h3 class="display-6 ">Oops! Your member account is disabled.</h3>
					<p class="mb-4">Your account will be verified within 24 - 48hrs after registration. Kindly contact Admin if your account is still disabled after this period.</p>
					<!-- <a href="{{url()->previous()}}" class="btn btn-success"> <i class="fa-duotone fa-chevrons-left"></i> Go Back</a>  -->
					<a href="{{url('auth/logout')}}" class="btn btn-dark"> Logout <i class="fa-duotone fa-right-from-bracket"></i>  </a> 
                </div>
			</div>
		</div>
	</main>
	<!-- Scripts -->
	<!-- Libs JS -->
	<!-- Libs JS -->
	<script src="{{url('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/libs/feather-icons/dist/feather.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/libs/simplebar/dist/simplebar.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<!-- Theme JS -->
	<script src="{{url('assets/js/theme.min.js?v='.env('CACHE_VERSION'))}}"></script>

	<link rel="stylesheet" type="text/css" href="{{url('iziToast/css/iziToast.min.css')}}">
	<script src="{{url('iziToast/js/iziToast.min.js')}}" async="async" type="text/javascript"></script>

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

            showMsgNote('error', errorText);
        }

        function numberWithCommas(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

    </script>
</body>

</html>