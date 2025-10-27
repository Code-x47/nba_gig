@extends('layouts/member_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;?>


<div class="app-content-area">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class=" mb-5">
                    <h3 class="mb-0 ">Edit My Profile</h3> 
                </div>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                <div class="card rounded-bottom roundexd-0 smooth-shadow-sm mb-5 p-3">
                    <form id="profile-form" class="row g-3" enctype="multipart/form-data">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-center gap-4 mt-3">
                                <img src="<?php echo ($user->image == null) ? url('assets/images/user-male-circle.png') : url('storage/accounts_img/'.$user->image) ; ?>" alt="user-avatar" class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
                                <div class="button-wrapper">
                                    <label for="upload" class="btn btn-dark me-2 mb-4" tabindex="0">
                                        <span class="d-none d-sm-block">Select Photo</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload" name="user_image" class="account-file-input" capture="environment" hidden accept="image/png, image/jpeg" />
                                    </label>
                                    <button type="button" class="btn btn-secondary-soft account-image-reset mb-4">
                                        <i class="bx bx-reset d-block d-sm-none"></i>
                                        <span class="d-none d-sm-block">Reset</span>
                                    </button>

                                    <p class="text-muted mb-0">Allowed JPG, JPEG or PNG.</p>
                                </div>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="col-6">
                            <label class="form-label">Email</label>
                            <input type="text" class="form-control" value="{{$user->email}}" disabled>
                        </div>

                        <div class="col-3">
                            <label class="form-label">Year of Call</label>
                            <input type="text" class="form-control" value="{{$user->year_of_call}}" disabled>
                        </div>

                        <div class="col-3">
                            <label class="form-label">Supreme Court Number</label>
                            <div class="input-group"> 
                                <span class="input-group-text" id="inputGroupPrepend">SCN</span>
                                <input type="text" id="sc_number" class="form-control" value="{{$user->sc_number}}" name="sc_number" placeholder="000123">
                            </div>
                        </div>

                        <div class="col-6">
                            <label class="form-label">First name</label>
                            <input type="text" class="form-control" name="first_name" value="{{$user->first_name}}" placeholder="" required="">
                        </div>

                        <div class="col-6">
                            <label class="form-label">Last name</label>
                            <input type="text" class="form-control" name="last_name" value="{{$user->last_name}}" placeholder="" required="">
                        </div>

                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" value="{{$user->phone}}" class="form-control phone"> 
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="last_name">Gender</label>
                            <div class="d-md-flex justify-content-betweenx">
                                <div class="form-check me-3">
                                    <input class="form-check-input" <?php echo ($user->gender=='Male') ? 'checked' : '' ; ?> type="radio" name="gender" value="Male" id="male">
                                    <label class="form-check-label" for="male"> Male </label>
                                </div>
                                <div class="form-check ">
                                    <input class="form-check-input" <?php echo ($user->gender=='Female') ? 'checked' : '' ; ?> type="radio" name="gender" value="Female" id="female">
                                    <label class="form-check-label" for="female"> Female </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Residential Address</label>
                            <textarea name="residential_address" class="form-control" id="" cols="30" rows="0" placeholder="E.g 123 Easy street, behind beautiful building, city, state, country." required="">{{$user->residential_address}}</textarea>
                        </div>

                        <div class="col-6">
                            <label class="form-label">University Attended</label>
                            <input type="text" class="form-control" name="university_attended" value="{{$user->university_attended}}" placeholder="" required="">
                        </div>

                        <div class="col-6">
                            <label class="form-label">Year of Graduation</label>
                            <input type="text" class="form-control" name="year_of_graduation" value="{{$user->year_of_graduation}}" placeholder="" required="">
                        </div>

                        @if($user->other_firm != null)

                            <div class="col-12">
                                <label class="form-label">Law Firm</label>
                                <select name="firm" id="firm" class="form-select year">
                                    <option value="">-- Select</option>
                                    <option @if($user->other_firm != null) selected @endif value="Other">Other (if your firm is not amongst the list)</option>
                                    <?php foreach ($firms as $value) {?>
                                    <option @if($value->id == $user->firm_id) selected @endif value="{{$value->id}}" >{{$value->name}}</option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="other_firm"> Other Firm</label>
                                <input type="text" id="other_firm" value="<?php echo ($user->other_firm == null) ? 'N/A' : $user->other_firm ; ?>" name="other_firm" class="form-control" placeholder="Enter the name of your firm"> 
                            </div>
                        @else
                            <div class="col-12">
                                <label class="form-label">Law Firm</label>
                                <select name="firm" id="firm" class="form-select year">
                                    <option value="">-- Select</option>
                                    <option value="Other">Other (if your firm is not amongst the list)</option>
                                    <?php foreach ($firms as $value) {?>
                                    <option @if($value->id == $user->firm_id) selected @endif value="{{$value->id}}" >{{$value->name}}</option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3 col-md-12 d-none other_firm">
                                <label class="form-label" for="other_firm"> Other Firm</label>
                                <input type="text" id="other_firm" name="other_firm" class="form-control" placeholder="Enter the name of your firm"> 
                            </div>
                        @endif

                        <div class="text-center">
                            <button type="submit" id="profile-submit" class="btn btn-dark"><i class="fa-duotone fa-floppy-disk me-1"></i> Save  </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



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

        let uploadedAvatar = document.getElementById("uploadedAvatar");
        let account_file_input = document.querySelector(".account-file-input"),
            account_image_reset = document.querySelector(".account-image-reset");
        if(uploadedAvatar) {
            let e = uploadedAvatar.src;
            account_file_input.onchange = () => {
                account_file_input.files[0] && (uploadedAvatar.src = window.URL.createObjectURL(account_file_input.files[0]))
            }, account_image_reset.onclick = () => {
                account_file_input.value = "", uploadedAvatar.src = e
            }
        }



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
       
        let profileForm = document.getElementById('profile-form');
        profileForm.addEventListener('submit', profileCallback, true);

        function profileCallback(event) {
            event.preventDefault();
            var form = $('form#profile-form')[0]
            var formData = new FormData(form);

            // if (!/^\d/.test($("#sc_number").val())) {
            //     return; // Prevent form submission
            // }

            $.post({
                url: "{{$urlHead.'/my-profile/edit'}}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend :function(){
                    $('form#profile-form input').prop('disabled', true);
                    $('form#profile-form select').prop('disabled', true);
                    $("#profile-submit").html("<i class=''>Please wait.....</i>");
                    $("#profile-submit").attr("disabled","");
                    $("#profile-submit").removeAttr("type");           
                },
                success: function (response) {
                    $('form#profile-form input').prop('disabled', false);
                    $('form#profile-form select').prop('disabled', false);
                    $("#profile-submit").html('<i class="fa-duotone fa-floppy-disk me-1"></i> Save');
                    $("#profile-submit").removeAttr("disabled");
                    $("#profile-submit").attr("type","submit");
                    // console.log(response);

                    if($.isEmptyObject(response.error)){
                        // console.log(response);
                        switch(response) {
                            case 'success':
                                window.location = "";
                                break;
                            default:
                                iziToast.error({
                                    title: response,
                                    position: 'topCenter',
                                    theme: 'light',
                                    timeout: 20000,
                                });
                        }

                    }else{
                        printErrorMsg(response.error);
                    }
                }
            })
        }

    })
</script>

<link href="{{url('intl-tel-input/build/css/intlTelInput.css')}}" rel="stylesheet"> 
<script src="{{url('intl-tel-input/build/js/intlTelInput.js')}}"></script>
@endsection