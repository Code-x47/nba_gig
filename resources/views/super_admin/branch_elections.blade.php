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
						<h3 class="mb-0 ">Branch Elections - <span class="counter-value" data-target="{{$elections->total()}}"></span></h3> 
					</div>
				</div>
			</div>
	

			<!-- List -->

			<div class="row">
				<div class="col-xl-12 col-lg-12 col-md-12 col-12">
					<!-- Card -->
					<div>
						<!-- Card body -->
						<div class="row ">
							<div class="col-12">
								<div class="mt-6 mt-lg-0">
									<div class="row justify-content-between align-items-center">
										<div class="col-xl-9 col-8">
											<form action="#">
												<div class="input-group ">
													<input class="form-control rounded-3" name="search" type="search" value="" id="searchInput" placeholder="<?php echo ($search==null) ? 'Search by file name' : "Searched for % $search %" ; ?>"> 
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
										
										<div class="d-flex justify-content-end col-xl-3 col-4">
											<a class="btn btn-outline-dark w-100" href="#" role="button" data-bs-toggle="modal" data-bs-target="#newElectionModal" aria-expanded="false">
												<i class="fa-duotone fa-circle-plus"></i>
												New Election
											</a>
										</div>
										
									</div>

									<div class="mt-5 mb-6">
										<h5 class="mb-5">All elections</h5>
										<div class="row ">
											@if(count($elections))
												<?php $count=1;?>
												@foreach($elections as $election)
													<div class="col-lg-6 col-xl-4">
														<div class="card mb-4">
															<div class="card-body">
																<div class="d-flex align-items-center"> 
																	<span>{{$count}}</span>
																	<div class="ms-3">
																		<h5 class=" mb-0" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; width: 280px;">{{$election->title}}</h5> 
																		<span class="fs-6 ">
																			<span class="me-2 text-dark">{{$election->start_date_time}}</span>
																			<span>{{date('d-M-Y • h:i a', strtotime($election->created_at))}}</span>
																		</span>

																		<a href="{{$urlHead.'/elections/view-candidates/'.$election->id}}" class="mt-1 btn btn-dark-soft btn-sm">
																			<i class="me-2 icon-xs fa-duotone fa-users"></i>
																			View Candidates
																		</a>
																		
																	</div>
																</div>
															</div>
														</div>
													</div>
												<?php $count++;?>
												@endforeach

												{{ $elections->appends(['search' => $_GET['search'] ?? '' ])->links() }}

											@else

											@endif											
										</div>
									</div>
									
								</div>
							</div>
						</div>
					</div>
				</div>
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