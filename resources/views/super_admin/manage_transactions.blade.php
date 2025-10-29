@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;

$ptypes = [
    'ABD'=>'Annual Branch Dues',
    'LWD' => 'Law Week Dues',
     'DD' => 'Dinner Dues',
     'BL' => 'Building Levy',
    'OP'=>'Other Payments'
];

?>

<!-- Page Content -->
<div id="app-content">
	<!-- Container fluid -->
	<div class="app-content-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-12">
					<!-- Page header -->
					<div class="mb-4">
						<h3 class="mb-0 ">Manage Transactions</h3> 
                    </div>
				</div>
			</div>
			<div>
                <div class="row">
                    <div class="col-12 col-md-6 mb-5">
                        <div class="card card-lift">
                            <div class="card-body row">
                                <div class="col-9"> 
                                    <span class="fw-semi-bold">Total Transactions</span>
                                    <h3 class="mb-0 mt-1 fw-bold ">
                                        <span class="counter-value" data-target="{{$transactions->total()}}"></span>
                                    </h3> 
                                </div>

                                <div class="col-3 ">
                                    <div class="float-end icon-shape icon-md bg-warning-soft rounded-3">
                                        <i class="fa-duotone fa-hourglass-clock"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 mb-5">
                        <div class="card card-lift">
                            <div class="card-body row">
                                <div class="col-9"> 
                                    <span class="fw-semi-bold">Transaction Value</span>
                                    <h3 class="mb-0 mt-1 fw-bold ">
                                        ₦<span class="counter-value" data-target="{{$sumTxn}}"></span>
                                    </h3> 
                                </div>

                                <div class="col-3 ">
                                    <div class="float-end icon-shape icon-md bg-info-soft rounded-3">
                                        <i class="fa-duotone fa-money-bills"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
				<!-- row -->
				<div class="row">
					<div class="col-12">
						<!-- card -->
						<div class="card mb-4" id="contact-list">
							<div class="card-header">
                                <div class="row g-2">
                                    <div class="col-lg-5 col-md-12 d-grid d-lg-block">
                                        <form action="#" class="w-form-responsive" style="width:80%">
                                            <div class="input-group ">
                                                <input style="font-size: 12px;" class="form-control rounded-3 search" name="search" type="search" value="" id="searchInput" placeholder="<?php echo ($search==null) ? 'Search by Txn Number or Member Name' : "Searched for % $search %" ; ?>"> 
                                                <span class="input-group-append">
                                                    <button class="btn  ms-n10 rounded-0 rounded-end" type="button">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" class="feather feather-search text-dark">
                                                        <circle cx="11" cy="11" r="8"></circle>
                                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                                        </svg>
                                                    </button>
                                                </span> 
                                            </div>
                                        </form> 
                                    </div>
                                    
                                    <div class="col-lg-2 col-md-6 col-sm-6">
                                        <select style="font-size: 12px;" id="viewing_type" class="form-select">
                                            <option selected="">Viewing Type</option>
                                            <option <?php echo ($viewing_type=='all') ? 'selected' : '' ; ?> value="all">All Transactions</option>
                                            <option <?php echo ($viewing_type=='my') ? 'selected' : '' ; ?> value="my">My Transactions</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <select style="font-size: 12px;" id="payment_type" class="form-select">
                                            <option selected="">All Payment Type</option>
                                            <option <?php echo ($payment_type=='ABD') ? 'selected' : '' ; ?> value="ABD">Annual Branch Dues</option>
                                            <option <?php echo ($payment_type=='LWD') ? 'selected' : '' ; ?> value="LWD">Law Week Dues</option>
                                            <option <?php echo ($payment_type=='DD') ? 'selected' : '' ; ?> value="DD">Dinner Dues</option>
                                            <option <?php echo ($payment_type=='BL') ? 'selected' : '' ; ?> value="BL">Building Levy</option>
                                            <option <?php echo ($payment_type=='OP') ? 'selected' : '' ; ?> value="OP">Other Payments</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-2 col-12 d-flex">
                                        <div class="dropdown w-100"> 
                                            <a class="btn btn-outline-white w-100" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fa-duotone fa-file-export"></i>
                                                Export
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-end" style="">
                                                <li><a class="dropdown-item" href="#"><i class="fa-duotone fa-print me-1"></i> Print</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="fa-duotone fa-file-pdf me-1"></i> PDF</a></li>
                                            </ul>
                                        </div>
                                    </div>

                                </div>                                
							</div>
							<div class="card-body">
								<div class="table-responsive table-card" style="height: 70vh!important;">
								<?php if (count($transactions)) {?>
									<table class="table text-nowrap mb-0 table-centered">
										<thead class="table-light">
											<tr>
												<!-- <th class=" pe-0  ">
													<div class="form-check">
														<input class="form-check-input" type="checkbox" value="" id="checkAll">
														<label class="form-check-label" for="checkAll"> </label>
													</div>
												</th> -->
												<th colspan="2" class="sort"><span class="float-end">Txn ID</span></th>
												<th class="xps-1 sort">Name</th>
												<th class="sort">Amount</th>
												<th class="sort">Payment <br> Type</th>
												<th class="sort">Date Paid</th>
												<th class="sort"><span class="float-end">Status</span></th>
											</tr>
										</thead>
										<tbody class="list contact-list-container">
                                            <?php
											$page = isset($_GET['page']) && $_GET['page'] > 1 ? (int)$_GET['page'] : 1;
                                            $count = (25 * $page) - 24;

                                            foreach ($transactions as $txn) {
                                                ?>
											<tr>
												<!-- <td class="pe-0">
													<div class="form-check">
														<input class="form-check-input" type="checkbox" value="" id="contactCheckbox2">
														<label class="form-check-label" for="contactCheckbox2"> </label>
													</div>
												</td> -->
												<td class="id"><span class="float-start">{{$count}}</span></td>
                                                <td class="">
                                                    <a href="{{$urlHead.'/payments/receipt/'.$txn->transaction_id}}"><span class="float-end badge badge-dark-soft text-dark">#{{$txn->transaction_id}}</span></a>
                                                </td>
												<td class="xps-1">
													<div class="d-flex align-items-center">
														<a href="javascript:;"><img src="<?php echo ($txn->image == null) ? url('assets/images/user-male-circle.png') : url('storage/accounts_img/'.$txn->image) ; ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
														<div class="ms-2">
															<h5 class="mb-0">
																<a href="javascript:;" class="text-inherit name view-item-btn">{{ucwords(strtolower($txn->first_name))}} {{ucwords(strtolower($txn->last_name))}}</a>
															</h5> 
															<span>SCN<?php echo ($txn->sc_number == null) ? '000000' : $txn->sc_number ; ?> • {{$txn->year_of_call}}</span>
														</div>
													</div>
												</td>
												<td>₦{{number_format($txn->amount)}}</td>
												<td>
                                                    <div class="ms-2">
                                                        <p class="mb-0">
                                                            {{$ptypes[$txn->type]}}
                                                        </p> 
                                                        @if($txn->type == 'OP')
                                                            <i class="fa-duotone fa-chevron-right"></i>
                                                            <span>{{Controller::getFee($txn->fee_id,'name')}}</span>
                                                        @endif
                                                        @if($txn->type == 'ABD')
                                                            <i class="fa-duotone fa-chevron-right"></i>
                                                            <span>{{$txn->abd_year}}</span>
                                                        @endif
                                                    

                                                        @if($txn->type == 'LWD')
                                                        <span>{{$txn->abd_year}}</span>
                                                        @endif

                                                        @if($txn->type == 'DD')
                                                        <span>{{$txn->abd_year}}</span>
                                                        @endif


                                                        @if($txn->type == 'BL')
                                                        <span>{{$txn->abd_year}}</span>
                                                        @endif

                                                    </div>
                                                </td>
												<td>{{date('d-M-Y • h:i a', strtotime($txn->created_at))}}</td>
												<td class="status">
                                                    <span class="float-end">
                                                        @if($txn->status == '1')
                                                            <span class="badge badge-success-soft me-1">Paid</span>
                                                        @else
                                                            <span class="badge badge-danger-soft me-1">Not Paid</span>
                                                        @endif
                                                    </span>
												</td>
												
											</tr>
											<?php $count++;}?>
										</tbody>
									</table>
									<?php }else{?>

									<?php }?>
								</div>
							</div>
							<div class="card-footer d-md-flex justify-content-between align-items-center "> 
								{{ $transactions->appends(['search' => $_GET['search'] ?? '' ])->links() }}
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<script>
    $(document).ready(function () {
        $('#viewing_type').change(function () {
            if ($(this).val() == 'Viewing Type') {return;}
            window.location="{{$urlHead.'/payments/manage-transactions'}}/"+$(this).val();
        })

        $('#payment_type').change(function () {
            var pt = $(this).val();
            if ($(this).val() == 'All Payment Type') {
                var pt = '';
            }
            if ($('#viewing_type').val() == 'Viewing Type') {
                window.location="{{$urlHead.'/payments/manage-transactions'}}/all/"+pt;
            }else{
                window.location="{{$urlHead.'/payments/manage-transactions'}}/"+$('#viewing_type').val()+'/'+pt;
            }
        })
    })
</script>
@endsection