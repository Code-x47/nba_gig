@extends('layouts/auth_layout')

@section('content')

<!-- container -->
<main class="container d-flex flex-column">
	<div class="row align-items-center justify-content-center g-0 min-vh-100">
		<div class="col-12 col-md-8 col-lg-6 col-xxl-4 py-8 py-xl-0">
			<!-- Card -->
			<div class="card smooth-shadow-md">
				<!-- Card body -->
				<div class="card-body p-6">
					<div class="mb-4 text-center">
						<a href="javascript:;"><img src="{{url('assets/images/nba-logo-b.png')}}" class="mb-2 logo-res" alt="Image"></a>
                        <h3>Your registration is successful</h3>
						<p class="mb-6">Please check your email <strong>{{ $email }}</strong> to verify your email address & access your dashboard.</p>

                        <a href="{{url('/')}}" class="btn btn-light mb-2">Go to Login</a>
					</div>
					
				</div>
			</div>
		</div>
	</div>
</main>

@endsection