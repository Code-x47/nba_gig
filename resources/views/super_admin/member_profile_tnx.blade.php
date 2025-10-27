@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;

$ptypes = [
    'ABD'=>'Annual Branch Dues',
    'OP'=>'Other Payments',
];
?>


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
                        <a class="nav-link" href="{{$urlHead.'/explore-members/profile/'.$user->id}}">Overview</a> 
                        </li>
                        <li class="nav-item"> <a class="nav-link active" href="{{$urlHead.'/explore-members/profile/'.$user->id}}?v=transactions">Transactions</a> </li>
                    </ul>
                    
                </div>
            </div>
        </div>
        <!-- content -->
        <div>
            <!-- row -->
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-5">
                    <?php if (count($transactions)) {?>
                    <?php $count = (!isset($_GET['page'])) ? count($transactions) : ($_GET['page'] == 1 || $_GET['page'] == null) ? count($transactions) : (25*$_GET['page'])-24 ; ; foreach ($transactions as $txn) {?>
                    <div class="card mb-5">
                        <!-- card body -->
                        <div class="card-body">
                            <div class="row justify-content-between align-items-center">
                                <div class="d-flex col-lg-6 col-12 mb-4 mb-lg-0">
                                    <!-- icon -->
                                    <div>
                                        <i class="fa-duotone fa-chevrons-right"></i>
                                        {{$count}}
                                    </div>
                                    <div class="ms-3">
                                        <!-- heading -->
                                        <a href="javascript:;">
                                            <h5 class="mb-1">
                                                <a href="javascript:;"><span class="badge badge-dark-soft text-dark">#{{$txn->transaction_id}}</span></a>
                                            </h5>
                                        </a>
                                        <!-- text -->
                                        <p class="mb-0">
                                            {{$ptypes[$txn->type]}}

                                            @if($txn->type == 'OP')
                                                <i class="fa-duotone fa-chevron-right"></i>
                                                <span>{{Controller::getFee($txn->fee_id,'name')}}</span>
                                            @endif

                                            @if($txn->type == 'ABD')
                                                <i class="fa-duotone fa-chevron-right"></i>
                                                <span>{{$txn->abd_year}}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col">
                                    <!-- amount -->
                                    <span>₦{{number_format($txn->amount)}}</span>
                                    @if($txn->status == '1')
                                        <i class="fa-duotone fa-badge-check text-success"></i>
                                    @else
                                        <i class="fa-duotone fa-circle-xmark text-danger"></i>
                                    @endif

                                </div>
                                <div class="col">
                                    <!-- date and time -->
                                    <span>{{date('d-M-Y • h:i a', strtotime($txn->created_at))}}</span>
                                </div>
                                <!-- <div class="col-auto">
                                    <div class="dropdown dropstart">
                                        <a href="javascript:;" id="dropdownProjectThree" data-bs-toggle="dropdown" class="btn btn-ghost btn-icon btn-sm rounded-circle" aria-haspopup="true" aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical icon-xs"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownProjectThree">
                                            <a class="dropdown-item d-flex align-items-center" href="javascript:;">
                                                <i class="fa-duotone fa-x"></i>
                                                ...
                                            </a>
                                            
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <?php $count--; }?>

                    {{ $transactions->links() }}

                    <?php }else{?>

                    <?php }?>
                </div>
                
            </div>


        </div>


    </div>
</div>



<script>
    $(document).ready(function () {
       
    })
	
</script>
@endsection