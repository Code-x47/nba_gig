@extends('layouts/member_layout')

@section('content')
<?php use \App\Http\Controllers\Controller; 

$fTypes = [
	'pdf'=> '<i style="font-size: 30px; color: red" class="fa-duotone fa-file-pdf"></i>',
	'doc'=> '<i style="font-size: 30px;" class="text-primary fa-duotone fa-file-word"></i>',
	'docx'=> '<i style="font-size: 30px;" class="text-primary fa-duotone fa-file-word"></i>',
	'xls'=> '<i style="font-size: 30px;" class="text-success fa-duotone fa-file-excel"></i>',
	'xlsx'=> '<i style="font-size: 30px;" class="text-success fa-duotone fa-file-excel"></i>',
	'ppt'=> '<i style="font-size: 30px;" class="text-danger fa-duotone fa-file-powerpoint"></i>',
	'pptx'=> '<i style="font-size: 30px;" class="text-danger fa-duotone fa-file-powerpoint"></i>',
];

?>


<!-- page content -->
<div id="app-content">
	<!-- Container fluid -->
	<div class="app-content-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-12">
					<!-- Page header -->
					<div class=" mb-5">
						<h3 class="mb-0 ">Access Documents - <span class="counter-value" data-target="{{count($documents)}}"></span></h3> 
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-xl-12 col-lg-12 col-md-12 col-12">
					<!-- Card -->
					<div>
						<!-- Card body -->
						<div class="row ">
							<div class="col-12">
								<div class="mt-6 mt-lg-0">
									<div class="row justify-content-between align-items-center">
										<div class="col-xl-12 col-12">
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

									</div>

									<div class="mt-5 mb-6">
										<h5 class="mb-5">All Documents</h5>
										<div class="row ">
											@if(count($documents))
												@foreach($documents as $doc)
													<div class="col-lg-6 col-xl-4">
														<div class="card mb-4">
															<div class="card-body">
																<div class="d-flex align-items-center"> 
																	<?php echo (isset($fTypes[$doc->file_ext])) ? $fTypes[$doc->file_ext] : '<i style="font-size: 30px;" class="fa-duotone fa-circle-question"></i>' ; ?>
																	<div class="ms-3">
																		<h5 class=" mb-0" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; width: 262px;">{{$doc->name}}</h5> 
																		<span class="fs-6 ">
																			<span class="me-2 text-dark">{{$doc->file_size}}</span>
																			<span>{{date('d-M-Y • h:i a', strtotime($doc->created_at))}}</span>
																		</span>
																		<br>
																		<a href="{{$urlHead.'/docs/download/'.$doc->id}}" target="_blank" class="mt-1 btn btn-dark-soft btn-sm">
																			<i class="fa-duotone fa-cloud-arrow-down"></i>
																			Download
																		</a>
																	</div>
																</div>
															</div>
														</div>
													</div>
												@endforeach

												{{ $documents->appends(['search' => $_GET['search'] ?? '' ])->links() }}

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


@endsection