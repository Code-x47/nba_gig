<!DOCTYPE html>
<html lang="en" >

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

        @media screen and (max-width: 768px) 
       {
            /* Pattern BG */
            /* body{
                background: url("{{ url('assets/images/4.webp') }}") !important;
                background-size: contain !important;
            } */
       }
        /* Picture BG */
        /* body{
            background: url("{{ url('assets/images/5.jpg') }}") no-repeat;
            background-size: cover;
        } */

        body{
            background: url("{{ url('assets/images/4.webp') }}") !important;
            background-size: contain !important;
        }
	</style>

</head>

<body>
	{{csrf_field()}}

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


    @yield('content')


    <!-- Libs JS -->
	<script src="{{url('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/libs/feather-icons/dist/feather.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<script src="{{url('assets/libs/simplebar/dist/simplebar.min.js?v='.env('CACHE_VERSION'))}}"></script>
	<!-- Theme JS -->
	<script src="{{url('assets/js/theme.min.js?v='.env('CACHE_VERSION'))}}"></script>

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


            var e = document.querySelectorAll(".form-password-toggle span");	
            null != e &&
                e.forEach(function (e) {
                    e.addEventListener("click", function (t) {
                        t.preventDefault();
                        var n = e.closest(".form-password-toggle"),
                            i = n.querySelector("i"),
                            o = n.querySelector("input");
                        "text" === o.getAttribute("type")
                            ? (o.setAttribute("type", "password"),
                                $(i).removeClass('fa-eye').addClass('fa-eye-slash'))
                            : "password" === o.getAttribute("type") &&
                                (o.setAttribute("type", "text"),
                                $(i).removeClass('fa-eye-slash').addClass('fa-eye'));
                    });
                });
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