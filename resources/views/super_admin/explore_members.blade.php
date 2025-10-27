@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;?>

<!-- Page Content -->
<div id="app-content">
	<!-- Container fluid -->
	<div class="app-content-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-12">
					<!-- Page header -->
					<div class="mb-4">
						<h3 class="mb-0 ">Explore Members - <span class="counter-value" data-target="{{$users->total()}}"></span> <?php echo (isset($status)) ? "($status)" : '' ; ?></h3> 
					</div>
				</div>
			</div>
			<div>
				<div class="card mb-5">
					<div class="row row-cols-xl-2 row-cols-1 row-cols-md-2 g-0">
						<div class="col">
							<div class="card-body ">
								<div class="d-flex justify-content-between align-items-center">
									<div> <span class="fw-semi-bold">Enabled</span>
										<h2 class="mb-0 mt-2 fw-bold counter-value" data-target="{{$activeMembers}}"></h2> 
									</div>
									<div class="icon-shape icon-lg bg-success-soft text-success rounded-3">
										<i class="fa-duotone fa-user-check fs-2"></i>
									</div>
								</div>

								<p class="mb-0"><a href="{{$urlHead.'/explore-members/view-enabled'}}">View</a></p>
							</div>
						</div>
						<div class="col border-start-md">
							<div class="card-body border-top border-top-md-0 ">
								<div class="d-flex justify-content-between align-items-center">
									<div> <span class="fw-semi-bold">Disabled</span>
										<h2 class="mb-0 mt-2 fw-bold counter-value" data-target="{{$inactiveMembers}}"></h2> 
									</div>
									<div class="icon-shape icon-lg bg-danger-soft text-danger rounded-3">
										<i class="fa-duotone fa-user-slash fs-2"></i>
									</div>
								</div>

								<p class="mb-0"><a href="{{$urlHead.'/explore-members/view-disabled'}}">View</a></p>
							</div>
						</div>
					</div>
				</div>
				<!-- row -->
				<div class="row">
					<div class="col-12">
						<!-- card -->
						<div class="card mb-4" id="contact-list">
							<div class="card-header d-lg-flex justify-content-between ">
								<div class="d-grid d-lg-block"> 
									<form action="#">
										<div class="input-group ">
											<input class="form-control rounded-3 search" name="search" type="search" value="" id="searchInput" placeholder="Search"> 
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
								<div class="d-flex mt-3 mt-lg-0">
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
							<?php if (count($users)) {?>
							<div class="card-body">
								<div class="table-responsive table-card" style="height: 70vh!important;">
									<table class="table text-nowrap mb-0 table-centered">
										<thead class="table-light">
											<tr>
												<th colspan="2" class=" pe-0  ">
													<div class="form-check">
														<input class="form-check-input" type="checkbox" value="" id="checkAll">
														<label class="form-check-label" for="checkAll"> </label>
													</div>
												</th>
												<th class="ps-1 sort">Name</th>
												<th class="sort">Contact</th>
												<th class="sort">Status</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody class="list contact-list-container">
											<?php $count = ((!isset($_GET['page'])) ? 1 : ($_GET['page'] == 1 || $_GET['page'] == null)) ? 1 : (25*$_GET['page'])-24 ; ; foreach ($users as $user) {?>
											<tr>
												<td class=" pe-0">
													<div class="form-check">
														<input class="form-check-input" type="checkbox" value="" id="contactCheckbox2">
														<label class="form-check-label" for="contactCheckbox2"> </label>
													</div>
												</td>
												<td class="id">#{{$count}}</td>
												<td class=" ps-1">
													<div class="d-flex align-items-center">
														<a><img src="<?php echo ($user->image == null) ? url('assets/images/user-male-circle.png') : url('storage/accounts_img/'.$user->image) ; ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
														<div class="ms-2">
															<h5 class="mb-0">
																<a class="text-dark">{{ucwords(strtolower($user->first_name))}} {{ucwords(strtolower($user->last_name))}}</a>
															</h5> 
															<span>SCN<?php echo ($user->sc_number == null) ? '000000' : $user->sc_number ; ?> • {{$user->year_of_call}}</span>
														</div>
													</div>
												</td>
												<td class="email_id">
													<div class="d-flex align-items-center">
														<div class="ms-2">
															<h5 class="mb-0">
																{{$user->email}}
															</h5> 
															<span>{{$user->phone}}</span>
														</div>
													</div>
												</td>
												<td class="company_name">
													<div class="form-check form-switch  mb-2">
														@if($user->status == 1)
														<input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" onclick="status_member('{{$user->id}}', '0')" checked>
                                                        @else
														<input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" onclick="status_member('{{$user->id}}', '1')">
                                                        @endif
													</div>
												</td>
												<td>
													<div class="d-flex align-items-center">
														<div class="dropdown">
															<a class="btn btn-dark-soft btn-icon btn-sm" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
																<i class="fa-duotone fa-cog"></i> 
															</a>
															<ul class="dropdown-menu">
																<li>
																	<a class="dropdown-item d-flex align-items-center edit-item-btn" href="{{$urlHead.'/explore-members/profile/'.$user->id}}">
																		<i class="fa-duotone fa-eye me-1"></i> 
																		See Profile
																	</a> 
                                                                </li>

																<li>
																	<a class="dropdown-item d-flex align-items-center edit-item-btn" href="javascript:;" onclick="window.MEMBER_ID={{$user->id}}; $('#user-name').text('{{strtoupper(strtolower($user->first_name))}} {{strtoupper(strtolower($user->last_name))}}')" data-bs-toggle="modal" data-bs-target="#processPayment">
																		<i class="fa-duotone fa-hourglass me-1"></i> 
																		Process Payment
																	</a> 
                                                                </li>
															</ul>
														</div>
													</div>
												</td>
											</tr>
											<?php $count++;}?>
										</tbody>
									</table>
									
								</div>
							</div>
							<div class="card-footer "> 
								{{ $users->appends(['search' => $_GET['search'] ?? '' ])->links() }}
							</div>
							<?php }else{?>
								<div class="card-body" style="height: 70vh!important;">

								</div>
							<?php }?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- Modal -->
<div class="modal fade" id="processPayment" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
			<div class="modal-header" style="border-bottom: none;">
				<h5 class="modal-title" id="exampleModalLabel">Process Payment for <span id="user-name">...</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
					<div class="col-md-6 text-center">
						<a href="javascript:;" style="display:inline-block;height:100%; width:100%; border: 1px solid #7f7f7f; border-radius: 10px; color: #787a7c; padding: 20px;" onclick="window.open('<?php echo $urlHead.'/manual-payments/process-abd' ?>/'+window.MEMBER_ID) ">
							<span class="fa-duotone fa-user-shield" style="font-size: 30px;"></span>

							<p>Annual Branch Due</p>
						</a>
					</div>

					<div class="col-md-6 text-center">
						<a href="javascript:;" style="display:inline-block;height:100%; width:100%; border: 1px solid #7f7f7f; border-radius: 10px; color: #787a7c; padding: 20px;" onclick="alert('Action is disabled for now. Contact support engineers!'); return; window.open('<?php echo $urlHead.'/manual-payments/process-op' ?>/'+window.MEMBER_ID) ">
							<span class="fa-duotone fa-user-cog" style="font-size: 30px;"></span>

							<p>Other Payments</p>
						</a>
					</div>
				</div>
			
            </div>
        </div>
    </div>
</div>

<script>
	function status_member(id,val) {
        $.get({
            url: "{{$urlHead.'/status_member/'}}"+id+'/'+val,
            success: function (response) {
                switch(response) {
                    case 'success':
                        window.location="";
                        break;
                    default:
                        iziToast.error({
                            title: response,
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });
                }
                           
            }
        })
    }
</script>
@endsection