@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;

$locations = [
    'Abakpa'=>'Abakpa',
    'G.R.A'=>'G.R.A',
    'Trans-Ekulu'=>'Trans-Ekulu',
    'Agbani'=>'Agbani',
    'Emene'=>'Emene',
    'Achara Layout'=>'Achara Layout',
    'Awkunanaw'=>'Awkunanaw',
    'Agbani road'=>'Agbani road',
    'Maryland'=>'Maryland',
    'Ogui'=>'Ogui',
    // 'Asata'=>'Asata',
    'Coal Camp'=>'Coal Camp',
    'Ngwo'=>'Ngwo',
    'Uwani'=>'Uwani',
    'New Haven'=>'New Haven',
    'Nike'=>'Nike',
    'Independence Layout'=>'Independence Layout',
];

ksort($locations);
?>


<!-- Page Content -->
<div id="app-content">
	<!-- Container fluid -->
	<div class="app-content-area">
		<div class="container-fluid">
            <div class="row mb-8 align-items-center">
                <div class="col-12 mb-3 mb-lg-0">
                    <h3 class="mb-0">Explore Firms - <span class="counter-value" data-target="{{$firms->total()}}"></span></h3> 
                </div>
            </div>
            <div class="card mb-5">
                <div class="row row-cols-xl-2 row-cols-1 row-cols-md-2 g-0">
                    <div class="col">
                        <div class="card-body ">
                            <div class="d-flex justify-content-between align-items-center">
                                <div> <span class="fw-semi-bold">Enabled</span>
                                    <h2 class="mb-0 mt-2 fw-bold counter-value" data-target="{{$activeFirms}}"></h2> 
                                </div>
                                <div class="icon-shape icon-lg bg-success-soft text-success rounded-3">
                                    <i class="fa-duotone fa-building fs-2"></i>
                                </div>
                            </div>
                            <p class="mb-0"><a href="{{$urlHead.'/explore-firms/view-enabled'}}">View</a></p>
                        </div>
                    </div>
                    <div class="col border-start-md">
                        <div class="card-body border-top border-top-md-0 ">
                            <div class="d-flex justify-content-between align-items-center">
                                <div> <span class="fw-semi-bold">Disabled</span>
                                    <h2 class="mb-0 mt-2 fw-bold counter-value" data-target="{{$inactiveFirms}}"></h2> 
                                </div>
                                <div class="icon-shape icon-lg bg-danger-soft text-danger rounded-3">
                                    <i class="fa-duotone fa-building fs-2"></i>
                                </div>
                            </div>
                            <p class="mb-0"><a href="{{$urlHead.'/explore-firms/view-disabled'}}">View</a></p>
                        </div>
                    </div>
                </div>
            </div>
			<div class="row">
                <div class="col-12">
                    <div class="card mb-6">
                        <div class="card-body">
                            <div class="row ">
                                <div class="col-sm-12 col-12">
                                    <form action="#" class="w-form-responsive" style="width:80%">
                                        <div class="input-group ">
                                            <input style="font-size: 12px;" class="form-control rounded-3 search" name="search" type="search" value="" id="searchInput" placeholder="<?php echo ($search==null) ? 'Search by firm name or address' : "Searched for % $search %" ; ?>"> 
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

                                <!-- <div class="col-sm-5 col-12">
                                    <div class="dropdown mt-3 mt-sm-0 float-sm-end"> 
                                        <a class="btn btn-outline-white dropdown-toggle w-100" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            View by location
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end " style="overflow-y: scroll; height: 200px;">
                                            <?php foreach($locations as $location) {?>
                                            <li><a class="dropdown-item" href="javascript:;">{{$location}}</a></li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </div> -->
                            </div>

                            <div class="p-2 mt-4">
                                <?php if (count($firms)) {?>
                                <?php $count = (!isset($_GET['page'])) ? 1 : ($_GET['page'] == 1 || $_GET['page'] == null) ? 1 : (25*$_GET['page'])-24 ; ; foreach ($firms as $firm) {?>
                                <div class="row mb-2 border-bottom pb-2 g-0">
                                    <div class="col-lg-1 col-md-1 col-sm-1">
                                        <div class="d-flex">
                                            <div class="form-check custom-checkbox ">
                                                <input type="checkbox" class="form-check-input" id="customCheck1">
                                            </div>
                                            <div class="me-2">#{{$count}}</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-11">
                                        <p class="fw-bold">{{$firm->name}}</p>
                                        <!-- <p class="fw-bold">{{ucwords(strtolower($firm->name))}}</p> -->
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12">
                                        <div class="d-flex justify-content-between"> 
                                            <p>{{$firm->firm_type}}</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-md-5 col-sm-12">
                                        <div class="d-flex justify-content-between"> 
                                            <button type="button" onclick="viewFirm('{{$firm->id}}')" class="btn btn-outline-white btn-sm" data-bs-toggle="offcanvas" data-bs-target="#moreFirmDetails" aria-controls="moreFirmDetails">
                                                <i class="fa-duotone fa-address-card"></i>
                                                View More
                                            </button>

                                            <div>
                                                <div class="form-check form-switch mt-2">
                                                    @if($firm->status == 1)
                                                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" onclick="status_firm('{{$firm->id}}', '0')" checked>
                                                    @else
                                                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" onclick="status_firm('{{$firm->id}}', '1')">
                                                    @endif
                                                </div>
                                            </div>
                                    
                                            <div class="dropdown ms-1">
                                                <a class="btn btn-dark-soft btn-icon btn-sm" href="javascript:;" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                                    <i class="fa-duotone fa-cog icon-xs"></i> 
                                                </a>
                                                <ul class="dropdown-menu">
                                                    <!-- <li><a class="dropdown-item d-flex align-items-center edit-item-btn" href="javascript:;">
                                                        <i class="fa-duotone fa-pen-to-square me-1"></i> 
                                                        Edit</a> 
                                                    </li> -->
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
                                    {{ $firms->appends(['search' => $_GET['search'] ?? '' ])->links() }}

                                <?php }else{?>

                                <?php }?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</div>
</div>



<div class="offcanvas offcanvas-end" tabindex="-1" id="moreFirmDetails" aria-labelledby="moreFirmDetailsLabel">
    <div class="offcanvas-header">
        <h5 id="moreFirmDetailsLabel">View Firm Details</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        
    </div>
</div>


<script>
    $(document).ready(function () {
        
        
    })

    function viewFirm(fid) {

        $.get({
            url: "{{$urlHead.'/explore-firms/view/'}}"+fid,
            beforeSend: function () {
                // $('.offcanvas-body').html('<i>loading...</i>');
            },
            success: function (response) {
                $('.offcanvas-body').html(response);
            }
        })
        
    }

	function status_firm(id,val) {
        $.get({
            url: "{{$urlHead.'/status_firm/'}}"+id+'/'+val,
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