@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;

?>
<!-- page content -->
<div id="app-content">
	<div class="app-content-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-12">
					<!-- Page header -->
					<div class="mb-4">
						<h3 class="mb-0 ">#{{$eid}} Election Candidates</h3> 
					</div>
				</div>
			</div>

			<!-- List -->
			<h5 class="mb-5"><i class="fa-duotone fa-chevron-right"></i> {{$election_title}}</h5>
			<div class="row">
				<?php if (count($candidates)) {?>
				<?php $countID=1; foreach ($candidates as $key => $candidate) {?>
				<div class="col-12">
					<div class="card mb-6">
						<div class="card-body">
							<div class="d-flex justify-content-between align-items-center">
								<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#{{$countID}}" aria-expanded="false" aria-controls="{{$countID}}"> 
									<!-- <i data-feather="chevron-down" class="icon-xs"></i>  -->
									<i class="fa-duotone fa-chevron-down"></i>
									{{$key}} 
									<span class="text-muted">({{-- count($candidate) --}})</span> 
								</a>
							</div>
							<div class="collapse" id="{{$countID}}">
								<div class="p-2 mt-4">
									<?php $count = 1; foreach ($candidate as $data) {?>
									<div class="row mb-2 border-bottom pb-2 g-0">
										<div class="col-lg-1 col-md-1 col-sm-1">
											<div class="d-flex">
												<div class="form-check">
													<input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
												</div>
												<div class="me-2">#{{$count}}</div>
											</div>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-11">
											<div class="d-flex align-items-center">
												<a><img src="<?php echo ($data->image == null) ? url('assets/images/user-male-circle.png') : url('storage/accounts_img/'.$user->image) ; ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
												<div class="ms-2">
													<h5 class="mb-0">
														<a class="text-dark">{{ucwords(strtolower($data->first_name))}} {{ucwords(strtolower($data->last_name))}}</a>
													</h5> 
												</div>
											</div>
										</div>
										<div class="col-lg-2 col-md-2 col-sm-12">
											<div class="d-flex justify-content-between"> 
												<span>SCN<?php echo ($data->sc_number == null) ? '000000' : $data->sc_number ; ?> • {{$data->year_of_call}}</span>
											</div>
										</div>
										<div class="col-lg-5 col-md-5 col-sm-12">
											<div class="d-flex justify-content-between"> 
												<div>
													<div class="form-check form-switch mt-2">
														@if($data->status == 1)
														<input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" onclick="status_firm('{{$data->id}}', '0')" checked>
														@else
														<input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" onclick="status_firm('{{$data->id}}', '1')">
														@endif
													</div>
												</div>
										
												<div class="dropdown ms-1">
													<a class="btn btn-dark-soft btn-icon btn-sm" href="javascript:;" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
														<i class="fa-duotone fa-cog icon-xs"></i> 
													</a>
													<ul class="dropdown-menu">
														<li><a class="dropdown-item d-flex align-items-center remove-item-btn" style="color: rgba(220,53,69,1)!important" href="javascript:;">
																<i class="fa-duotone fa-trash me-1"></i> 
																Delete
															</a>
														</li>
													</ul>
												</div>
											</div>
										</div>
									</div>
									<?php $count++;}?>
								</div>
							</div>
							
						</div>
					</div>
				</div>

				<?php $countID++;}?>

				<?php }else{?>

				<?php }?>

			</div>

		</div>
	</div>
</div>


<div class="modal fade" id="newElectionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="newElectionLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newElectionLabel">Create New Election</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="newElection-form" class="row g-3">
                    
					<div class="col-12">
						<label class="form-label">Title</label>
						<input type="text" class="form-control" name="title" placeholder="E.g Branch Executive Committee 2022/2024">
					</div>

					<div class="col-6">
						<label class="form-label">Start Date/Time</label>
						<input type="text" class="form-control" placeholder="Select Date & Time" id="startDateTime" name="start_date_time">
					</div>

					<div class="col-6">
						<label class="form-label">End Date/Time</label>
						<input type="text" class="form-control" placeholder="Select Date & Time" id="endDateTime" name="end_date_time">
					</div>

                    <div class="col-12">
                        <button type="submit" style="float: right;" id="newElection-submit" class="btn btn-dark">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function () {
		const start_date = flatpickr("#startDateTime", {
			dateFormat: "Y-m-d H:i",
			enableTime: !0,
			onChange: function(sel_date, date_str) {
				end_date.set("minDate", date_str);
			}
		});

		const end_date = flatpickr("#endDateTime", {
			dateFormat: "Y-m-d H:i",
			enableTime: !0,
			onChange: function(sel_date, date_str) {
				start_date.set("maxDate", date_str);
			}
		});


		let newElectionForm = document.getElementById('newElection-form');
        newElectionForm.addEventListener('submit', newElectionCallback, true);

        function newElectionCallback(event) {
            event.preventDefault();
            var form = $('form#newElection-form')[0]
            var formData = new FormData(form);

            $.post({
                url: "{{$urlHead.'/elections/add'}}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend :function(){
                    $('form#newElection-form input').prop('disabled', true);
                    $("#newElection-submit").html("<i class=''>Please wait.....</i>");
                    $("#newElection-submit").attr("disabled","");
                    $("#newElection-submit").removeAttr("type");           
                },
                success: function (response) {
                    $('form#newElection-form input').prop('disabled', false);
                    $("#newElection-submit").html('Save');
                    $("#newElection-submit").removeAttr("disabled");
                    $("#newElection-submit").attr("type","submit");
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


	function status_election(id,val) {
		$.get({
			url: "{{$urlHead.'/status_election/'}}"+id+'/'+val,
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

<script src="{{url('assets/js/moment.min.js')}}"></script>
<script src="{{url('assets/libs/flatpickr/dist/flatpickr.min.js')}}"></script>
@endsection