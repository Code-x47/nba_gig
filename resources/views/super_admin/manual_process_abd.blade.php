@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #dddddd;
        color: white;
    }
</style>

<main class="container min-vh-100x d-flex justify-content-center align-items-center">
    <div class="row">
        <div class="col-12 mt-9">
            <div class="mb-3 text-center">
                <h3 class="">Process Annual Branch Due for {{strtoupper($user->first_name)}} {{strtoupper($user->last_name)}}</h3>
            </div>

            <form id="payDue-form" class="row g-3">
                <div class="col-12">
                    <h6>Select year</h6>
                    <select name="year" class="form-select year" required>
                        <option value="">-- Click here</option>
                        <?php for ($yr=($year_of_call+1); $yr <= date('Y'); $yr++) {?>
                        <option @if($yr == date('Y')) selected @endif value="{{$yr}}" @if(isset($tnxArray[$yr])) class="paid-label" @else class="unpaid-label"  @endif>
                            {{$yr}} 
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-6">
                    <h6>Mode of Payment</h6>
                    <select name="mode_of_payment" class="form-select" id="mode_of_payment" required>
                        <option value="">-- Click here</option>
                        <option value="Cash">Cash</option>
                        <option value="Cheque">Cheque</option>
                        <option value="POS">POS</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                </div>

                <div class="col-6">
                    <h6>Date of Payment</h6>
                    <input required type="text" value="{{date('d-M-Y')}}" style="cursor: pointer;" readonly class="form-control flatpickr2" name="date_of_payment">
                </div>

                <div class="col-12 payment-ref d-none">
                    <h6>Payment Reference</h6>
                    <input type="text" class="form-control" placeholder="Cheque No./Tnx Ref./Stan ID" name="payment_reference">
                </div>

                <div class="col-12">
                    <button type="submit" style="float: right;" id="payDue-submit" class="btn btn-dark"><i class="fa-duotone fa-check-to-slot me-1"></i> Accept</button>
                </div>
            </form>
        </div>
    </div>
</main>



<script>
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

        $('#mode_of_payment').change(function () {
            if ($(this).val() == '' || $(this).val() == 'Cash') {
                $('.payment-ref').addClass('d-none');
                $('.payment-ref input').removeAttr('required');
                return;
            }else{
                $('.payment-ref').removeClass('d-none');
                $('.payment-ref input').attr('required','required');
            }
        })

        let payDueForm = document.getElementById('payDue-form');
        payDueForm.addEventListener('submit', payDueCallback, true);

        function payDueCallback(event) {
            event.preventDefault();
            var form = $('form#payDue-form')[0]
            var formData = new FormData(form);

            $.post({
                url: "{{$urlHead.'/manual-payments/process-abd/'.$user->id}}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend :function(){
                    $('form#payDue-form input').prop('disabled', true);
                    $('form#payDue-form select').prop('disabled', true);
                    $("#payDue-submit").html("<i class=''>Please wait.....</i>");
                    $("#payDue-submit").attr("disabled","");
                    $("#payDue-submit").removeAttr("type");           
                },
                success: function (response) {
                    $('form#payDue-form input').prop('disabled', false);
                    $('form#payDue-form select').prop('disabled', false);
                    $("#payDue-submit").html('<i class="fa-duotone fa-check-to-slot me-1"></i> Accept');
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
</script>

<script src="{{url('assets/libs/flatpickr/dist/flatpickr.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection