@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;?>

<style>
    .rectangle {
        height: 30px;
        width: 300px;
        background-color: #198754;
    }

    .short{
        width: 50px !important;
    }

    .naira::before {
        content: "\20A6";
    }
</style>

<!-- page content -->
<div id="app-content">
	<div class="app-content-area">
		<div class="container-fluid">
            
            <div class="row">
                <div class="offset-md-2 col-md-8 col-12">
                    <div class="card" >
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 print-area">
                                    <div class="row justify-content-between mb-md-10" id="row-1">
                                        <div class="col-lg-3 col-md-6 col-12 d-flex align-items-center">
                                            <a href="#"> 
                                                <img width="100" src="{{url('assets/images/nba-logo1.png')}}" alt="" class="text-inverse"> 
                                            </a>
                                            <div class="ms-2 fw-bold">
                                                <span>NIGERIAN</span>
                                                <span>BAR</span>
                                                <span class="border-bottom">ASSOCIATION</span>
                                                <span class="fw-normal">Enugu Branch</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-12 d-flex justify-content-md-end mt-4 mt-md-0">
                                            <ul class="list-unstyled">
                                                <li class="mb-1"> <strong>No. <span class="ms-2 text-dark">{{$tnx_id}}</span></strong> </li>
                                                <li><div style="float:right" id="qrcode"></div></li>
                                            </ul>
                                            
                                        </div>
                                    </div>


                                    <div class="row justify-content-between mb-md-10">
                                        <div class="col-md-6 col-12 d-flex align-items-center">
                                            <div class="rectangle"></div>
                                            <span class="mx-2 fw-bold" style=" font-size: 25px; ">RECEIPT</span>
                                            <div class="rectangle short"></div>
                                        </div>
                                        <div class="col-md-6 col-12 d-flex justify-content-md-end mt-4 mt-md-0">
                                            <ul class="list-unstyled">
                                                <li class="mb-1"> <strong>DATE: <span class="ms-2 text-dark">{{date('d-M-Y', strtotime($tnx->created_at))}}</span></strong> </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="row justify-content-between mb-5">
                                        <div class="col-12 d-flex">
                                            <p class="mb-0 col-12"><span class="fw-bold">Received from:</span> <span style="font-size: 20px; width: 83%; display: inline-flex; justify-content: center;" class="border-bottom px-10">{{$tnx->first_name}} {{$tnx->last_name}}</span> </p>
                                            
                                        </div>
                                    </div>

                                    <div class="row mb-5">
                                        <div class="col-8">
                                            <p class="mb-0"><span class="fw-bold">of:</span> <span style="font-size: 15px; width: 94%; display: inline-flex; justify-content: center;" class="border-bottom">{{$tnx->residential_address}}</span> </p>
                                            
                                        </div>

                                        <div class="col-4">
                                            <p class="mb-0"><span class="fw-bold">Year of Call:</span> <span style="font-size: 15px; width: 57%; display: inline-flex; justify-content: center;" class="border-bottom px-5">{{$tnx->year_of_call}}</span> </p>
                                            
                                        </div>
                                    </div>

                                    <div class="row mb-5">
                                        <div class="col-12">
                                            <p class="mb-0"><span class="fw-bold">The sum of:</span> <span style="font-size: 15px; width: 87%; display: inline-flex; justify-content: center;" class="border-bottom">{{ucwords($amount.' naira only')}}</span> </p>
                                        </div>
                                    </div>

                                    <div class="row mb-5">
                                        <div class="col-9">
                                            <p class="mb-0"><span class="fw-bold">Being:</span> <span style="font-size: 16px; width: 90%; display: inline-flex; justify-content: center;" class="border-bottom fw-bold">ANNUAL BRANCH DUES</span> </p>
                                            
                                        </div>

                                        <div class="col-3">
                                            <p class="mb-0"><span class="fw-bold">for:</span> <span style="font-size: 15px; width: 80%; display: inline-flex; justify-content: center;" class="border-bottom px-5">{{$tnx->abd_year}}</span> </p>
                                            
                                        </div>
                                    </div>


                                    <div class="row mb-1">
                                        <div class="col-8">
                                            <p class="mb-0"><span class="fw-bold">>> Paid using {{strtoupper(strtolower($tnx->payment_method))}}</span> </p>
                                            
                                        </div>

                                        <div class="col-4">
                                            <p class="mb-0" ><span class="fw-bold badge badge-success-softx text-black" style="font-size: 20px;padding: 15px 10px;">AMOUNT: <img width="20" src="{{url('assets/images/nigeria-naira-currency-symbol.png')}}" alt="">{{number_format($tnx->amount)}}</span> </p>
                                            
                                        </div>
                                    </div>

                                    <div class="row mb-1 mt-5">
                                        <div class="col-12 text-center">
                                            <p class="mb-0"><i class="">--- receipt generated by {{session()->get('full_name')}} on {{date('d-M-Y • h:i a')}} ---</i> </p>
                                        </div>
                                    </div>
                                </div>

                                <div data-html2canvas-ignore="true" class="border-top pt-2 mt-5 justify-content-end d-flex no-print">
                                    <div class="mt-6"> 
                                        <!-- <a href="javascript:;" onclick="window.print();" class="btn btn-dark print-link no-print"> <span class="fa-duotone fa-print"></span> Print</a>  -->
                                        <a href="javascript:;" onclick="downloadPDF()" class="btn btn-dark print-link no-print"> <span class="fa-duotone fa-print"></span> Download to Print</a> 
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
    window.loadPDFStatus = false;
    $(document).ready(function() {
        $('#qrcode').qrcode({width: 50,height: 50,text: "<?php echo $tnx_id ?>"});
    })

    window.jsPDF = window.jspdf.jsPDF;
    var element = document.querySelector('.print-area');

    function downloadPDF() {
        if (window.loadPDFStatus == true) {
            return;
        }

        $('#cover-spin').css('display','block');

        window.loadPDFStatus = true;

        var doc = new jsPDF({
            orientation: "p",
            format: "a4",
            unit: "px",
            hotfixes: ["px_scaling"],
            compress:true,
        });  

        doc.html(element, {
            callback: function (doc) {
                doc.save("Receipt #{{$tnx_id}}");
                window.loadPDFStatus = false;
                $('#cover-spin').css('display','none');
            },
            x: 40,
            y: 0,
            autoPaging: "text",
            margin: 20,
            width: 400,
            putOnlyUsedFonts:true,
        });
    }
</script>

<script src="{{url('assets/js/qrcode.js')}}"></script>

@endsection