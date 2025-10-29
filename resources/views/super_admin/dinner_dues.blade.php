@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .select2-container{
        z-index: 9999;
    }

   .paid-label {
    color: #0a662e;              
    background-color: #d6f5df;   
    font-weight: 600;
}

.unpaid-label {
    color: #8a0303;              
    background-color: #f9d8d8;   
    font-weight: 600;
}

</style>
<!-- Page Content -->
<div id="app-content">
	<!-- Container fluid -->
	<div class="app-content-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-12">
					<!-- Page header -->
					<div class="mb-4">
						<h3 class="mb-0 ">Make A Payment</h3> 
                    </div>
				</div>
			</div>
			<div>
                <div class="alert alert-light" role="alert">
                    <h4 class="alert-heading">
                        <i class="fa-duotone fa-circle-info"></i>
                        Dinner Dues Payment
                    </h4>
                    <p><?php echo Controller::DinnerDue(); ?></p>
                    <hr>
                    <p class="mb-0">
                        <a href="#!" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#payDueModal">
                            <i class="fa-duotone fa-credit-card"></i>
                            Pay Now
                        </a>
                    </p>
                </div>

                <!-- row -->
				<div class="row">
                    <h4 class="mb">Other Fees - {{$fees->total()}}</h4> 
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
									<a href="javascript:;" class="btn btn-dark-soft ms-2" data-bs-toggle="modal" data-bs-target="#addFeeModal">
										<i class="fa-duotone fa-grid-round-2-plus"></i>
										Add Fee
									</a>
								</div>
							</div>

							<div class="card-body">
								<div class="table-responsive table-card" style="height: 70vh!important;">
								<?php if (count($fees)) {?>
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
												<th class="sort">Amount</th>
												<th class="sort">Deadline</th>
												<th class="sort">Status</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody class="list contact-list-container">
											<?php $count = ((!isset($_GET['page'])) ? 1 : ($_GET['page'] == 1 || $_GET['page'] == null)) ? 1 : (25*$_GET['page'])-24 ; ; foreach ($fees as $fee) {?>
											<tr>
												<td class=" pe-0">
													<div class="form-check">
														<input class="form-check-input" type="checkbox" value="" id="contactCheckbox2">
														<label class="form-check-label" for="contactCheckbox2"> </label>
													</div>
												</td>
												<td class="id" style="display:nonex;">#{{$count}}</td>
												<td class=" ps-1">
													<div class="d-flex align-items-center">
														<div class="">
															<h5 class="mb-0">
																<a class="text-dark">{{ucwords(strtolower($fee->name))}}</a>
															</h5> 
															<span>{{$fee->type}}</span>
														</div>
													</div>
												</td>
												<td class="email_id">
                                                    ₦{{number_format($fee->amount)}}
												</td>
												<td class="company_name">{{date('d-M-Y', strtotime($fee->deadline))}}</td>
												<td class="company_name">
                                                    <div class="form-check form-switch  mb-2">
                                                        @if($fee->status == 1)
														<input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" onclick="status_fee('{{$fee->id}}', '0')" checked>
                                                        @else
														<input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" onclick="status_fee('{{$fee->id}}', '1')">
                                                        @endif
													</div>
                                                </td>
												<td>
													<div class="d-flex align-items-center">
                                                        <a href="{{ $urlHead.'/payments/process-op/'.$fee->id }}" class="btn btn-dark-soft btn-sm me-2">
                                                            <i class="fa-duotone fa-credit-card"></i>
                                                            Pay
                                                        </a>
														<div class="dropdown">
															<a class="btn btn-dark-soft btn-icon btn-sm" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
																<i class="fa-duotone fa-cog"></i> 
															</a>
															<ul class="dropdown-menu">
																<li><a class="dropdown-item d-flex align-items-center edit-item-btn" href="javascript:;" onclick="edit_fee('{{$fee->id}}')">
                                                                    <i class="fa-duotone fa-pen-to-square me-1"></i> 
                                                                    Edit</a> 
                                                                </li>
																<!-- <li><a class="dropdown-item d-flex align-items-center remove-item-btn" style="color: rgba(220,53,69,1)!important" href="#!">
                                                                        <i class="fa-duotone fa-trash me-1"></i> 
                                                                        Delete
                                                                    </a>
                                                                </li> -->
															</ul>
														</div>
													</div>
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
								{{ $fees->appends(['search' => $_GET['search'] ?? '' ])->links() }}
							</div>
						</div>
					</div>
				</div>
				
            
			</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="addFeeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Fee</h5>
                <button onclick="removeData()" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <!-- <span aria-hidden="true">&times;</span> -->
                </button>
            </div>
            <div class="modal-body">
                <form id="add-fee-form" class="row g-3">
                    <div class="col-12">
                        <h6>Name</h6>
                        <input type="text" class="form-control" name="name" placeholder="E.g Condolence for John Doe Esq." required="">
                    </div>
                    <div class="col-md-6">
                        <h6>Amount</h6>
                        <div class="input-group">
                            <span class="input-group-text" id="inputGroupPrepend">₦</span>
                            <input type="number" class="form-control" name="amount" placeholder="2000" required="">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6>Type of fee</h6>
                        <select name="type" class="form-select">
                            <option value="">Select</option>
                            <option value="Dinner">Dinner</option>
                            <option value="Condolence">Condolence</option>
                            <option value="Levy">Levy</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <h6>Deadline</h6>
                        <input type="text" value="{{date('d-M-Y')}}" style="cursor: pointer;" readonly class="form-control flatpickr2" name="deadline">
                    </div>

                    <div class="col-12">
                        <button type="submit" style="float: right;" id="add-btn-submit" class="btn btn-dark disabledModalBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="payDueModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Pay Your Dinner Dues Here {{$category->pay_code}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <!-- <span aria-hidden="true">&times;</span> -->
                </button>
            </div>
            <div class="modal-body">
                <form id="payDue-form" method="post" action="{{ route('sa_pay_dinner_due') }}" class="row g-3">
                    @csrf
                    <div class="col-12">
                        <h6>Selected Category</h6>
                        <select name="year" class="form-select year">
                            <option value="">-- Pay By Selected Category</option>
                               @php
                                    $yr = (int) ($year_of_call ?? date('Y'));
                                    $isSan = !empty($is_san) && ($is_san == 1 || $is_san === true || $is_san === 'yes');
                                    $yearsAgo = date('Y') - $yr;
                                    $call_year = $year_of_call; 
                               @endphp

                             @if ($isSan)
                             <option selected value="SAN" class="paid-label">Senior Advocate of Nigeria (SAN) Pay ₦25000</option>

                               @else
                      <!-- This is where I Generated dynamic year options still on the original code concept -->
                            @for ($yr = ($year_of_call + 1); $yr <= date('Y'); $yr++)
                                <option 
                                    value="{{ $yr }}" 
                                    @if($yr == date('Y')) selected @endif
                                    @if(isset($tnxArray[$yr])) class="paid-label" 
                                    @else class="unpaid-label" @endif
                                >
                                    {{ $yr }}
                                </option>
                            @endfor
                       
                <!-- This is where I Added category based on how long ago the member joined -->
                        
                               @if ($yearsAgo >= 1 && $yearsAgo <= 4)
                                    <option selected>Called 1-4 years ago pay ₦{{$category->value}}  </option>
                                @elseif ($yearsAgo >= 5 && $yearsAgo <= 9)
                                    <option selected>Called 5-9 years ago pay ₦{{$category->value}}</option>
                                @elseif ($yearsAgo >= 10 && $yearsAgo <= 14)
                                    <option selected>Called 10-14 years ago pay ₦{{$category->value}}</option>
                                @elseif ($yearsAgo >= 15)
                                    <option selected>Called more than 15 years ago pay ₦{{$category->value}}</option>
                                @else
                                    <option selected>Joined this year</option>
                                @endif
                            @endif
                        </select>
                </div>

                    <input type="hidden" name="name" value="{{$category->name}}">
                    <input type="hidden" name="value" value="{{$category->value}}">
                    <input type="hidden" name="code" value="{{$category->pay_code}}">
                    <input type="hidden" name="category" value="{{$category->category}}">


                    <div class="col-12">
                        <button type="submit" style="float: right;" id="payDue-submit" class="btn btn-dark">Proceed <i class="fa-duotone fa-chevron-right"></i> </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>





<script>
    window.fee_URL = "{{$urlHead.'/add-fee'}}";

    function removeData() {
        $('form#add-fee-form')[0].reset();  
        setTimeout(function() {
            $('.disabledModalBtn').prop('disabled', false);
        }, 1000);    
        window.fee_URL = "{{$urlHead.'/add-fee'}}";
    }


    function edit_fee(fid) {
        window.fee_URL = "{{$urlHead.'/edit-fee'}}/"+fid;

        $.get({
            url: "{{$urlHead.'/get-fee-detail/'}}"+fid,
            beforeSend :function(){
                $('#addFeeModal').modal('show');
                $('form#add-fee-form input').prop('disabled', true);
                $('form#add-fee-form select').prop('disabled', true);
                $("#add-btn-submit").attr("disabled","");
                $("#add-btn-submit").removeAttr("type");  
            },
            success: function (response) {
                // console.log(response);
                    switch(response.status) {
                        case 'success':
                            $('form#add-fee-form input').prop('disabled', false);
                            $('form#add-fee-form select').prop('disabled', false);
                            $("#add-btn-submit").attr("disabled","");
                            $("#add-btn-submit").removeAttr("type"); 
                            if($(".flatpickr2").length&&flatpickr(".flatpickr2",{
                                disableMobile:!0,
                                dateFormat: 'd-M-Y',
                                minDate: "{{date('d-M-Y')}}",
                            }));

                            $(':input[name="name"]').val(response.name);
                            $(':input[name="amount"]').val(response.amount);
                            $(':input[name="deadline"]').val(response.deadline);
                            $("form#add-fee-form select ").val(response.type).change();
                            $('.disabledModalBtn').prop('disabled', false);

                            break;
                        default:
                            iziToast.error({
                                title: response.status,
                                position: 'topCenter',
                                theme: 'light',
                                timeout: 20000,
                            });
                    }
                
            }
        })
    }


    function status_fee(id,val) {
        $.get({
            url: "{{$urlHead.'/status_fee/'}}"+id+'/'+val,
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


    $(document).ready(function () {
        if($(".flatpickr2").length&&flatpickr(".flatpickr2",{
            disableMobile:!0,
            dateFormat: 'd-M-Y',
            minDate: "{{date('d-M-Y')}}",
        }));

        $(".year").select2({
            width: '100%',
            templateResult: formatYear,
            templateSelection: formatYear
        });

        let add_form = document.getElementById('add-fee-form');
        add_form.addEventListener('submit', addFeeCallback, true);

        function addFeeCallback(event) {
            event.preventDefault();
            var form = $('form#add-fee-form')[0]
            var formData = new FormData(form);

            $.post({
                url: window.fee_URL,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend :function(){
                    $('form#add-fee-form input').prop('disabled', true);
                    $('form#add-fee-form select').prop('disabled', true);
                    $("#add-btn-submit").html("<i class=''>Please wait.....</i>");
                    $("#add-btn-submit").attr("disabled","");
                    $("#add-btn-submit").removeAttr("type");           
                },
                success: function (response) {
                    $('form#add-fee-form input').prop('disabled', false);
                    $('form#add-fee-form select').prop('disabled', false);
                    $("#add-btn-submit").html("Save");
                    $("#add-btn-submit").removeAttr("disabled");
                    $("#add-btn-submit").attr("type","submit");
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


        let payDueForm = document.getElementById('payDue-form');
        payDueForm.addEventListener('submit', payDueCallback, true);

        function payDueCallback(event) {
            event.preventDefault();
            var form = $('form#payDue-form')[0]
            var formData = new FormData(form);

            $.post({
                url: "{{route('sa_pay_dinner_due')}}",
                //url: "{{$urlHead.'/payments/process-dd'}}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend :function(){
                    $('form#payDue-form select').prop('disabled', true);
                    $("#payDue-submit").html("<i class=''>Please wait.....</i>");
                    $("#payDue-submit").attr("disabled","");
                    $("#payDue-submit").removeAttr("type");           
                },
                success: function (response) {
                    $('form#payDue-form input').prop('disabled', false);
                    $('form#payDue-form select').prop('disabled', false);
                    $("#payDue-submit").html('Proceed <i class="fa-duotone fa-chevron-right"></i>');
                    $("#payDue-submit").removeAttr("disabled");
                    $("#payDue-submit").attr("type","submit");
                    // console.log(response);

                    if($.isEmptyObject(response.error)){
                        // console.log(response);
                        switch(response.status) {
                            case 'success':
                                window.location = response.data;
                                break;
                            default:
                                iziToast.error({
                                    title: response.status,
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


   


    function formatYear(state) {
        if (!state.id) {
            return state.text;
        }
        
        if ($(state.element).attr('class') == 'paid-label') {
            var $state = $(
                '<span><span class="fa-duotone fa-badge-check me-1 text-success"></span> ' + state.text + '</span>'
            );
        } else {
            var $state = $(
                '<span><span class="fa-duotone fa-square-xmark me-1 text-danger"></span>' + state.text + ' </span>'
            );            
        }
        
        return $state;
    }

    function formatYear2(state) {
        if (!state.id) {
            return state.text;
        }

        var $state = $(
            '<span></span>'
        );
        
        if ($(state.element).attr('class') == 'paid-label') {
            $state.find("span").text('<span class="fa-duotone fa-badge-check me-1 text-success"></span> ' + state.text);
        } else {
            $state.find("span").text('<span class="fa-duotone fa-square-xmark me-1 text-danger"></span> ' + state.text);
        }
        
        return $state;
    }
    
</script>


<!-- flatpickr -->
<script src="{{url('assets/libs/flatpickr/dist/flatpickr.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

@endsection