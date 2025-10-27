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
						<p class="mb-6">Don't worry, we'll send you an email to reset your password.</p>
					</div>
					<!-- Form -->
					<form id="login-form">
						<!-- Username -->
						<div class="mb-3">
							<label for="email" class="form-label">Email</label>
							<input type="email" id="email" class="form-control" name="email" placeholder="Email address here" required=""> 
                        </div>
						<div>
							<!-- Button -->
							<div class="d-grid">
								<button type="submit" id="login-submit" class="btn btn-success">Reset Password</button>
							</div>
							<div class="d-md-flex justify-content-between mt-4">
								<div class="mb-2 mb-md-0"> 
                                    Don't have an account?
                                    <a href="{{url('auth/signup')}}" class="fs-5">
                                        Create User Account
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


<script>
    $(document).ready(function () {
      $('form#login-form').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.post({
            url: "{{url('auth/forgot-password')}}",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend :function(){
                $('form#login-form input').prop('disabled', true);
                $("#login-submit").html("<i class=''>Please wait.....</i>");
                $("#login-submit").attr("disabled","");
                $("#login-submit").removeAttr("type");           
            },
            success: function (response) {
                $('form#login-form input').prop('disabled', false);
                $("#login-submit").html('Sign in');
                $("#login-submit").removeAttr("disabled");
                $("#login-submit").attr("type","submit");
                // console.log(response);

                if($.isEmptyObject(response.error)){
                    // console.log(response);
                    switch(response) {
                        case 'success':
                            $('form#login-form')[0].reset();
                            showMsgNote('success', "Password reset mail sent. Please check your email.");
                            break;
                        default:
                            showMsgNote('error', response);
                    }

                }else{
                    printErrorMsg(response.error);
                }
            }
        })
      })
    })

</script>
@endsection