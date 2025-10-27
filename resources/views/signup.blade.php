@extends('layouts/auth_layout')

@section('content')

<style>
    .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
        background-color: #198754 !important;
        color: var(--dashui-nav-pills-link-active-color);
    }

    .nav-link{
        color:#198754;
    }

    .nav-link:hover{
        color:#198754;
    }
</style>

<main class="container d-flex flex-column">
	<div class="row align-items-center justify-content-center g-0 min-vh-100">
        <div class="col-12 col-md-8 col-lg-6 col-xxl-6 py-8 py-xl-0">
            <div class="card">
                <div class="card-body">
                    <div class="mb-4">
						<a href="javascript:;"><img src="{{url('assets/images/nba-logo-b.png')}}" class="mb-2 logo-res" alt="Image"></a>
                        <h3>Member Registration</h3>
					</div>
                    <form id="signup-form">
                        <div id="basicwizard">
                            <ul class="nav nav-pills nav-justified form-wizard-header mb-4">
                                <li class="nav-item">
                                    <a href="#basictab1" data-bs-toggle="tab" data-toggle="tab" class="nav-link rounded-0 py-2"> <i class="fa-duotone fa-user-check font-18 align-middle me-1"></i> <span class="d-none d-sm-inline">Bio Info</span> </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#basictab2" data-bs-toggle="tab" data-toggle="tab" class="nav-link rounded-0 py-2"> <i class="fa-duotone fa-user-tie font-18 align-middle me-1"></i> <span class="d-none d-sm-inline">Profession</span> </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#basictab3" data-bs-toggle="tab" data-toggle="tab" class="nav-link rounded-0 py-2"> <i class="fa-duotone fa-user-lock font-18 align-middle me-1"></i> <span class="d-none d-sm-inline">Access Info</span> </a>
                                </li>
                            </ul>
                            <hr>
                            <div class="tab-content b-0 mb-0">
                                <div class="tab-pane" id="basictab1">
                                    <div class="row">
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="first_name">First name</label>
                                            <input type="text" id="first_name" name="first_name" class="form-control" placeholder="John"> 
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="last_name">Last name</label>
                                            <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Doe"> 
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="phone">Phone</label>
                                            <input type="text" id="phone" name="phone" class="form-control phone"> 
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="last_name">Gender</label>
                                            <div class="d-md-flex justify-content-betweenx">
                                                <div class="form-check me-3">
                                                    <input class="form-check-input" type="radio" name="gender" value="Male" id="male">
                                                    <label class="form-check-label" for="male"> Male </label>
                                                </div>
                                                <div class="form-check ">
                                                    <input class="form-check-input" type="radio" name="gender" value="Female" id="female">
                                                    <label class="form-check-label" for="female"> Female </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end row -->
                                    <ul class="list-inline wizard mb-0">
                                        <li class="next list-inline-item float-end"> <a href="javascript:void(0);" class="btn btn-dark">Next <i class="fa-duotone fa-arrow-right ms-1"></i></a> </li>
                                    </ul>
                                </div>
                                <div class="tab-pane" id="basictab2">
                                    <div class="row">
                                       <div class="mb-3 col-12">
                                            <label class="form-label" for="sc_number">Supreme Court Number</label>
                                            <div class="input-group"> 
                                                <span class="input-group-text" id="inputGroupPrepend">SCN</span>
                                                <input type="text" class="form-control" id="sc_number" aria-describedby="inputGroupPrepend" name="sc_number" placeholder="000123">
                                            </div>
                                        </div>

                                        <div class="mb-3 col-md-8">
                                            <label class="form-label" for="university_attended">University Attended</label>
                                            <input type="text" id="university_attended" name="university_attended" class="form-control" placeholder="ABC University"> 
                                        </div>

                                        <div class="mb-3 col-md-4">
                                            <label class="form-label" for="year_of_graduation">Year of Graduation</label>
                                            <input type="number" id="year_of_graduation" name="year_of_graduation" class="form-control" placeholder="2010"> 
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="year_of_call">Year of Call</label>
                                            <input type="number" id="year_of_call" name="year_of_call" class="form-control" placeholder="2011"> 
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="year_of_call">Are you a SAN?</label>
                                            <div class="d-md-flex justify-content-betweenx">
                                                <div class="form-check me-3">
                                                    <input class="form-check-input" type="radio" name="is_san" value="0" checked id="No">
                                                    <label class="form-check-label" for="No"> No </label>
                                                </div>
                                                <div class="form-check ">
                                                    <input class="form-check-input" type="radio" name="is_san" value="1" id="Yes">
                                                    <label class="form-check-label" for="Yes"> Yes </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3 col-md-12">
                                            <label class="form-label" for="firm">Your Law Firm</label>
                                            <select name="firm" id="firm" class="form-select">
                                                <option value="">Select</option>
                                                <option value="Other">Other (if your firm is not amongst the list)</option>
                                                @if(count($firms))
                                                    @foreach($firms as $firm)
                                                    <option value="{{$firm->id}}">{{$firm->name}}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>

                                        <div class="mb-3 col-md-12 d-none other_firm">
                                            <label class="form-label" for="other_firm"> Other Firm</label>
                                            <input type="text" id="other_firm" name="other_firm" class="form-control" placeholder="Enter the name of your firm"> 
                                        </div>
                                    
                                    </div>
                                    <!-- end row -->
                                    <ul class="pager wizard mb-0 list-inline">
                                        <li class="previous list-inline-item">
                                            <button type="button" class="btn btn-light"><i class="fa-duotone fa-arrow-left me-1"></i> Back</button>
                                        </li>
                                        <li class="next list-inline-item float-end">
                                            <button type="button" class="btn btn-dark">Next <i class="fa-duotone fa-arrow-right ms-1"></i></button>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-pane" id="basictab3">
                                    <div class="row">
                                        <div class="mb-3 col-md-12">
                                            <label class="form-label" for="email"> Email</label>
                                            <input type="email" id="email" name="email" class="form-control" placeholder="john@email.com"> 
                                        </div>
                                        <div class="mb-3 col-md-6 form-password-toggle">
                                            <label class="form-label" for="password"> Password</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password" id="password" name="password" class="form-control" placeholder="**************"> 
                                                <span class="input-group-text" style="cursor:pointer"><i class="fa-duotone fa-eye-slash"></i></span>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-6 form-password-toggle">
                                            <label class="form-label" for="password_confirmation">Confirm Password</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="**************"> 
                                                <span class="input-group-text" style="cursor:pointer"><i class="fa-duotone fa-eye-slash"></i></span>
                                            </div>
                                        </div>
                                        <!-- <div class="col-12">
                                            <div class="mb-3">
                                                <div class="form-check d-inline-block">
                                                    <input type="checkbox" class="form-check-input" id="customCheck1" name="terms_and_condition">
                                                    <label class="form-check-label" for="customCheck1">I agree with the Terms and Conditions</label>
                                                </div>
                                            </div>
                                        </div> -->
                                        <!-- end col -->
                                    </div>
                                    <!-- end row -->
                                    <ul class="pager wizard mb-0 list-inline mt-1">
                                        <li class="previous list-inline-item">
                                            <button type="button" class="btn btn-light"><i class="fa-duotone fa-arrow-left me-1"></i> Back</button>
                                        </li>
                                        <li class="next list-inline-item float-end">
                                            <button type="submit" id="signup-submit" class="btn btn-dark">Submit</button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- tab-content -->
                        </div>
                        <!-- end #basicwizard-->
                    </form>
                </div>
                <!-- end card-body -->
                <div class="p-5">
                    <div class="d-md-flex justify-content-between mt-4">
                        <div class="mb-2 mb-md-0"> 
                            <a href="{{url('/')}}" class="fs-5 text-dark text-decoration-underline">
                                User Login
                            </a> 
                        </div>
                        <div> 
                            <a href="{{url('auth/forgot-password')}}" class="text-inherit fs-5 text-dark text-decoration-underline">
                                Forgot your password?
                            </a> 
                        </div>
                    </div>
                </div>
            </div>
            <!-- end card-->
        </div>
        <!-- end col -->
    </div>
</main>

<script>
    $(document).ready(function () {
        var input = document.querySelector(".phone");
        if($(".phone").length){
            window.intlTelInput(input, {
            // allowDropdown: false,
            initialCountry: "ng",
            hiddenInput: "full_phone",
            utilsScript: "<?php echo url('intl-tel-input/build/js/utils.js') ;?>",
            });
        }

        $("#sc_number").on("input", function () {
            let sc_number = $(this);
            let currentValue = sc_number.val();

            // If the first character is NOT a digit, remove it
            if (!/^\d/.test(currentValue)) {
                sc_number.val(currentValue.replace(/^\D+/, "")); // Remove non-numeric characters at the start
            }
        });

        $("#firm").change(function () {
            // console.log($(this).val())
            if ($(this).val() == 'Other') {
                $(".other_firm").removeClass('d-none');
                $("#other_firm").attr('required','required');
            } else {
                $(".other_firm").addClass('d-none')
                $("#other_firm").removeAttr('required');
            }
        })

		$('form#signup-form').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            // if (!/^\d/.test($("#sc_number").val())) {
            //     return; // Prevent form submission
            // }

            $.post({
                url: "{{url('auth/signup')}}",
                data: formData,

                cache: false,
                contentType: false,
                processData: false,
                beforeSend :function(){
                    $('form#signup-form input').prop('disabled', true);
                    $("#signup-submit").html("<i class=''>Please wait.....</i>");
                    $("#signup-submit").attr("disabled","");
                    $("#signup-submit").removeAttr("type");           
                },
                success: function (response) {
                    $('form#signup-form input').prop('disabled', false);
                    $("#signup-submit").html('Submit');
                    $("#signup-submit").removeAttr("disabled");
                    $("#signup-submit").attr("type","submit");
                    // console.log(response);

                    if($.isEmptyObject(response.error)){
                        // console.log(response);
                        switch(response) {
                            case 'success':
                                window.location = "{{url('signup/success')}}";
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

    $(function() {
        "use strict";
        $("#basicwizard").bootstrapWizard();
    });
</script>

<link href="{{url('intl-tel-input/build/css/intlTelInput.css')}}" rel="stylesheet"> 
<script src="{{url('intl-tel-input/build/js/intlTelInput.js')}}"></script>
<script src="{{url('assets/js/jquery.bootstrap.wizard.min.js')}}"></script>
@endsection