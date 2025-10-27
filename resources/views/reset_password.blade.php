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
						<p class="mb-6">Put your new password below, to regain access to your dashboard.</p>
					</div>
					<!-- Form -->
					<form id="login-form">
						<!-- Username -->
                        <input type="hidden" name="email" value="{{$email}}">
                        <input type="hidden" name="resetToken" value="{{$resetToken}}">
						<div class="mb-3 form-password-toggle">
							<label for="password" class="form-label">New Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control" name="password" placeholder="Enter new password " required=""> 
                                <span class="input-group-text" style="cursor:pointer"><i class="fa-duotone fa-eye-slash"></i></span>
                            </div>
                        </div>

                        <div class="mb-3 form-password-toggle">
							<label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password_confirmation" class="form-control" name="password_confirmation" placeholder="Re-enter new password " required=""> 
                                <span class="input-group-text" style="cursor:pointer"><i class="fa-duotone fa-eye-slash"></i></span>
                            </div>
                        </div>

						<div>
							<!-- Button -->
							<div class="d-grid">
								<button type="submit" id="login-submit" class="btn btn-success">Reset Password</button>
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
            url: "{{url('auth/reset-password')}}",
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
                            window.location="{{url('auth/login')}}";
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