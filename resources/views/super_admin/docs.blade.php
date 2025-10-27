@extends('layouts/super_admin_layout')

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
											<button data-bs-toggle="modal" data-bs-target="#uploadModalCenter" type="button" class="btn btn-dark">
												<i class="fa-duotone fa-file-arrow-up"></i>
												Upload Doc
											</button>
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

<!-- Modal -->
<div class="modal fade" id="uploadModalCenter" tabindex="-1" role="dialog" aria-labelledby="uploadModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
				<form id="upload-form" class="contact-form" enctype="multipart/form-data">
					<input type="hidden" name="id" value=".">
					<input type="file" name="doc_file[]" id="filer_input" accept=".xlsx,.xls,.doc, .docx,.ppt, .pptx,.pdf">

					<button type="submit" class="btn btn-dark upload-btn">Save</button>
				</form>
            </div>
        </div>
    </div>
</div>



<script>
    $(document).ready(function () {

        $('#filer_input').filer({
            limit: 5,
            maxSize: 5,
            extensions: ['pdf','doc','docx','xls','xlsx','ppt','pptx'],
            changeInput: true,
            showThumbs: true,
            addMore: true,
            captions: {
                button: "Choose Files",
                feedback: "Choose files To Upload",
                feedback2: "files were chosen",
                drop: "Drop file here to Upload",
                removeConfirmation: "Are you sure you want to remove this file?",
                errors: {
                    filesLimit: "Only 5 files are allowed to be uploaded.",
                    filesType: "Only PDF or Microsoft Word, Excel & Powerpoint Documents are allowed to be uploaded.",
                    filesSize: "File is too large! Please upload file up to 5MB.",
                    filesSizeAll: "Files you've choosed are too large! Please upload files up to 5MB."
                }
            }
        });


        $('form#upload-form').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.post({
                url: "{{$urlHead.'/docs/upload'}}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend :function(){
                    $('form#upload-form input').prop('disabled', true);
                    $(".upload-btn").html("<i class=''>Please wait.....</i>");
                    $(".upload-btn").attr("disabled","");
                    $(".upload-btn").removeAttr("type");           
                },
                success: function (response) {
                    $('form#upload-form input').prop('disabled', false);
                    $(".upload-btn").html('Save');
                    $(".upload-btn").removeAttr("disabled");
                    $(".upload-btn").attr("type","submit");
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
                                    progressBar: false,
                                });
                        }

                    }else{
                        printErrorMsg(response.error);
                    }
                }
            })
        })
    })

	// function downloadFile(doc_id) {
	// 	$.get({
    //         url: "{{$urlHead.'/docs/download/'}}"+doc_id,
    //         beforeSend: function () {
	// 			$('#cover-spin').css('display','block');
    //         },
    //         success: function (response) {
	// 			$('#cover-spin').css('display','none');
	// 			switch(response) {
    //                 case 'success':
                        
    //                     break;
    //                 default:
    //                     iziToast.error({
    //                         title: response,
    //                         position: 'topCenter',
    //                         theme: 'light',
    //                         timeout: 20000,
    //                     });
    //             }
    //         }
    //     })
	// }
</script>

<!-- jquery file upload Frame work -->
<link href="{{url('jquery.filer/css/jquery.filer.css')}}" type="text/css" rel="stylesheet" />
<script src="{{url('jquery.filer/js/jquery.filer.min.js')}}"></script>
@endsection