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
					<div class="mb-4">
						<a href="javascript:;"><img src="{{url('assets/images/nba-logo-b.png')}}" class="mb-2 logo-res" alt="Image"></a>
            <h3>Member Portal</h3>
						<p class="mb-6">Please enter your user access.</p>
					</div>
					<!-- Form -->
					<form id="login-form" action="{{route('loginProcess')}}" method="Post">
						<!-- Username -->
             @csrf
						<div class="mb-3">
							<label for="email" class="form-label">Login email</label>
							<input type="email" id="email" class="form-control" name="email" placeholder="Email address here" required=""> 
            </div>
						<!-- Password -->
						<div class="mb-3 form-password-toggle">
							<label for="password" class="form-label">Password</label>
              <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control" name="password" placeholder="**************" required=""> 
                <span class="input-group-text" style="cursor:pointer"><i class="fa-duotone fa-eye-slash"></i></span>
              </div>
            </div>
			
						<div>
							<!-- Button -->
							<div class="d-grid">
								<button type="submit" id="" class="btn btn-success">Sign in</button>
							</div>
							<div class="d-md-flex justify-content-between mt-4">
								<div class="mb-2 mb-md-0"> 
                  <a href="{{url('auth/signup')}}" class="fs-5">
                    Create User Account
                  </a> 
                </div>
								<div> 
                  <a href="{{url('auth/forgot-password')}}" class="text-inherit fs-5">
                    Forgot your password?
                  </a> 
                </div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>



@endsection