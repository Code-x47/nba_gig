@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;?>


<div class="app-content-area">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                <div class="card rounded-bottom rounded-0 smooth-shadow-sm mb-5">
                    <div class="d-md-flex align-items-center justify-content-between pt-4 pb-6 px-4">
                        <div class="d-flex align-items-center">
                            <!-- avatar -->
                            <div class="avatar-xxl me-2 position-relative d-flex justify-content-end align-items-end">
                                <img src="<?php echo ($user->image == null) ? url('assets/images/user-male-circle.png') : url('storage/accounts_img/'.$user->image) ; ?>" class="avatar-xxl rounded-circle border border-2 " alt="Image">
                            </div>
                            <!-- text -->
                            <div class="lh-1">
                                <h2 class="mb-0">
                                    {{$user->first_name}} {{$user->last_name}}
                                </h2>
                                <p class="mb-0 d-block">
                                    SCN<?php echo ($user->sc_number == null) ? '000000' : $user->sc_number ; ?> 
                                    • {{$user->year_of_call}}
                                </p>
                            </div>
                        </div>
                        <div class="mt-md-0 mt-5">
                            @if($user->is_san == 1)
                            <span class="badge bg-warning text-dark p-2"><i class="fa-duotone fa-star me-1"></i> SAN</span>
                            @endif
                        </div>
                    </div>

                    <!-- nav -->
                    <ul class="nav nav-lt-tab px-4" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{$urlHead.'/my-profile'}}">Overview</a> 
                        </li>
                        <li class="nav-item"> <a class="nav-link" href="{{$urlHead.'/my-profile'}}?v=transactions">Transactions</a> </li>
                    </ul>
                    
                </div>
            </div>
        </div>
        <!-- content -->
        <div>
            <!-- row -->
            <div class="row">
                <div class="col-xl-6 col-lg-12 col-md-12 col-12 mb-5">
                    <!-- card -->
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="text-uppercase">Email</h5>
                            <!-- text -->
                            <p class="mt-2 mb-6">
                                <?php echo ($user->email == null) ? 'N/A' : $user->email ; ?>
                            </p>
                            <!-- row -->
                            <div class="row">
                                <div class="col-6 mb-5">
                                    <h5 class="text-uppercase">Phone</h5>
                                    <p class="mb-0"><?php echo ($user->phone == null) ? 'N/A' : $user->phone ; ?></p>
                                </div>
                                <div class="col-6 mb-5">
                                    <h5 class="text-uppercase">
                                        Gender
                                    </h5>
                                    <p class="mb-0"><?php echo ($user->gender == null) ? 'N/A' : $user->gender ; ?></p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 mb-5">
                                    <h5 class="mb-1">Residential Address</h5>
                                    <p class="text-muted mb-0 fs-5 text-muted"> <?php echo ($user->residential_address == null) ? 'N/A' : $user->residential_address ; ?> </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6 mb-5">
                                    <h5 class="text-uppercase">user type</h5>
                                    @if($user->role == 'sa')
                                        <p class="mb-0">Super Admin</p>
                                    @elseif($user->role == 'a')
                                        <p class="mb-0">Admin</p>
                                    @else
                                        <p class="mb-0">Member</p>
                                    @endif

                                </div>
                                <div class="col-6 mb-5">
                                    <h5 class="text-uppercase">
                                        Member status
                                    </h5>
                                    @if($user->status == 1)
                                        <span class="badge badge-success-soft py-3 px-4">
                                            <i class="fa-duotone fa-user-check me-1"></i> Enabled
                                        </span>
                                    @else
                                        <span class="badge badge-danger-soft py-3 px-4">
                                            <i class="fa-duotone fa-user-slash me-1"></i> Disabled
                                        </span>
                                    @endif
                                </div>
                            </div>

                            

                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12 col-12 mb-5">
                    <!-- card -->
                    <div class="card mb-5 h-100">
                        <div class="card-body">
                            <!-- card title -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="d-flex align-items-center">
                                    <!-- text -->
                                    <div class="ms-3">
                                        <h5 class="mb-1">University Attended</h5>
                                        <p class="text-muted mb-0 fs-5 text-muted"> <?php echo ($user->university_attended == null) ? 'N/A' : $user->university_attended ; ?> </p>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="d-flex align-items-center">
                                    <!-- text -->
                                    <div class="ms-3">
                                        <h5 class="mb-1">Year of Graduation</h5>
                                        <p class="text-muted mb-0 fs-5 text-muted"> <?php echo ($user->year_of_graduation == null) ? 'N/A' : $user->year_of_graduation ; ?> </p>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="d-flex align-items-center">
                                    <!-- text -->
                                    <div class="ms-3">
                                        <h5 class="mb-1">Law Firm</h5>
                                        <p class="text-muted mb-0 fs-5 text-muted"> 
                                        @if($user->firm_id == null)
                                            <?php echo ($user->other_firm == null) ? 'N/A' : $user->other_firm ; ?>
                                        @else
                                            {{Controller::getFirm($user->firm_id,'name')}}
                                        @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
                
            </div>
        </div>

        <div class="text-center">
            <a href="{{$urlHead.'/my-profile/edit'}}" class="btn btn-dark"><i class="fa-duotone fa-user-pen me-1"></i> Edit Profile  </a>
        </div>

    </div>
</div>

@endsection