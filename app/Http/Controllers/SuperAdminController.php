<?php

namespace App\Http\Controllers;

use View;
use DateTime;
use stdClass;
use NumberFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SuperAdminController extends Controller
{
    
 /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct()
    {
        // $this->middleware('auth');
        // parent::__construct();
        parent::__construct('sa');
        $this->middleware(function ($request, $next) {
           
            $this->user_id = session()->get('user_id');
            $this->full_name = session()->get('full_name');
            $this->user_email = session()->get('email');
            $this->data_date = date('Y-m-d H:i');

            return $next($request);
        });

    }

    /**
     * Show the application Login.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {     
        $year = ($request->year == null) ? date('Y') : $request->year ;

        if ($this->validateDate($year, 'Y')) {
            $year = $year;
        }else{
            $year = date('Y');
        }

        $countUsers = DB::table('members')
                ->where([
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                    ['status', '=', '1'],
                ])
                ->whereNull('deleted_at')
                ->count();

        $countFirms = DB::table('firms')
                ->where([
                    ['status', '=', '1']
                ])
                ->whereNull('deleted_at')
                ->count();

        $countDocs = DB::table('documents')
                ->where([
                    ['status', '=', '1']
                ])
                ->whereNull('deleted_at')
                ->count();

        $countMeetings = DB::table('meetings')
                ->where([
                    ['status', '=', '1']
                ])
                ->whereNull('deleted_at')
                ->count();

        $getYearFeesCount = DB::table('fees')
                ->where([
                    ['created_at', 'like', '%'.$year.'%'],
                    ['status', '=', '1'],
                ])
                ->whereNull('deleted_at')
                ->get();

        $getYearFeesSum = DB::table('fees')
                ->where([
                    ['created_at', 'like', '%'.$year.'%'],
                    ['status', '=', '1'],
                ])
                ->whereNull('deleted_at')
                ->sum('amount');

        $thisYearDue = $this->getMemberYearDue($year);

        // dd($getYearFeesSum);
        $allCount = count($getYearFeesCount)+1;
        $allSum = $getYearFeesSum+$thisYearDue;

        $getThisYearDuePaidCount = DB::table('transactions')
            ->where([
                ['email', '=', session()->get("email")],
                ['status', '=', '1'],
                ['type', '=', 'ABD'],
                ['abd_year', '=', $year],
            ])
            ->whereNull('deleted_at')
            ->count();

        $getThisYearDuePaidSum = DB::table('transactions')
            ->where([
                ['email', '=', session()->get("email")],
                ['status', '=', '1'],
                ['type', '=', 'ABD'],
                ['abd_year', '=', $year],
            ])
            ->whereNull('deleted_at')
            ->sum('amount');

        $feesArray = [];
        foreach ($getYearFeesCount as $value) {
            $feesArray[] = $value->id;
        }

        // dd($feesArray);

        $getFeesPaidCount = DB::table('transactions')
            ->where([
                ['email', '=', session()->get("email")],
                ['status', '=', '1'],
                ['type', '=', 'OP'],
            ])
            ->whereIn('fee_id', $feesArray)
            ->whereNull('deleted_at')
            ->count();

        $getFeesPaidSum = DB::table('transactions')
            ->where([
                ['email', '=', session()->get("email")],
                ['status', '=', '1'],
                ['type', '=', 'OP'],
            ])
            ->whereIn('fee_id', $feesArray)
            ->whereNull('deleted_at')
            ->sum('amount');

        // dd($getFeesPaidSum);

        $paidCount = $getThisYearDuePaidCount+$getFeesPaidCount;
        $paidSum = $getThisYearDuePaidSum+$getFeesPaidSum;
        $unpaidSum = $allSum-$paidSum;


        $viewData = [
           'meta_title'=> 'Super Admin Dashboard | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'countUsers'=>$countUsers,
           'countFirms'=>$countFirms,
           'countDocs'=>$countDocs,
           'countMeetings'=>$countMeetings,
           'year'=> $year,
           'paidCount'=> $paidCount,
           'allCount'=> $allCount,
           'allSum'=> $allSum,
           'paidSum'=> $paidSum,
           'unpaidSum'=> $unpaidSum,
        ];

        return view('super_admin/dashboard', $viewData);
    }

    public function my_profile(Request $request)
    {     

        $getUser = DB::table('members')
            ->join('accounts','members.email','accounts.email')
            ->where([
                ['members.email', '=', $this->user_email],
            ])
            ->whereNull('members.deleted_at')
            ->select('members.*','accounts.role')
            ->get();

        if (!count($getUser)) {
            $msg = 'iziToast.error({ message: "<b>Invalid member profile.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url('sa/explore-members'));
        }

        $viewData = [
            'meta_title'=> "My Profile | NBA Enugu Member Portal",
            'meta_desc'=> '...',
            'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
            'user'=> $getUser[0],
         ];

        
        switch ($request->v) {
            case 'transactions':
                $getTransactions = DB::table('transactions')
                    ->where([
                        ['email', '=', $this->user_email],
                    ])
                    ->whereNull('deleted_at')
                    ->orderBy('created_at','DESC')
                    ->paginate(25);

                $viewData['transactions'] = $getTransactions;
                return view('super_admin/my_profile_tnx', $viewData);
                break;
            
            default:
                return view('super_admin/my_profile', $viewData);
                break;
        }


    }

    public function edit_my_profile(Request $request)
    {     

        $getUser = DB::table('members')
            ->join('accounts','members.email','accounts.email')
            ->where([
                ['members.email', '=', $this->user_email],
            ])
            ->whereNull('members.deleted_at')
            ->select('members.*','accounts.role')
            ->get();

        if (!count($getUser)) {
            $msg = 'iziToast.error({ message: "<b>Invalid member profile.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url('sa/explore-members'));
        }

        $get_firms = DB::table('firms')
                    ->where([
                            ['status','=', '1'],
                        ])
                    ->whereNull('deleted_at')
                    ->orderBy('name','ASC')
                    ->get();

        $viewData = [
            'meta_title'=> "Edit My Profile | NBA Enugu Member Portal",
            'meta_desc'=> '...',
            'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
            'user'=> $getUser[0],
            'firms'=> $get_firms,
        ];

         return view('super_admin/edit_my_profile', $viewData);

    }



    public function save_my_profile(Request $request)
    {
        if($_POST){
            // return $_POST;
            $first_name = $request->first_name;
            $last_name = $request->last_name;
            $phone = $request->phone;
            $full_phone = $request->full_phone;
            $gender = $request->gender;
            
            $university_attended = $request->university_attended;
            $year_of_graduation = $request->year_of_graduation;
            $firm = $request->firm;
            $other_firm = $request->other_firm;
            $is_san = $request->is_san;
            $sc_number = $request->sc_number;
            $residential_address = $request->residential_address;

            $validationData['first_name'] = 'required';
            $validationData['last_name'] = 'required';
            $validationData['phone'] = 'required';
            // $validationData['full_phone'] = 'required';
            $validationData['gender'] = 'required';
            $validationData['university_attended'] = 'required';
            $validationData['year_of_graduation'] = 'required';
            $validationData['sc_number'] = 'required';
            $validationData['residential_address'] = 'required';

            if ($firm == 'Other') {
                $validationData['other_firm'] = 'required';
            }else{
                $validationData['firm'] = 'required';
            }

            $validator = Validator::make($request->all(), $validationData);

            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            // if(preg_match('/[\s\+]/', $phone))
            // {
            //     return "Phone number MUST be numeric. No other character should be included.";
            // }

            $data=[];
            foreach ($_POST as $key => $value) {
                if ($key == 'firm') {
                    $data['firm_id'] = $value;
                    continue;
                } 
                // elseif ($key == 'phone') {
                //     $data[$key] = $_POST['full_phone'];
                //     continue;
                // }
                else {
                    $data[$key] = $value;
                }
            }

            unset($data['full_phone']);
            unset($data['email']);
            unset($data['year_of_call']);

            if (!empty($_FILES)) {
                // return $_FILES;
                $file_formats = ['jpg','jpeg','png'];
                $count = 0;
    
                if ($_FILES['user_image']['error'] == 0) {
                    $ext = explode('.', $_FILES['user_image']['name']);
                    $ext = array_pop($ext);

                    if (in_array($ext, $file_formats)) {
                        $file_name = hash('sha256', $_FILES['user_image']['name']);
                        $file_name = $file_name.'.'.$ext;

                        //Save to local
                        $path = "public\accounts_img\\";
                        $fupath = $request->file('user_image')->storeAs($path, $file_name);
                        $data['image'] = $file_name;
                        session(['user_image'=> url('storage/accounts_img/'.$data['image'])]);
                    }
                }else{
                    // return "User photo is required.";
                }
            }

            // return $data;
            DB::table('members')->where('email', $this->user_email)->update($data);

            $data2 =[
                'full_name'=> "$first_name $last_name",
                'updated_at'=> date("Y-m-d H:i")
            ];

            DB::table('accounts')->where('email', $this->user_email)->update($data2);

            $msg = "iziToast.success({
                title: 'Profile updated!',
                message: '',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
                });";
 
            session()->flash('message', $msg);

            return 'success';
        }

        return "Error occured. Try again";
        
    }


    public function make_a_payment(Request $request)
    {      
        if($request->search == null){

            $getFees = DB::table('fees')
                ->whereNull('deleted_at')
                ->orderBy('created_at','DESC')
                ->paginate(25);
        }else{

            $getFees = DB::table('fees')
                ->where([
                    ['name', 'like', '%'.$request->search.'%'],
                ])
                ->whereNull('deleted_at')
                ->orderBy('created_at','DESC')
                ->paginate(25);
        }


          $is_san = DB::table('members')
                ->where([
                        ['is_san','=', 1],
                    ])
                ->whereNull('deleted_at')
                ->get();

          $pay = DB::table('settings')
              
                ->select("value","category")
                ->get();
   //This Block of CODE should have been handled with firstOrFail if Model was implemented
        $getMember = DB::table('members')
                ->where([
                        ['email','=', session()->get("email")],
                    ])
                ->whereNull('deleted_at')
                ->first();

        if ($getMember) {
             $year_of_call = (int) $getMember->year_of_call;
             $is_san = $getMember->is_san ?? false;
        }else{
             $year_of_call = (int) date('Y');
             $is_san = false;
        }

        $getMemberTnx = DB::table('transactions')
            ->where([
                ['email', '=', session()->get("email")],
                ['status', '=', '1'],
                ['type', '=', 'ABD'],
            ])
            ->whereNull('deleted_at')
            ->get();

        $tnxArray = [];
        foreach ($getMemberTnx as $value) {
            $tnxArray[$value->abd_year] = $value->abd_year;
        }


        if($getMember) {
         $yearsAgo = date('Y') - $getMember->year_of_call;

          $category = DB::table('settings')
                ->where(function ($query) use ($yearsAgo) {
                  $query->where('min_year', '<=', $yearsAgo)
                    ->where('max_year', '>=', $yearsAgo);
                    })
                ->orWhere(function ($query) use ($yearsAgo) {
                    $query->whereNull('max_year')
                    ->where('min_year', '<=', $yearsAgo);
            })
        ->first();
        }

       

    
        $viewData = [
           'meta_title'=> 'Make A Payment | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'fees'=> $getFees,
           'search'=> $request->search,
           'year_of_call'=> $year_of_call,
           'tnxArray'=> $tnxArray,
           'is_san' => $is_san,
           'pay'=>$pay,
           'category' => $category
        ];

        return view('super_admin/make_a_payment', $viewData);
    }


    
    public function DinnerDues(Request $request) {
        if($request->search == null){

            $getFees = DB::table('fees')
                ->whereNull('deleted_at')
                ->orderBy('created_at','DESC')
                ->paginate(25);
        }else{

            $getFees = DB::table('fees')
                ->where([
                    ['name', 'like', '%'.$request->search.'%'],
                ])
                ->whereNull('deleted_at')
                ->orderBy('created_at','DESC')
                ->paginate(25);
        }


          $is_san = DB::table('members')
                ->where([
                        ['is_san','=', 1],
                    ])
                ->whereNull('deleted_at')
                ->get();

          $pay = DB::table('settings')
              
                ->select("value","category")
                ->get();
   //This Block of CODE should have been handled with firstOrFail if Model was implemented
        $getMember = DB::table('members')
                ->where([
                        ['email','=', session()->get("email")],
                    ])
                ->whereNull('deleted_at')
                ->first();

        if ($getMember) {
             $year_of_call = (int) $getMember->year_of_call;
             $is_san = $getMember->is_san ?? false;
        }else{
             $year_of_call = (int) date('Y');
             $is_san = false;
        }

        $getMemberTnx = DB::table('transactions')
            ->where([
                ['email', '=', session()->get("email")],
                ['status', '=', '1'],
                ['type', '=', 'ABD'],
            ])
            ->whereNull('deleted_at')
            ->get();

        $tnxArray = [];
        foreach ($getMemberTnx as $value) {
            $tnxArray[$value->abd_year] = $value->abd_year;
        }


        if ($getMember) {
                $yearsAgo = date('Y') - $getMember->year_of_call;
                $isSan = $getMember->is_san ?? false;

                $category = DB::table('settings')
                    ->where(function ($query) use ($yearsAgo, $isSan) {
                        $query->where('category', 'like', '%dd%')
                            ->where('name', 'like', '%Dinner%')
                            ->where(function ($subQuery) use ($yearsAgo, $isSan) {
                                // If SAN — handle separately
                                if ($isSan) {
                                    $subQuery->where('min_year', null)
                                            ->where('max_year', null);
                                } else {
                                    // This Is Where I wrote My Query for Normal members (non-SAN)
                                    $subQuery->where(function ($q) use ($yearsAgo) {
                                        $q->where('min_year', '<=', $yearsAgo)
                                        ->where('max_year', '>=', $yearsAgo);
                                    })
                                    ->orWhere(function ($q) use ($yearsAgo) {
                                        $q->whereNull('max_year')
                                        ->where('min_year', '<=', $yearsAgo);
                                    });
                                }
                            });
                    })
                ->first();  
          }
    
        $viewData = [
           'meta_title'=> 'Make A Payment | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'fees'=> $getFees,
           'search'=> $request->search,
           'year_of_call'=> $year_of_call,
           'tnxArray'=> $tnxArray,
           'is_san' => $is_san,
           'pay'=>$pay,
           'category' => $category
        ];
      return view("super_admin.dinner_dues", $viewData);
    }


     
    public function LawWeekDues(Request $request) {
        if($request->search == null){

            $getFees = DB::table('fees')
                ->whereNull('deleted_at')
                ->orderBy('created_at','DESC')
                ->paginate(25);
        }else{

            $getFees = DB::table('fees')
                ->where([
                    ['name', 'like', '%'.$request->search.'%'],
                ])
                ->whereNull('deleted_at')
                ->orderBy('created_at','DESC')
                ->paginate(25);
        }


          $is_san = DB::table('members')
                ->where([
                        ['is_san','=', 1],
                    ])
                ->whereNull('deleted_at')
                ->get();

          $pay = DB::table('settings')
              
                ->select("value","category")
                ->get();
   //This Block of CODE should have been handled with firstOrFail if Model was implemented
        $getMember = DB::table('members')
                ->where([
                        ['email','=', session()->get("email")],
                    ])
                ->whereNull('deleted_at')
                ->first();

        if ($getMember) {
             $year_of_call = (int) $getMember->year_of_call;
             $is_san = $getMember->is_san ?? false;
        }else{
             $year_of_call = (int) date('Y');
             $is_san = false;
        }

        $getMemberTnx = DB::table('transactions')
            ->where([
                ['email', '=', session()->get("email")],
                ['status', '=', '1'],
                ['type', '=', 'ABD'],
            ])
            ->whereNull('deleted_at')
            ->get();

        $tnxArray = [];
        foreach ($getMemberTnx as $value) {
            $tnxArray[$value->abd_year] = $value->abd_year;
        }


      

        if ($getMember) {
                $yearsAgo = date('Y') - $getMember->year_of_call;
                $isSan = $getMember->is_san ?? false;

                $category = DB::table('settings')
                    ->where(function ($query) use ($yearsAgo, $isSan) {
                        $query->where('category', 'like', '%lwd%')
                            ->where('name', 'like', '%Law Week%')
                            ->where(function ($subQuery) use ($yearsAgo, $isSan) {
                                // If SAN — handle separately
                                if ($isSan) {
                                    $subQuery->where('min_year', null)
                                            ->where('max_year', null);
                                } else {
                                    // This Is Where I wrote My Query for Normal members (non-SAN)
                                    $subQuery->where(function ($q) use ($yearsAgo) {
                                        $q->where('min_year', '<=', $yearsAgo)
                                        ->where('max_year', '>=', $yearsAgo);
                                    })
                                    ->orWhere(function ($q) use ($yearsAgo) {
                                        $q->whereNull('max_year')
                                        ->where('min_year', '<=', $yearsAgo);
                                    });
                                }
                            });
                    })
                ->first();  
        }
    
        $viewData = [
           'meta_title'=> 'Make A Payment | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'fees'=> $getFees,
           'search'=> $request->search,
           'year_of_call'=> $year_of_call,
           'tnxArray'=> $tnxArray,
           'is_san' => $is_san,
           'pay'=>$pay,
           'category' => $category
        ];
    

        return view("super_admin.law_week_due", $viewData);
    }

     public function BuildingLevy(Request $request) {

        if($request->search == null){

            $getFees = DB::table('fees')
                ->whereNull('deleted_at')
                ->orderBy('created_at','DESC')
                ->paginate(25);
        }else{

            $getFees = DB::table('fees')
                ->where([
                    ['name', 'like', '%'.$request->search.'%'],
                ])
                ->whereNull('deleted_at')
                ->orderBy('created_at','DESC')
                ->paginate(25);
        }


          $is_san = DB::table('members')
                ->where([
                        ['is_san','=', 1],
                    ])
                ->whereNull('deleted_at')
                ->get();

          $pay = DB::table('settings')
              
                ->select("value","category")
                ->get();
   //This Block of CODE should have been handled with firstOrFail if Model was implemented
        $getMember = DB::table('members')
                ->where([
                        ['email','=', session()->get("email")],
                    ])
                ->whereNull('deleted_at')
                ->first();

        if ($getMember) {
             $year_of_call = (int) $getMember->year_of_call;
             $is_san = $getMember->is_san ?? false;
        }else{
             $year_of_call = (int) date('Y');
             $is_san = false;
        }

        $getMemberTnx = DB::table('transactions')
            ->where([
                ['email', '=', session()->get("email")],
                ['status', '=', '1'],
                ['type', '=', 'ABD'],
            ])
            ->whereNull('deleted_at')
            ->get();

        $tnxArray = [];
        foreach ($getMemberTnx as $value) {
            $tnxArray[$value->abd_year] = $value->abd_year;
        }


    if ($getMember) {
        $yearsAgo = date('Y') - $getMember->year_of_call;
        $isSan = $getMember->is_san ?? false;

        $category = DB::table('settings')
            ->where(function ($query) use ($yearsAgo, $isSan) {
                $query->where('category', 'like', '%bl%')
                    ->where('name', 'like', '%Building%')
                    ->where(function ($subQuery) use ($yearsAgo, $isSan) {
                        // If SAN — handle separately
                        if ($isSan) {
                            $subQuery->where('min_year', null)
                                    ->where('max_year', null);
                        } else {
                            // This Is Where I wrote My Query for Normal members (non-SAN)
                            $subQuery->where(function ($q) use ($yearsAgo) {
                                $q->where('min_year', '<=', $yearsAgo)
                                ->where('max_year', '>=', $yearsAgo);
                            })
                            ->orWhere(function ($q) use ($yearsAgo) {
                                $q->whereNull('max_year')
                                ->where('min_year', '<=', $yearsAgo);
                            });
                        }
                    });
            })
        ->first();  
  }

    
        $viewData = [
           'meta_title'=> 'Make A Payment | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'fees'=> $getFees,
           'search'=> $request->search,
           'year_of_call'=> $year_of_call,
           'tnxArray'=> $tnxArray,
           'is_san' => $is_san,
           'pay'=>$pay,
           'category' => $category
        ];

        return view("super_admin.building_levy", $viewData);
    }


    public function add_fee(Request $request)
    {
        if ($_POST) {

            $added_by = session()->get('email');

            $name = $request->name;
            $amount = $request->amount;
            $type = $request->type;
            $deadline = $request->deadline;

            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'amount' => 'required',
                'type' => 'required',
                'deadline' => 'required',
            ]);
    
            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            $data = [
                'name'=> $name,
                'amount'=> $amount,
                'type'=> $type,
                'deadline'=> date('Y-m-d', strtotime($deadline)),
                'added_by'=> $added_by,
                'created_at' => $this->data_date,
            ];

            // return $data;

            $newID = DB::table('fees')->insertGetId($data);

            $userAction = $this->full_name." added a fee [".$name." - ID:".$newID."]";
            $actionArray = [
                'action'=> $userAction,
                'type'=> 'Add Fee',
            ];
            $this->insertUserAction($actionArray);

            $msg = "iziToast.success({
                title: 'New fee has been added!',
                message: '',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
                });";
 
            session()->flash('message', $msg);

            return 'success';

        }

        return "Server error. Try again";
    }

    public function status_fee($fid=null,$val=null)
    {
        $statusArray = ['0','1'];

        if(!in_array($val, $statusArray)){
            return;
        }

        $get_fee = DB::table('fees')
                    ->where([
                            ['id','=', $fid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($get_fee)) {
            return 'Invalid fee';
        }

        DB::table('fees')
            ->where('id', $fid)
            ->update(['status'=>$val, 'updated_at'=> date("Y-m-d H:i")]);

        if ($val == 1) {
            $status = 'Enabled';
        }else{
            $status = 'Disabled';
        }

        $userAction = $this->full_name." changed fee's status to ".$status." [".$get_fee[0]->name." - ID:".$fid."]";
        $actionArray = [
            'action'=> $userAction,
            'type'=> 'Status Fee',
        ];
        $this->insertUserAction($actionArray);

        $msg = 'iziToast.success({ message: "<b>Status Changed.</b>", position: "topCenter", theme: "light", timeout:10000 })';
        session()->flash('message', $msg);
        return 'success';
    }

    public function get_fee_detail($fid=null)
    {
        $get_fee = DB::table('fees')
                    ->where([
                            ['id','=', $fid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($get_fee)) {
            return response()->json([
                'status'=> "Invalid fee",
            ]);
        }
       
        return response()->json([
            'status'=> "success",
            'name'=> $get_fee[0]->name,
            'amount'=> $get_fee[0]->amount,
            'deadline'=> $get_fee[0]->deadline,
            'type'=> $get_fee[0]->type,
        ]);
    }

    public function edit_fee($fid, Request $request)
    {
        if ($_POST) {

            $added_by = session()->get('email');

            $name = $request->name;
            $amount = $request->amount;
            $type = $request->type;
            $deadline = $request->deadline;

            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'amount' => 'required',
                'type' => 'required',
                'deadline' => 'required',
            ]);
    
            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            $get_fee = DB::table('fees')
                    ->where([
                            ['id','=', $fid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

            if (!count($get_fee)) {
                return "Invalid fee.";
            }

            $data = [
                'name'=> $name,
                'amount'=> $amount,
                'type'=> $type,
                'deadline'=> date('Y-m-d', strtotime($deadline)),
                'updated_at' => $this->data_date,
            ];

            // return $data;

            DB::table('fees')
            ->where('id', $fid)
            ->update($data);

            $userAction = $this->full_name." updated a fee [".$name." - ID:".$fid."]";
            $actionArray = [
                'action'=> $userAction,
                'type'=> 'Edit Fee',
            ];
            $this->insertUserAction($actionArray);

            $msg = "iziToast.success({
                title: 'Fee has been updated!',
                message: '',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
                });";
 
            session()->flash('message', $msg);

            return 'success';

        }

        return "Server error. Try again";
    }


    public function del_fee($fid=null)
    {
        $get_fee = DB::table('fees')
                    ->where([
                            ['id','=', $fid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($get_fee)) {
            return 'Invalid fee.';
        }

        DB::table('fees')
            ->where('id', $fid)
            ->update(['deleted_at'=> $this->data_date]);

        $userAction = $this->full_name." deleted a fee [".$get_fee[0]->name." - ID:".$fid."]";
        $actionArray = [
            'action'=> $userAction,
            'type'=> 'Delete Fee',
        ];
        $this->insertUserAction($actionArray);

        $msg = 'iziToast.success({ message: "<b>Fee deleted successfully.</b>", position: "topCenter", theme: "light", timeout:10000 })';
        session()->flash('message', $msg);
        return 'success';
    }




    /* 
    --- Annual Due Payments
    */
    

     public function process_abd_payment(Request $request)
    {
        if ($_POST) {
            $year = $request->year;

            $get_ABD_code = $request->code;

           

            $validationData['year'] = 'required';

            $validator = Validator::make($request->all(), $validationData);

            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            $getFee = $request->value;

            if (!$getFee) {
                return response()->json([
                    'status'=> "Invalid payment or payment is disabled.",
                ]);
            }

             $email = session()->get('email');

            $checkIfPaidBefore = DB::table('transactions')
                ->where([
                    ['fee_id','=', $get_ABD_code],
                    ['type','=', 'ABD'],
                    ['abd_year','=', $year],
                    ['email','=', $email],
                    ['status','=', '1'],
                ])
                ->whereNull('deleted_at')
                ->get();

            if (count($checkIfPaidBefore)) {
                return response()->json([
                    'status'=> "Oops! You have already made this payment.",
                ]);
            } 

           
            $data_to_hash = $get_ABD_code.$email.date('Y_m_d_i_s');
            $tx_ref = hash('sha256', $data_to_hash);

            $data = [
                'tx_ref' => $tx_ref, 
                'year' => $year, 
                'code' => $get_ABD_code, 
                'amount' => $getFee
            ];
            
            if ($getFee <= 0) {
                return response()->json([
                    'status'=> "Oops! Invalid amount.",
                ]);
            }
            
            session($data); //  set tx_ref
    
            $payAmount = $getFee;
    
            // 126700 caps AT N2000 for paystack
            if ($payAmount >= 126700) {
                $payAmount = $getFee;
            } elseif ($payAmount >= 10000 AND $payAmount <= 120000) {
                $payAmount = (0.01 * $getFee) + $getFee;
            }

            if($payAmount < 2500){// waive N100 flat fee
                $final_amt = $payAmount / (1 - 0.015); 
                $tnx_fee = 0.015 * $payAmount;

                if($tnx_fee > 2000){// capped fee to N2000
                    $tnx_fee = 2000;
                    $final_amt = $payAmount + 2000; 
                }

            }else{// include N100 flat fee

                $final_amt = ($payAmount+100) / (1 - 0.015); 
                $tnx_fee = 0.015 * ($payAmount+100);

                if($tnx_fee > 2000){// capped fee to N2000
                    $tnx_fee = 2000;
                    $final_amt = $payAmount + 2000; 
                }
            }

            $TnxData = [
                'email' => $email,
                'amount' => round($final_amt+55).'00',
                'reference' => $tx_ref,
            ];

            // dd($TnxData);

            $statusInitTnx = $this->initiateABD($TnxData);
            // dd($statusInitTnx);

            
            if($statusInitTnx['status'] == 'true'){
                return response()->json([
                    'status'=> "success",
                    'data'=> $statusInitTnx['data']['authorization_url'],
                ]);
            }else{
                return response()->json([
                    'status'=> "Error. Couldn't initiate transaction. Try again.",
                ]);
            }

        }

        return "Server error. Try again";
        
    }




     /* 
    --- Dinner Due Payments
    */
    

    public function process_dd_payment(Request $request)
    {

        if ($_POST) {
            $year = $request->year;

            $get_DD_code = $request->code;
            $category  = $request->category;
           

            $validationData['year'] = 'required';

            $validator = Validator::make($request->all(), $validationData);

            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            $getFee = $request->value;

            if (!$getFee) {
                return response()->json([
                    'status'=> "Invalid payment or payment is disabled.",
                ]);
            }

             $email = session()->get('email');

            $checkIfPaidBefore = DB::table('transactions')
                ->where([
                    ['fee_id','=', $get_DD_code],
                    ['type','=', 'DD'],
                    ['abd_year','=', $year],
                    ['email','=', $email],
                    ['status','=', '1'],
                ])
                ->whereNull('deleted_at')
                ->get();

            if (count($checkIfPaidBefore)) {
                return response()->json([
                    'status'=> "Oops! You have already made this payment.",
                ]);
            } 

           
            $data_to_hash = $get_DD_code.$email.date('Y_m_d_i_s');
            $tx_ref = hash('sha256', $data_to_hash);

            $data = [
                'tx_ref' => $tx_ref, 
                'year' => $year, 
                'code' => $get_DD_code, 
                'amount' => $getFee,
                'category' => $category
            ];
            
            if ($getFee <= 0) {
                return response()->json([
                    'status'=> "Oops! Invalid amount.",
                ]);
            }
            
            session($data); //  set tx_ref
    
            $payAmount = $getFee;
    
            // 126700 caps AT N2000 for paystack
            if ($payAmount >= 126700) {
                $payAmount = $getFee;
            } elseif ($payAmount >= 10000 AND $payAmount <= 120000) {
                $payAmount = (0.01 * $getFee) + $getFee;
            }

            if($payAmount < 2500){// waive N100 flat fee
                $final_amt = $payAmount / (1 - 0.015); 
                $tnx_fee = 0.015 * $payAmount;

                if($tnx_fee > 2000){// capped fee to N2000
                    $tnx_fee = 2000;
                    $final_amt = $payAmount + 2000; 
                }

            }else{// include N100 flat fee

                $final_amt = ($payAmount+100) / (1 - 0.015); 
                $tnx_fee = 0.015 * ($payAmount+100);

                if($tnx_fee > 2000){// capped fee to N2000
                    $tnx_fee = 2000;
                    $final_amt = $payAmount + 2000; 
                }
            }

            $TnxData = [
                'email' => $email,
                'amount' => round($final_amt+55).'00',
                'reference' => $tx_ref,
            ];

            // dd($TnxData);

            $statusInitTnx = $this->initiateDD($TnxData);
            // dd($statusInitTnx);

            if($statusInitTnx['status'] == 'true'){
                return response()->json([
                    'status'=> "success",
                    'data'=> $statusInitTnx['data']['authorization_url'],
                ]);
            }else{
                return response()->json([
                    'status'=> "Error. Couldn't initiate transaction. Try again.",
                ]);
            }


        }


       
             return "Server error. Try again";
        
    }



    /* 
    --- Building Levy Payments
    */
    public function process_bl_payment(Request $request)
    {
        if ($_POST) {
            $year = $request->year;

            $get_BL_code = $request->code;

           

            $validationData['year'] = 'required';

            $validator = Validator::make($request->all(), $validationData);

            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            $getFee = $request->value;

            if (!$getFee) {
                return response()->json([
                    'status'=> "Invalid payment or payment is disabled.",
                ]);
            }

             $email = session()->get('email');

            $checkIfPaidBefore = DB::table('transactions')
                ->where([
                    ['fee_id','=', $get_BL_code],
                    ['type','=', 'BL'],
                    ['abd_year','=', $year],
                    ['email','=', $email],
                    ['status','=', '1'],
                ])
                ->whereNull('deleted_at')
                ->get();

            if (count($checkIfPaidBefore)) {
                return response()->json([
                    'status'=> "Oops! You have already made this payment.",
                ]);
            } 

           
            $data_to_hash = $get_BL_code.$email.date('Y_m_d_i_s');
            $tx_ref = hash('sha256', $data_to_hash);

            $data = [
                'tx_ref' => $tx_ref, 
                'year' => $year, 
                'code' => $get_BL_code, 
                'amount' => $getFee,
                'category' => $request->category
            ];
            
            if ($getFee <= 0) {
                return response()->json([
                    'status'=> "Oops! Invalid amount.",
                ]);
            }
            
            session($data); //  set tx_ref
    
            $payAmount = $getFee;
    
            // 126700 caps AT N2000 for paystack
            if ($payAmount >= 126700) {
                $payAmount = $getFee;
            } elseif ($payAmount >= 10000 AND $payAmount <= 120000) {
                $payAmount = (0.01 * $getFee) + $getFee;
            }

            if($payAmount < 2500){// waive N100 flat fee
                $final_amt = $payAmount / (1 - 0.015); 
                $tnx_fee = 0.015 * $payAmount;

                if($tnx_fee > 2000){// capped fee to N2000
                    $tnx_fee = 2000;
                    $final_amt = $payAmount + 2000; 
                }

            }else{// include N100 flat fee

                $final_amt = ($payAmount+100) / (1 - 0.015); 
                $tnx_fee = 0.015 * ($payAmount+100);

                if($tnx_fee > 2000){// capped fee to N2000
                    $tnx_fee = 2000;
                    $final_amt = $payAmount + 2000; 
                }
            }

            $TnxData = [
                'email' => $email,
                'amount' => round($final_amt+55).'00',
                'reference' => $tx_ref,
            ];

            // dd($TnxData);

            $statusInitTnx = $this->initiateBL($TnxData);
            // dd($statusInitTnx);

            if($statusInitTnx['status'] == "true"){
                return response()->json([
                    'status'=> "success",
                    'data'=> $statusInitTnx['data']['authorization_url'],
                ]);
            }else{
                return response()->json([
                    'status'=> "Error. Couldn't initiate transaction. Try again.",
                ]);
            }

        }

        return "Server error. Try again";
        
    }

    /* 
    ---Law Week Due Payments
    */
    

    public function process_lwd_payment(Request $request)
    {
        if ($_POST) {
            $year = $request->year;
            $category = $request->category;
            $get_LWD_code = $request->code;

           

            $validationData['year'] = 'required';

            $validator = Validator::make($request->all(), $validationData);

            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            $getFee = $request->value;

            if (!$getFee) {
                return response()->json([
                    'status'=> "Invalid payment or payment is disabled.",
                ]);
            }

             $email = session()->get('email');

            $checkIfPaidBefore = DB::table('transactions')
                ->where([
                    ['fee_id','=', $get_LWD_code],
                    ['type','=', 'LWD'],
                    ['abd_year','=', $year],
                    ['email','=', $email],
                    ['status','=', '1'],
                ])
                ->whereNull('deleted_at')
                ->get();

            if (count($checkIfPaidBefore)) {
                return response()->json([
                    'status'=> "Oops! You have already made this payment.",
                ]);
            } 

           
            $data_to_hash = $get_LWD_code.$email.date('Y_m_d_i_s');
            $tx_ref = hash('sha256', $data_to_hash);

            $data = [
                'tx_ref' => $tx_ref, 
                'year' => $year, 
                'code' => $get_LWD_code, 
                'amount' => $getFee,
                'category' => $category
            ];
            
            if ($getFee <= 0) {
                return response()->json([
                    'status'=> "Oops! Invalid amount.",
                ]);
            }
            
            session($data); //  set tx_ref
    
            $payAmount = $getFee;
    
            // 126700 caps AT N2000 for paystack
            if ($payAmount >= 126700) {
                $payAmount = $getFee;
            } elseif ($payAmount >= 10000 AND $payAmount <= 120000) {
                $payAmount = (0.01 * $getFee) + $getFee;
            }

            if($payAmount < 2500){// waive N100 flat fee
                $final_amt = $payAmount / (1 - 0.015); 
                $tnx_fee = 0.015 * $payAmount;

                if($tnx_fee > 2000){// capped fee to N2000
                    $tnx_fee = 2000;
                    $final_amt = $payAmount + 2000; 
                }

            }else{// include N100 flat fee

                $final_amt = ($payAmount+100) / (1 - 0.015); 
                $tnx_fee = 0.015 * ($payAmount+100);

                if($tnx_fee > 2000){// capped fee to N2000
                    $tnx_fee = 2000;
                    $final_amt = $payAmount + 2000; 
                }
            }



            $TnxData = [
                'email' => $email,
                'amount' => round($final_amt+55).'00',
                'reference' => $tx_ref,
            ];

            // dd($TnxData);

            $statusInitTnx = $this->initiateLWD($TnxData);
            // dd($statusInitTnx);
            
            if($statusInitTnx['status'] == 'true'){
                return response()->json([
                    'status'=> "success",
                    'data'=> $statusInitTnx['data']['authorization_url'],
                ]);
            }else{
                return response()->json([
                    'status'=> "Error. Couldn't initiate transaction. Try again.",
                ]);
            }
            // if ($statusInitTnx['status'] == 'true') {

                
            //     DB::table('transactions')->insert([
            //         'fee_id' => $get_LWD_code,
            //         'type' => 'LWD',
            //         'abd_year' => $year,
            //         'email' => $email,
            //         'tx_ref' => $tx_ref,
            //         'payment_method' => 'Paystack',
            //         'amount' => $getFee,
            //         'charged_amount' => round($final_amt + 55),
            //         'status' => '0', // pending
            //         'category' => $request->category,
            //         'sc_number' => null,
            //         'added_by' => $email,
            //         'month' => date('F'),
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ]);

            // if($statusInitTnx['status'] == 'true'){
            //     return response()->json([
            //         'status'=> "success",
            //         'data'=> $statusInitTnx['data']['authorization_url'],
            //     ]);
            // }else{
            //     return response()->json([
            //         'status'=> "Error. Couldn't initiate transaction. Try again.",
            //     ]);
            // }
        }


        return "Server error. Try again";
        
    }

    

    public function initiateABD(Array $TnxData) 
    {
        /*
        --- Paystack Initiate Transaction for FEE Payment
        */

        if(!count($TnxData)){return "Error. Couldn't initialize transaction. Try again";}
        if(env('APP_PAYMENT_ENV') == 'test'){
            $bearer = env('PSTK_TEST_SEC_KEY'); // Test Secret
            $TnxData['subaccount'] = env('PSTK_TEST_Subaccount');
        }else{
            $bearer = env('PSTK_LIVE_SEC_KEY'); // Live Secret
            $TnxData['subaccount'] = env('PSTK_LIVE_Subaccount');
        }
        $url = "https://api.paystack.co/transaction/initialize";
        $TnxData['callback_url'] = $this->urlHead.'/payments/verify-abd';
        $TnxData['currency'] = 'NGN';
        $TnxData['bearer'] = 'subaccount';

        // return $TnxData;

        $fields_string = http_build_query($TnxData);
        
        //open connection
        $ch = curl_init();
        
        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer ".$bearer,
            "Cache-Control: no-cache",
        ));
        
        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
        
        //execute post
        $result = curl_exec($ch);
        $result = json_decode($result, true);
        return $result;
    }


         public function initiateLWD(Array $TnxData) 
        {
            /*
            --- Paystack Initiate Transaction for FEE Payment
            */

            if(!count($TnxData)){return "Error. Couldn't initialize transaction. Try again";}
            if(env('APP_PAYMENT_ENV') == 'test'){
                $bearer = env('PSTK_TEST_SEC_KEY'); // Test Secret
                $TnxData['subaccount'] = env('PSTK_TEST_Subaccount');
            }else{
                $bearer = env('PSTK_LIVE_SEC_KEY'); // Live Secret
                $TnxData['subaccount'] = env('PSTK_LIVE_Subaccount');
            }
            $url = "https://api.paystack.co/transaction/initialize";
            $TnxData['callback_url'] = $this->urlHead.'/payments/verify-lwd';
            $TnxData['currency'] = 'NGN';
            $TnxData['bearer'] = 'subaccount';

            // return $TnxData;

            $fields_string = http_build_query($TnxData);
            
            //open connection
            $ch = curl_init();
            
            //set the url, number of POST vars, POST data
            curl_setopt($ch,CURLOPT_URL, $url);
            curl_setopt($ch,CURLOPT_POST, true);
            curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Authorization: Bearer ".$bearer,
                "Cache-Control: no-cache",
            ));
            
            //So that curl_exec returns the contents of the cURL; rather than echoing it
            curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
            
            //execute post
            $result = curl_exec($ch);
            $result = json_decode($result, true);
            return $result;
     }



     public function initiateBL(Array $TnxData) {
     
        /*
        --- Paystack Initiate Transaction for FEE Payment
        */

        if(!count($TnxData)){return "Error. Couldn't initialize transaction. Try again";}
        if(env('APP_PAYMENT_ENV') == 'test'){
            $bearer = env('PSTK_TEST_SEC_KEY'); // Test Secret
            $TnxData['subaccount'] = env('PSTK_TEST_Subaccount');
        }else{
            $bearer = env('PSTK_LIVE_SEC_KEY'); // Live Secret
            $TnxData['subaccount'] = env('PSTK_LIVE_Subaccount');
        }
        $url = "https://api.paystack.co/transaction/initialize";
        $TnxData['callback_url'] = $this->urlHead.'/payments/verify-bl';
        $TnxData['currency'] = 'NGN';
        $TnxData['bearer'] = 'subaccount';

        // return $TnxData;

        $fields_string = http_build_query($TnxData);
        
        //open connection
        $ch = curl_init();
        
        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer ".$bearer,
            "Cache-Control: no-cache",
        ));
        
        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
        
        //execute post
        $result = curl_exec($ch);
        $result = json_decode($result, true);
        return $result;
    }



    public function initiateDD(Array $TnxData) {
     
        /*
        --- Paystack Initiate Transaction for FEE Payment
        */

        if(!count($TnxData)){return "Error. Couldn't initialize transaction. Try again";}
        if(env('APP_PAYMENT_ENV') == 'test'){
            $bearer = env('PSTK_TEST_SEC_KEY'); // Test Secret
            $TnxData['subaccount'] = env('PSTK_TEST_Subaccount');
        }else{
            $bearer = env('PSTK_LIVE_SEC_KEY'); // Live Secret
            $TnxData['subaccount'] = env('PSTK_LIVE_Subaccount');
        }
        $url = "https://api.paystack.co/transaction/initialize";
        $TnxData['callback_url'] = $this->urlHead.'/payments/verify-dd';
        $TnxData['currency'] = 'NGN';
        $TnxData['bearer'] = 'subaccount';

        // return $TnxData;

        $fields_string = http_build_query($TnxData);
        
        //open connection
        $ch = curl_init();
        
        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer ".$bearer,
            "Cache-Control: no-cache",
        ));
        
        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
        
        //execute post
        $result = curl_exec($ch);
        $result = json_decode($result, true);
        return $result;
    }


    public function verify_abd(Request $request) 
    {
        //
        //Paystack verification for Fee payment
        //
        // dd($_GET);

        $email = session()->get('email');
        $tx_ref = session()->get('tx_ref');
        $code = session()->get('code');
        $year = session()->get('year');
        $amount = session()->get('amount');
        $category = session()->get('category');


        if ($request->trxref == null OR $request->reference == null) {
            $msg = "iziToast.error({
                title: 'Oops! Error. Invalid Verification. Payment wasn\'t successful. Try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $getFee = DB::table('settings')
            ->where([
                ['type','=', 'payments'],
                ['pay_code','=', $code],
            ])
            ->whereNull('deleted_at')
            ->get();

        if (!count($getFee)) {
            $msg = 'iziToast.error({ message: "<b>Invalid payment or payment is disabled.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $get_payment = DB::table('transactions')
            ->where([
                ['fee_id','=', $code],
                ['type','=', 'ABD'],
                ['abd_year','=', $year],
                ['email','=', $email],
                ['tx_ref','=', $request->trxref],
                ['status','=', '1'],
            ])
            ->whereNull('deleted_at')
            ->get();


        if (count($get_payment)) {
            $msg = "iziToast.error({
                title: 'Oops! Error. Duplicate Payment. Check and try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $result = array();
        //The parameter after verify/ is the transaction reference to be verified
        $url = 'https://api.paystack.co/transaction/verify/'.$request->trxref;
        if(env('APP_PAYMENT_ENV') == 'test'){
            $bearer = env('PSTK_TEST_SEC_KEY'); // Test Secret
        }else{
            $bearer = env('PSTK_LIVE_SEC_KEY'); // Live Secret
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt(
        $ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer '.$bearer] //
        );
        $request2 = curl_exec($ch);
        curl_close($ch);

        if ($request2) {
            $result = json_decode($request2, true);
            // print_r($result);
            if($result){
                if($result['data']){
                    //something came in
                    if($result['data']['status'] == 'success'){
                        // the transaction was successful, you can deliver value
                        // dd($result);
                        $insertData = [
                            'fee_id'=> $code,
                            'category' => $category,
                            'type'=> 'ABD',
                            'abd_year'=> $year,
                            'email'=> $email,
                            'tx_ref'=> $tx_ref,
                            'transaction_id'=> $result['data']['id'],
                            'payment_method'=> $result['data']['channel'],
                            'amount'=> $amount,
                            'charged_amount'=> ($result['data']['requested_amount']/100),
                            'added_by'=> $email,
                            'status'=> '1',
                            'month'=> date('Y-m'),
                            'created_at'=> date('Y-m-d H:i'),
                        ];
                        // dd($insertData);
                        
                        DB::table('transactions')->insertGetId($insertData); //store payment details

                        session()->forget('tx_ref');
                        session()->forget('code');
                        session()->forget('year');
                        session()->forget('amount');

                        $userAction = $this->full_name." made a payment for [".$getFee[0]->name." - ID:".$code."]";
                        $actionArray = [
                            'action'=> $userAction,
                            'type'=> 'Made Payment',
                        ];
                       // $this->insertUserAction($actionArray);

                        $msg = "iziToast.success({
                            title: 'Great! Your payment has been verified.',
                            message: '',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("sa/payments/manage-transactions/my/ABD");
                        
                    }else{
                        $msg = "iziToast.error({
                            title: 'Oops! Payment was not successful. Please try again',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("sa/payments/make-a-payment");
                    }
                }else{
                    // echo $result['message'];
                    $msg = "iziToast.error({
                        title: 'Oops! Payment was not successful. Please try again',
                        position: 'topCenter',
                        theme: 'light',
                        timeout: 20000,
                    });";
                    session()->flash('message', $msg);
                    return redirect("sa/payments/make-a-payment");
                }

            }else{
            //print_r($result);
            // die("Something went wrong while trying to convert the request variable to json. Uncomment the print_r command to see what is in the result variable.");
            die("Something went wrong while trying to verify payment. Please try again. If you were debited, kindly notify our support team with transaction details including your email used. Support - support@unyva.com");
            }
        }else{
            //var_dump($request);
            // die("Something went wrong while executing curl. Uncomment the var_dump line above this line to see what the issue is. Please check your CURL command to make sure everything is ok");
            die("Something went wrong while trying to verify payment. Please try again. If you were debited, kindly notify our support team with transaction details including your email used. Support - support@unyva.com");
        }
    }  



     public function verify_lwd(Request $request) {
    
        //
        //Paystack verification for Fee payment
        //
        // dd($_GET);

        $email = session()->get('email');
        $tx_ref = session()->get('tx_ref');
        $code = session()->get('code');
        $year = session()->get('year');
        $amount = session()->get('amount');
        $category = session()->get('category');

        if ($request->trxref == null OR $request->reference == null) {
            $msg = "iziToast.error({
                title: 'Oops! Error. Invalid Verification. Payment wasn\'t successful. Try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $getFee = DB::table('settings')
            ->where([
                ['type','=', 'payments'],
                ['pay_code','=', $code],
            ])
            ->whereNull('deleted_at')
            ->get();

        if (!count($getFee)) {
            $msg = 'iziToast.error({ message: "<b>Invalid payment or payment is disabled.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $get_payment = DB::table('transactions')
            ->where([
                ['fee_id','=', $code],
                ['type','=', 'LWD'],
                ['abd_year','=', $year],
                ['email','=', $email],
                ['tx_ref','=', $request->trxref],
                ['status','=', '1'],
            ])
            ->whereNull('deleted_at')
            ->get();


        if (count($get_payment)) {
            $msg = "iziToast.error({
                title: 'Oops! Error. Duplicate Payment. Check and try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $result = array();
        //The parameter after verify/ is the transaction reference to be verified
        $url = 'https://api.paystack.co/transaction/verify/'.$request->trxref;
        if(env('APP_PAYMENT_ENV') == 'test'){
            $bearer = env('PSTK_TEST_SEC_KEY'); // Test Secret
        }else{
            $bearer = env('PSTK_LIVE_SEC_KEY'); // Live Secret
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt(
        $ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer '.$bearer] //
        );
        $request2 = curl_exec($ch);
        curl_close($ch);

        if ($request2) {
            $result = json_decode($request2, true);
            // print_r($result);
            if($result){
                if($result['data']){
                    //something came in
                    if($result['data']['status'] == 'success'){
                        // the transaction was successful, you can deliver value
                        // dd($result);
                        $insertData = [
                            'fee_id'=> $code,
                            'type'=> 'LWD',
                            'category' => $category,
                            'abd_year'=> $year,
                            'email'=> $email,
                            'tx_ref'=> $tx_ref,
                            'transaction_id'=> $result['data']['id'],
                            'payment_method'=> $result['data']['channel'],
                            'amount'=> $amount,
                            'charged_amount'=> ($result['data']['requested_amount']/100),
                            'added_by'=> $email,
                            'status'=> '1',
                            'month'=> date('Y-m'),
                            'created_at'=> date('Y-m-d H:i'),
                        ];
                        // dd($insertData);
                        
                        DB::table('transactions')->insertGetId($insertData); //store payment details

                        session()->forget('tx_ref');
                        session()->forget('code');
                        session()->forget('year');
                        session()->forget('amount');

                        $userAction = $this->full_name." made a payment for [".$getFee[0]->name." - ID:".$code."]";
                        $actionArray = [
                            'action'=> $userAction,
                            'type'=> 'Made Payment',
                        ];
                        $this->insertUserAction($actionArray);

                        $msg = "iziToast.success({
                            title: 'Great! Your payment has been verified.',
                            message: '',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("sa/payments/manage-transactions/my/ABD");
                        
                    }else{
                        $msg = "iziToast.error({
                            title: 'Oops! Payment was not successful. Please try again',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("sa/payments/make-a-payment");
                    }
                }else{
                    // echo $result['message'];
                    $msg = "iziToast.error({
                        title: 'Oops! Payment was not successful. Please try again',
                        position: 'topCenter',
                        theme: 'light',
                        timeout: 20000,
                    });";
                    session()->flash('message', $msg);
                    return redirect("sa/payments/make-a-payment");
                }

            }else{
            //print_r($result);
            // die("Something went wrong while trying to convert the request variable to json. Uncomment the print_r command to see what is in the result variable.");
            die("Something went wrong while trying to verify payment. Please try again. If you were debited, kindly notify our support team with transaction details including your email used. Support - support@unyva.com");
            }
        }else{
            //var_dump($request);
            // die("Something went wrong while executing curl. Uncomment the var_dump line above this line to see what the issue is. Please check your CURL command to make sure everything is ok");
            die("Something went wrong while trying to verify payment. Please try again. If you were debited, kindly notify our support team with transaction details including your email used. Support - support@unyva.com");
        }
    }  




    public function verify_bl(Request $request) {
    
        //
        //Paystack verification for Fee payment
        //
        // dd($_GET);

        $email = session()->get('email');
        $tx_ref = session()->get('tx_ref');
        $code = session()->get('code');
        $year = session()->get('year');
        $amount = session()->get('amount');
        $category = session()->get('category');

        if ($request->trxref == null OR $request->reference == null) {
            $msg = "iziToast.error({
                title: 'Oops! Error. Invalid Verification. Payment wasn\'t successful. Try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $getFee = DB::table('settings')
            ->where([
                ['type','=', 'payments'],
                ['pay_code','=', $code],
            ])
            ->whereNull('deleted_at')
            ->get();

        if (!count($getFee)) {
            $msg = 'iziToast.error({ message: "<b>Invalid payment or payment is disabled.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $get_payment = DB::table('transactions')
            ->where([
                ['fee_id','=', $code],
                ['type','=', 'BL'],
                ['abd_year','=', $year],
                ['email','=', $email],
                ['tx_ref','=', $request->trxref],
                ['status','=', '1'],
            ])
            ->whereNull('deleted_at')
            ->get();


        if (count($get_payment)) {
            $msg = "iziToast.error({
                title: 'Oops! Error. Duplicate Payment. Check and try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $result = array();
        //The parameter after verify/ is the transaction reference to be verified
        $url = 'https://api.paystack.co/transaction/verify/'.$request->trxref;
        if(env('APP_PAYMENT_ENV') == 'test'){
            $bearer = env('PSTK_TEST_SEC_KEY'); // Test Secret
        }else{
            $bearer = env('PSTK_LIVE_SEC_KEY'); // Live Secret
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt(
        $ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer '.$bearer] //
        );
        $request2 = curl_exec($ch);
        curl_close($ch);

        if ($request2) {
            $result = json_decode($request2, true);
            // print_r($result);
            if($result){
                if($result['data']){
                    //something came in
                    if($result['data']['status'] == 'success'){
                        // the transaction was successful, you can deliver value
                        // dd($result);
                        $insertData = [
                            'fee_id'=> $code,
                            'type'=> 'BL',
                            'category' => $category,
                            'abd_year'=> $year,
                            'email'=> $email,
                            'tx_ref'=> $tx_ref,
                            'transaction_id'=> $result['data']['id'],
                            'payment_method'=> $result['data']['channel'],
                            'amount'=> $amount,
                            'charged_amount'=> ($result['data']['requested_amount']/100),
                            'added_by'=> $email,
                            'status'=> '1',
                            'month'=> date('Y-m'),
                            'created_at'=> date('Y-m-d H:i'),
                        ];
                        // dd($insertData);
                        
                        DB::table('transactions')->insertGetId($insertData); //store payment details

                        session()->forget('tx_ref');
                        session()->forget('code');
                        session()->forget('year');
                        session()->forget('amount');

                        $userAction = $this->full_name." made a payment for [".$getFee[0]->name." - ID:".$code."]";
                        $actionArray = [
                            'action'=> $userAction,
                            'type'=> 'Made Payment',
                        ];
                        $this->insertUserAction($actionArray);

                        $msg = "iziToast.success({
                            title: 'Great! Your payment has been verified.',
                            message: '',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("sa/payments/manage-transactions/my/ABD");
                        
                    }else{
                        $msg = "iziToast.error({
                            title: 'Oops! Payment was not successful. Please try again',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("sa/payments/make-a-payment");
                    }
                }else{
                    // echo $result['message'];
                    $msg = "iziToast.error({
                        title: 'Oops! Payment was not successful. Please try again',
                        position: 'topCenter',
                        theme: 'light',
                        timeout: 20000,
                    });";
                    session()->flash('message', $msg);
                    return redirect("sa/payments/make-a-payment");
                }

            }else{
            //print_r($result);
            // die("Something went wrong while trying to convert the request variable to json. Uncomment the print_r command to see what is in the result variable.");
            die("Something went wrong while trying to verify payment. Please try again. If you were debited, kindly notify our support team with transaction details including your email used. Support - support@unyva.com");
            }
        }else{
            //var_dump($request);
            // die("Something went wrong while executing curl. Uncomment the var_dump line above this line to see what the issue is. Please check your CURL command to make sure everything is ok");
            die("Something went wrong while trying to verify payment. Please try again. If you were debited, kindly notify our support team with transaction details including your email used. Support - support@unyva.com");
        }
    }  


    public function verify_dd(Request $request) {
    
        //
        //Paystack verification for Fee payment
        //
        // dd($_GET);

        $email = session()->get('email');
        $tx_ref = session()->get('tx_ref');
        $code = session()->get('code');
        $year = session()->get('year');
        $amount = session()->get('amount');
        $category = session()->get('category');

        if ($request->trxref == null OR $request->reference == null) {
            $msg = "iziToast.error({
                title: 'Oops! Error. Invalid Verification. Payment wasn\'t successful. Try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $getFee = DB::table('settings')
            ->where([
                ['type','=', 'payments'],
                ['pay_code','=', $code],
            ])
            ->whereNull('deleted_at')
            ->get();

        if (!count($getFee)) {
            $msg = 'iziToast.error({ message: "<b>Invalid payment or payment is disabled.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $get_payment = DB::table('transactions')
            ->where([
                ['fee_id','=', $code],
                ['type','=', 'DD'],
                ['abd_year','=', $year],
                ['email','=', $email],
                ['tx_ref','=', $request->trxref],
                ['status','=', '1'],
            ])
            ->whereNull('deleted_at')
            ->get();


        if (count($get_payment)) {
            $msg = "iziToast.error({
                title: 'Oops! Error. Duplicate Payment. Check and try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $result = array();
        //The parameter after verify/ is the transaction reference to be verified
        $url = 'https://api.paystack.co/transaction/verify/'.$request->trxref;
        if(env('APP_PAYMENT_ENV') == 'test'){
            $bearer = env('PSTK_TEST_SEC_KEY'); // Test Secret
        }else{
            $bearer = env('PSTK_LIVE_SEC_KEY'); // Live Secret
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt(
        $ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer '.$bearer] //
        );
        $request2 = curl_exec($ch);
        curl_close($ch);

        if ($request2) {
            $result = json_decode($request2, true);
            // print_r($result);
            if($result){
                if($result['data']){
                    //something came in
                    if($result['data']['status'] == 'success'){
                        // the transaction was successful, you can deliver value
                        // dd($result);
                        $insertData = [
                            'fee_id'=> $code,
                            'type'=> 'DD',
                            'category' => $category,
                            'abd_year'=> $year,
                            'email'=> $email,
                            'tx_ref'=> $tx_ref,
                            'transaction_id'=> $result['data']['id'],
                            'payment_method'=> $result['data']['channel'],
                            'amount'=> $amount,
                            'charged_amount'=> ($result['data']['requested_amount']/100),
                            'added_by'=> $email,
                            'status'=> '1',
                            'month'=> date('Y-m'),
                            'created_at'=> date('Y-m-d H:i'),
                        ];
                        // dd($insertData);
                        
                        DB::table('transactions')->insertGetId($insertData); //store payment details

                        session()->forget('tx_ref');
                        session()->forget('code');
                        session()->forget('year');
                        session()->forget('amount');

                        $userAction = $this->full_name." made a payment for [".$getFee[0]->name." - ID:".$code."]";
                        $actionArray = [
                            'action'=> $userAction,
                            'type'=> 'Made Payment',
                        ];
                        $this->insertUserAction($actionArray);

                        $msg = "iziToast.success({
                            title: 'Great! Your payment has been verified.',
                            message: '',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("sa/payments/manage-transactions/my/ABD");
                        
                    }else{
                        $msg = "iziToast.error({
                            title: 'Oops! Payment was not successful. Please try again',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("sa/payments/make-a-payment");
                    }
                }else{
                    // echo $result['message'];
                    $msg = "iziToast.error({
                        title: 'Oops! Payment was not successful. Please try again',
                        position: 'topCenter',
                        theme: 'light',
                        timeout: 20000,
                    });";
                    session()->flash('message', $msg);
                    return redirect("sa/payments/make-a-payment");
                }

            }else{
            //print_r($result);
            // die("Something went wrong while trying to convert the request variable to json. Uncomment the print_r command to see what is in the result variable.");
            die("Something went wrong while trying to verify payment. Please try again. If you were debited, kindly notify our support team with transaction details including your email used. Support - support@unyva.com");
            }
        }else{
            //var_dump($request);
            // die("Something went wrong while executing curl. Uncomment the var_dump line above this line to see what the issue is. Please check your CURL command to make sure everything is ok");
            die("Something went wrong while trying to verify payment. Please try again. If you were debited, kindly notify our support team with transaction details including your email used. Support - support@unyva.com");
        }
    }  





     
    /* 
    --- Other Payments
    */
    public function process_payment($fid = null)
    {
        if (session()->get('email') == 'portal@nbaenugu.org.ng') {
            $msg = 'iziToast.error({ message: "<b>Oops! Your account is not allowed to take this action</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }
        
        if ($fid == null) {
            $msg = 'iziToast.error({ message: "<b>Invalid Fee.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $getFee = DB::table('fees')
            ->where([
                ['id','=', $fid],
                ['status','=', '1'],
            ])
            ->whereNull('deleted_at')
            ->get();

        if (!count($getFee)) {
            $msg = 'iziToast.error({ message: "<b>Invalid Fee or Fee is disabled.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $checkIfPaidBefore = DB::table('transactions')
            ->where([
                ['fee_id','=', $fid],
                ['email','=', $this->user_email],
                ['status','=', '1'],
            ])
            ->whereNull('deleted_at')
            ->get();

        if (count($checkIfPaidBefore)) {
            $msg = 'iziToast.error({ message: "<b>Oops! You have already made this payment.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $email = session()->get('email');
        $data_to_hash = $fid.$email.date('Y_m_d_i_s');
        $tx_ref = hash('sha256', $data_to_hash);

        $data = [
            'tx_ref' => $tx_ref, 
            'fid' => $fid, 
            'amount' => $getFee[0]->amount, 
        ];

        if ($getFee[0]->amount <= 0) {
            $msg = 'iziToast.error({ message: "<b>Oops! Invalid amount</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }
        
        session($data); //  set tx_ref

        $payAmount = $getFee[0]->amount;

        // 126700 caps AT N2000 for paystack
        if ($payAmount >= 126700) {
            $payAmount = $getFee[0]->amount;
        } elseif ($payAmount >= 10000 AND $payAmount <= 120000) {
            $payAmount = (0.01 * $getFee[0]->amount) + $getFee[0]->amount;
        } 

        
        if($payAmount < 2500){// waive N100 flat fee
            $final_amt = $payAmount / (1 - 0.015); 
            $tnx_fee = 0.015 * $payAmount;

            if($tnx_fee > 2000){// capped fee to N2000
                $tnx_fee = 2000;
                $final_amt = $payAmount + 2000; 
            }

        }else{// include N100 flat fee

            $final_amt = ($payAmount+100) / (1 - 0.015); 
            $tnx_fee = 0.015 * ($payAmount+100);

            if($tnx_fee > 2000){// capped fee to N2000
                $tnx_fee = 2000;
                $final_amt = $payAmount + 2000; 
            }
        }

        $TnxData = [
            'email' => $this->user_email,
            'amount' => round($final_amt+5).'00',
            'reference' => $tx_ref,
        ];

        // dd($TnxData);
        // return response()->json([
        //     'status'=> $TnxData,
        // ]);

        $statusInitTnx = $this->initiateOP($TnxData);
        // dd($statusInitTnx);

        if($statusInitTnx['status'] == 'true'){
            return redirect($statusInitTnx['data']['authorization_url']);
        }else{
            // dd($statusInitTnx['message']);
            $msg = "iziToast.error({
                title: 'Error. Couldn\'t initiate transaction. Try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }
        
    }

    public function initiateOP(Array $TnxData) 
    {
        /*
        --- Paystack Initiate Transaction for FEE Payment
        */

        if(!count($TnxData)){return "Error. Couldn't initialize transaction. Try again";}
        if(env('APP_PAYMENT_ENV') == 'test'){
            $bearer = env('PSTK_TEST_SEC_KEY'); // Test Secret
            $TnxData['subaccount'] = env('PSTK_TEST_Subaccount');
        }else{
            $bearer = env('PSTK_LIVE_SEC_KEY'); // Live Secret
            $TnxData['subaccount'] = env('PSTK_LIVE_Subaccount');
        }
        $url = "https://api.paystack.co/transaction/initialize";
        $TnxData['callback_url'] = $this->urlHead.'/payments/verify-op';
        $TnxData['currency'] = 'NGN';
        $TnxData['bearer'] = 'subaccount';

        // return $TnxData;

        $fields_string = http_build_query($TnxData);
        
        //open connection
        $ch = curl_init();
        
        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer ".$bearer,
            "Cache-Control: no-cache",
        ));
        
        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
        
        //execute post
        $result = curl_exec($ch);
        $result = json_decode($result, true);
        return $result;
    }

    public function verify_op(Request $request) 
    {
        //
        //Paystack verification for Fee payment
        //
        // dd($_GET);

        $email = session()->get('email');
        $tx_ref = session()->get('tx_ref');
        $fid = session()->get('fid');
        $amount = session()->get('amount');

        if ($request->trxref == null OR $request->reference == null) {
            $msg = "iziToast.error({
                title: 'Oops! Error. Invalid Verification. Payment wasn\'t successful. Try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $getFee = DB::table('fees')
            ->where([
                ['id','=', $fid],
                ['status','=', '1'],
            ])
            ->whereNull('deleted_at')
            ->get();

        if (!count($getFee)) {
            $msg = 'iziToast.error({ message: "<b>Invalid Fee or Fee is not active.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $get_payment = DB::table('transactions')
                        ->where([
                                ['fee_id','=', $fid],
                                ['email','=', $email],
                                ['tx_ref','=', $request->trxref],
                            ])
                        ->whereNull('deleted_at')
                        ->get();

        if (count($get_payment)) {
            $msg = "iziToast.error({
                title: 'Oops! Error. Duplicate Payment. Check and try again.',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
            });";
            session()->flash('message', $msg);
            return redirect(url()->previous());
        }

        $result = array();
        //The parameter after verify/ is the transaction reference to be verified
        $url = 'https://api.paystack.co/transaction/verify/'.$request->trxref;
        if(env('APP_PAYMENT_ENV') == 'test'){
            $bearer = env('PSTK_TEST_SEC_KEY'); // Test Secret
        }else{
            $bearer = env('PSTK_LIVE_SEC_KEY'); // Live Secret
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt(
        $ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer '.$bearer] //
        );
        $request2 = curl_exec($ch);
        curl_close($ch);

        if ($request2) {
            $result = json_decode($request2, true);
            // print_r($result);
            if($result){
                if($result['data']){
                    //something came in
                    if($result['data']['status'] == 'success'){
                        // the transaction was successful, you can deliver value
                        // dd($result);
                        $insertData = [
                            'fee_id'=> $fid,
                            'type'=> 'OP',
                            'email'=> $email,
                            'tx_ref'=> $tx_ref,
                            'transaction_id'=> $result['data']['id'],
                            'payment_method'=> $result['data']['channel'],
                            'amount'=> $amount,
                            'charged_amount'=> ($result['data']['requested_amount']/100),
                            'added_by'=> $email,
                            'status'=> '1',
                            'month'=> date('Y-m'),
                            'date_of_payment'=> $this->data_date,
                            'created_at'=> $this->data_date,
                        ];
                        // dd($insertData);
                        
                        DB::table('transactions')->insertGetId($insertData); //store payment details

                        session()->forget('tx_ref');
                        session()->forget('fid');
                        session()->forget('amount');

                        $userAction = $this->full_name." made a payment for [".$getFee[0]->name." - ID:".$fid."]";
                        $actionArray = [
                            'action'=> $userAction,
                            'type'=> 'Made Payment',
                        ];
                        $this->insertUserAction($actionArray);

                        $msg = "iziToast.success({
                            title: 'Great! Your payment has been verified.',
                            message: '',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("sa/payments/manage-transactions/my/OP");
                        
                    }else{
                        $msg = "iziToast.error({
                            title: 'Oops! Payment was not successful. Please try again',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("sa/payments/make-a-payment");
                    }
                }else{
                    // echo $result['message'];
                    $msg = "iziToast.error({
                        title: 'Oops! Payment was not successful. Please try again',
                        position: 'topCenter',
                        theme: 'light',
                        timeout: 20000,
                    });";
                    session()->flash('message', $msg);
                    return redirect("sa/payments/make-a-payment");
                }

            }else{
            //print_r($result);
            // die("Something went wrong while trying to convert the request variable to json. Uncomment the print_r command to see what is in the result variable.");
            die("Something went wrong while trying to verify payment. Please try again. If you were debited, kindly notify our support team with transaction details including your email used. Support - support@nbaenugu.org.ng");
            }
        }else{
            //var_dump($request);
            // die("Something went wrong while executing curl. Uncomment the var_dump line above this line to see what the issue is. Please check your CURL command to make sure everything is ok");
            die("Something went wrong while trying to verify payment. Please try again. If you were debited, kindly notify our support team with transaction details including your email used. Support - support@nbaenugu.org.ng");
        }
    }  

    // 
    // Process Manual Payment
    // 
    public function manual_process_abd($member_id)
    {

        $getMember = DB::table('members')
            ->join('accounts','members.email','accounts.email')
            ->where([
                ['members.id', '=', $member_id],
                ['members.email', '!=', $this->user_email],
                ['members.email', '!=', 'member@nbaenugu.org.ng'],
            ])
            ->whereNull('members.deleted_at')
            ->select('members.*','accounts.role')
            ->get();

        if (!count($getMember)) {
            $msg = 'iziToast.error({ message: "<b>Invalid member profile.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url('sa/explore-members'));
        }

        if (!count($getMember)) {
            $year_of_call = date('Y');
        }else{
            $year_of_call = $getMember[0]->year_of_call;
        }

        $getMemberTnx = DB::table('transactions')
            ->where([
                ['email', '=', $getMember[0]->email],
                ['status', '=', '1'],
                ['type', '=', 'ABD'],
            ])
            ->whereNull('deleted_at')
            ->get();

        $tnxArray = [];
        foreach ($getMemberTnx as $value) {
            $tnxArray[$value->abd_year] = $value->abd_year;
        }

        $viewData = [
            'meta_title'=> "Process Annual Branch Due for ".strtoupper($getMember[0]->first_name)." ".strtoupper($getMember[0]->last_name)." | NBA Enugu Member Portal",
            'meta_desc'=> '...',
            'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
            'user'=> $getMember[0],
            'year_of_call'=> $year_of_call,
            'tnxArray'=> $tnxArray,
         ];

         return view('super_admin/manual_process_abd', $viewData);

    }

    public function save_manual_process_abd($member_id, Request $request)
    {
        if ($_POST) {
            // return $_POST;

            $added_by = session()->get('email');

            $year = $request->year;
            $mode_of_payment = $request->mode_of_payment;
            $date_of_payment = $request->date_of_payment;
            $payment_reference = $request->payment_reference;

            $validator = Validator::make($request->all(), [
                'year' => 'required',
                'mode_of_payment' => 'required',
                'date_of_payment' => 'required',
            ]);
    
            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            $getMember = DB::table('members')
                ->join('accounts','members.email','accounts.email')
                ->where([
                    ['members.id', '=', $member_id],
                ])
                ->whereNull('members.deleted_at')
                ->select('members.*','accounts.role')
                ->get();

            if (!count($getMember)) {
                return response()->json([
                    'status'=> "Invalid member.",
                ]);
            }

            $get_ABD_code = $this->get_ABD_code_2($getMember[0]->email, $year);

            $codes = ['code1','code2','code3','code4','code5','code6','code7',];

            if (!in_array($get_ABD_code, $codes)) {
                return response()->json([
                    'status'=> "Could not get member's due amount.",
                ]);
            }

            $checkIfPaidBefore = DB::table('transactions')
                ->where([
                    ['fee_id','=', $get_ABD_code],
                    ['type','=', 'ABD'],
                    ['abd_year','=', $year],
                    ['email','=', $getMember[0]->email],
                    ['status','=', '1'],
                ])
                ->whereNull('deleted_at')
                ->get();

            if (count($checkIfPaidBefore)) {
                return response()->json([
                    'status'=> "Oops! You have already made this payment.",
                ]);
            }

            $yearsArray= [];
            for ($yr=($getMember[0]->year_of_call+1); $yr < $year; $yr++) {
                $yearsArray[$yr]=$yr;
            }
            // return $yearsArray;

            $checkIfOutstanding = DB::table('transactions')
                ->where([
                    ['type','=', 'ABD'],
                    ['email','=', $getMember[0]->email],
                ])
                ->whereIn('abd_year', $yearsArray)
                ->whereNull('deleted_at')
                ->get();

            if (count($checkIfOutstanding) != count($yearsArray)) {
                return response()->json([
                    'status'=> "You must clear previous years before paying for this year.",
                ]);
            }

            $data_to_hash = $year.$getMember[0]->email.date('Y_m_d_i_s');
            $tx_ref = hash('sha256', $data_to_hash);

            if($mode_of_payment == 'Cash'){
                $transaction_id = "MP".$this->randNumber(10);
            }else{
                $transaction_id = "MP".$payment_reference;
            }

            $getFee = DB::table('settings')
                ->where([
                    ['type','=', 'payments'],
                    ['pay_code','=', $get_ABD_code],
                ])
                ->whereNull('deleted_at')
                ->get();

            if (!count($getFee)) {
                return response()->json([
                    'status'=> "Invalid due amount.",
                ]);
            }

            $data = [
                'fee_id'=> $get_ABD_code,
                'type'=> "ABD",
                'abd_year'=> $year,
                'sc_number'=> $getMember[0]->sc_number,
                'email'=> $getMember[0]->email,
                'tx_ref'=> $tx_ref,
                'transaction_id'=> $transaction_id,
                'payment_method'=> strtolower($mode_of_payment),
                'amount'=> $getFee[0]->value,
                'charged_amount'=> $getFee[0]->value,
                'date_of_payment'=> date('Y-m-d', strtotime($date_of_payment)),
                'added_by'=> $added_by,
                'status'=> '1',
                'month'=> date('Y-m'),
                'created_at' => $this->data_date,
            ];

            // return $data;

            $name = "{$getMember[0]->first_name} {$getMember[0]->last_name}";

            $newID = DB::table('transactions')->insertGetId($data);

            $userAction = $this->full_name." accepted a manual branch due for [".$name." - ID:".$newID."]";
            $actionArray = [
                'action'=> $userAction,
                'type'=> 'Manual Payment',
            ];
            $this->insertUserAction($actionArray);

            $msg = "iziToast.success({
                title: 'Payemnt saved successfully!',
                message: '',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
                });";
 
            session()->flash('message', $msg);

            $return_url = url('sa/payments/manage-transactions/all?search='.$transaction_id);

            return response()->json([
                'status'=> "success",
                'data'=> $return_url,
            ]);
        }

        return "Server error. Try again";
    }
    
    

    //  -----> END Process Manual Payment


    public function manage_transactions($viewing_type='all', $payment_type=null, Request $request)
    {     
        # Get ALl Transactions
        $whereData = [
            // ['status','=', '1'],
        ];

        if($request->search == null){

            if ($viewing_type=='my') {
                # Get User Transactions ONLY
                $whereData[] = ['transactions.email','=', $this->user_email];
            }

            switch ($payment_type) {
                case 'ABD':
                    # Get Annual Branch Dues
                    $whereData[] = ['transactions.type','=', 'ABD'];
                    $whereData[] = ['transactions.email','=', $this->user_email];
                    break;

                case 'LWD':
                    # Get Law Week Dues
                    $whereData[] = ['transactions.type','=', 'LWD'];
                    $whereData[] = ['transactions.email','=', $this->user_email];
                    break;

                case 'DD':
                    # Get Dinner Dues
                    $whereData[] = ['transactions.type','=', 'DD'];
                    $whereData[] = ['transactions.email','=', $this->user_email];
                    break;

                case 'BL':
                    # Get Building Levy
                    $whereData[] = ['transactions.type','=', 'BL'];
                    $whereData[] = ['transactions.email','=', $this->user_email];
                    break;

                case 'OP':
                    # Get Other Payments
                    $whereData[] = ['transactions.type','=', 'OP'];
                    break;
                
                default:
                    # NULL - Get All payment types
                    break;
            }

            // dd($whereData);

            $sumTxn = DB::table('transactions')
                ->where($whereData)
                ->whereNull('deleted_at')
                ->sum('amount');

            $getTransactions = DB::table('transactions')
                ->join('members','transactions.email','members.email')
                ->where($whereData)
                ->whereNull('transactions.deleted_at')
                ->orderBy('transactions.created_at','DESC')
                ->select('transactions.*','members.first_name','members.last_name','members.sc_number','members.year_of_call','members.image')
                ->paginate(25);
        }else{

            $sumTxn = DB::table('transactions')
                ->join('members','transactions.email','members.email')
                ->where($whereData)
                ->where(function ($query) use($request){
                    $query->where('transactions.transaction_id', 'like', '%'.$request->search.'%')
                    ->orWhere('members.first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('members.last_name', 'like', '%'.$request->search.'%');
                })
                ->whereNull('transactions.deleted_at')
                ->sum('transactions.amount');

            $getTransactions = DB::table('transactions')
                ->join('members','transactions.email','members.email')
                ->where($whereData)
                ->where(function ($query) use($request){
                    $query->where('transactions.transaction_id', 'like', '%'.$request->search.'%')
                    ->orWhere('members.first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('members.last_name', 'like', '%'.$request->search.'%');
                })
                ->whereNull('transactions.deleted_at')
                ->select('transactions.*','members.first_name','members.last_name','members.sc_number','members.year_of_call','members.image')
                ->orderBy('transactions.created_at','DESC')
                ->paginate(25);
        }

        $viewData = [
           'meta_title'=> 'Manage Transactions | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'transactions'=>$getTransactions,
           'viewing_type'=>$viewing_type,
           'payment_type'=>$payment_type,
           'sumTxn'=>$sumTxn,
           'search'=> $request->search,
        ];

        return view('super_admin/manage_transactions', $viewData);
    }


    public function payment_receipt($tnx_id)
    {      

        $getTnx = DB::table('transactions')
            ->join('members','transactions.email','members.email')
            ->where('transactions.transaction_id', '=', $tnx_id)
            ->whereNull('transactions.deleted_at')
            ->select('transactions.*','members.residential_address','members.year_of_call','members.first_name','members.last_name')
            ->get();

        if (!count($getTnx)) {
            return redirect(url()->previous());
        }

        $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
        $amount = $f->format($getTnx[0]->amount);

        switch ($getTnx[0]->type) {
            case 'ABD':
                $viewData = [
                    'meta_title'=> "Receipt #{$tnx_id} | NBA Enugu Member Portal",
                    'meta_desc'=> '...',
                    'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
                    'tnx'=> $getTnx[0],
                    'tnx_id'=> $tnx_id,
                    'amount'=> $amount,
                ];
        
                return view('super_admin/receipt_abd', $viewData);
                break;

            case 'OP':
                $getFee = DB::table('fees')
                    ->where('id', '=', $getTnx[0]->fee_id)
                    ->whereNull('deleted_at')
                    ->get();

                if (!count($getFee)) {
                    $msg = 'iziToast.error({ message: "<b>No receipt found. Try again.</b>", position: "topCenter", theme: "light", timeout:10000 })';
                    session()->flash('message', $msg);
                    return redirect(url()->previous());
                }

                $viewData = [
                    'meta_title'=> "Receipt #{$tnx_id} | NBA Enugu Member Portal",
                    'meta_desc'=> '...',
                    'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
                    'fee'=> $getFee[0],
                    'tnx'=> $getTnx[0],
                    'tnx_id'=> $tnx_id,
                    'amount'=> $amount,
                ];
        
                return view('super_admin/receipt_op', $viewData);
                break;
            
            default:
                $msg = 'iziToast.error({ message: "<b>No receipt found. Try again.</b>", position: "topCenter", theme: "light", timeout:10000 })';
                session()->flash('message', $msg);
                return redirect(url()->previous());
                break;
        }
    }



    public function explore_members(Request $request)
    {     
        if($request->search == null){

            $activeMembers = DB::table('members')
                ->where([
                    ['status', '=', '1'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->whereNull('deleted_at')
                ->count();

            $inactiveMembers = DB::table('members')
                ->where([
                    ['status', '=', '0'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->whereNull('deleted_at')
                ->count();

            $getUsers = DB::table('members')
                ->where([
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->whereNull('deleted_at')
                ->orderBy('first_name','ASC')
                ->paginate(25);
        }else{

            $activeMembers = DB::table('members')
                ->where([
                    ['status', '=', '1'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->where(function ($query) use($request){
                    $query->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('sc_number', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->count();

            $inactiveMembers = DB::table('members')
                ->where([
                    ['status', '=', '0'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->where(function ($query) use($request){
                    $query->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('sc_number', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->count();

            $getUsers = DB::table('members')
                ->where([
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->where(function ($query) use($request){
                    $query->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('sc_number', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->orderBy('first_name','ASC')
                ->paginate(25);
        }
        

        $viewData = [
           'meta_title'=> 'Explore Members | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'users'=>$getUsers,
           'activeMembers'=>$activeMembers,
           'inactiveMembers'=>$inactiveMembers,
           'search'=> $request->search,
        ];

        return view('super_admin/explore_members', $viewData);
    }

    public function explore_members_enabled(Request $request)
    {     

        if($request->search == null){

            $activeMembers = DB::table('members')
                ->where([
                    ['status', '=', '1'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->whereNull('deleted_at')
                ->count();

            $inactiveMembers = DB::table('members')
                ->where([
                    ['status', '=', '0'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->whereNull('deleted_at')
                ->count();

            $getUsers = DB::table('members')
                ->where([
                    ['status', '=', '1'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->whereNull('deleted_at')
                ->orderBy('first_name','ASC')
                ->paginate(25);
        }else{

            $activeMembers = DB::table('members')
                ->where([
                    ['status', '=', '1'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->where(function ($query) use($request){
                    $query->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('sc_number', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->count();

            $inactiveMembers = DB::table('members')
                ->where([
                    ['status', '=', '0'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->where(function ($query) use($request){
                    $query->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('sc_number', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->count();

            $getUsers = DB::table('members')
                ->where([
                    ['status', '=', '1'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->where(function ($query) use($request){
                    $query->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('sc_number', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->orderBy('first_name','ASC')
                ->paginate(25);
        }
        

        $viewData = [
           'meta_title'=> 'Explore Members | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'users'=>$getUsers,
           'activeMembers'=>$activeMembers,
           'inactiveMembers'=>$inactiveMembers,
           'search'=> $request->search,
           'status'=> 'Enabled',
        ];

        return view('super_admin/explore_members', $viewData);
    }

    public function explore_members_disabled(Request $request)
    {     

        if($request->search == null){

            $activeMembers = DB::table('members')
                ->where([
                    ['status', '=', '1'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->whereNull('deleted_at')
                ->count();

            $inactiveMembers = DB::table('members')
                ->where([
                    ['status', '=', '0'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->whereNull('deleted_at')
                ->count();

            $getUsers = DB::table('members')
                ->where([
                    ['status', '=', '0'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->whereNull('deleted_at')
                ->orderBy('first_name','ASC')
                ->paginate(25);
        }else{

            $activeMembers = DB::table('members')
                ->where([
                    ['status', '=', '1'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->where(function ($query) use($request){
                    $query->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('sc_number', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->count();

            $inactiveMembers = DB::table('members')
                ->where([
                    ['status', '=', '0'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->where(function ($query) use($request){
                    $query->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('sc_number', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->count();

            $getUsers = DB::table('members')
                ->where([
                    ['status', '=', '0'],
                    ['email', '!=', 'member@nbaenugu.org.ng'],
                    ['email', '!=', 'teraniumco@gmail.com'],
                ])
                ->where(function ($query) use($request){
                    $query->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('sc_number', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->orderBy('first_name','ASC')
                ->paginate(25);
        }
        

        $viewData = [
           'meta_title'=> 'Explore Members | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'users'=>$getUsers,
           'activeMembers'=>$activeMembers,
           'inactiveMembers'=>$inactiveMembers,
           'search'=> $request->search,
           'status'=> 'Disabled',
        ];

        return view('super_admin/explore_members', $viewData);
    }


    public function status_member($mid=null,$val=null)
    {
        $statusArray = ['0','1'];

        if(!in_array($val, $statusArray)){
            return;
        }

        $get_member = DB::table('members')
                    ->where([
                            ['email', '!=', 'member@nbaenugu.org.ng'],
                            ['email', '!=', 'teraniumco@gmail.com'],
                            ['email', '!=', $this->user_email],
                            ['id','=', $mid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($get_member)) {
            return 'Invalid member';
        }

        DB::table('members')
            ->where('id', $mid)
            ->update(['status'=>$val, 'updated_at'=> date("Y-m-d H:i")]);

        DB::table('accounts')
            ->where('email', $get_member[0]->email)
            ->update(['status'=>$val, 'updated_at'=> date("Y-m-d H:i")]);

        if ($val == 1) {
            $status = 'Enabled';
        }else{
            $status = 'Disabled';
        }

        $userAction = $this->full_name." changed a member's status to ".$status." [{$get_member[0]->first_name} {$get_member[0]->last_name} - ID:".$mid."]";
        $actionArray = [
            'action'=> $userAction,
            'type'=> 'Status Member',
        ];
        $this->insertUserAction($actionArray);

        $msg = 'iziToast.success({ message: "<b>Status Changed.</b>", position: "topCenter", theme: "light", timeout:10000 })';
        session()->flash('message', $msg);
        return 'success';
    }


    public function member_profile($member_id, Request $request)
    {     

        $getUser = DB::table('members')
            ->join('accounts','members.email','accounts.email')
            ->where([
                ['members.id', '=', $member_id],
                ['members.email', '!=', $this->user_email],
                ['members.email', '!=', 'member@nbaenugu.org.ng'],
            ])
            ->whereNull('members.deleted_at')
            ->select('members.*','accounts.role')
            ->get();

        if (!count($getUser)) {
            $msg = 'iziToast.error({ message: "<b>Invalid member profile.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return redirect(url('sa/explore-members'));
        }

        $viewData = [
            'meta_title'=> "Member Profile - {$getUser[0]->first_name} {$getUser[0]->last_name} | NBA Enugu Member Portal",
            'meta_desc'=> '...',
            'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
            'user'=> $getUser[0],
         ];

        
        switch ($request->v) {
            case 'transactions':
                $getTransactions = DB::table('transactions')
                    ->where([
                        ['email', '=', $getUser[0]->email],
                        ['email', '!=', $this->user_email],
                        ['email', '!=', 'member@nbaenugu.org.ng'],
                        ['email', '!=', 'teraniumco@gmail.com'],
                    ])
                    ->whereNull('deleted_at')
                    ->orderBy('created_at','DESC')
                    ->paginate(25);

                $viewData['transactions'] = $getTransactions;
                return view('super_admin/member_profile_tnx', $viewData);
                break;
            
            default:
                return view('super_admin/member_profile', $viewData);
                break;
        }


    }

    public function member_change_user_type($mid,$user_type)
    {
        $statusArray = ['m','a','sa'];

        if(!in_array($user_type, $statusArray)){
            $msg = 'iziToast.error({ message: "<b>Invalid user type selected.</b>", position: "topCenter", theme: "light", timeout:10000 })';
            session()->flash('message', $msg);
            return "Invalid user type selected.";
        }

        $get_member = DB::table('members')
                    ->where([
                            ['email', '!=', 'member@nbaenugu.org.ng'],
                            ['email', '!=', 'teraniumco@gmail.com'],
                            ['email', '!=', $this->user_email],
                            ['id','=', $mid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($get_member)) {
            return 'Invalid member';
        }

        DB::table('accounts')
            ->where('email', $get_member[0]->email)
            ->update(['role'=>$user_type, 'updated_at'=> date("Y-m-d H:i")]);

        $userAction = $this->full_name." changed member's user-type to [".$user_type."] [{$get_member[0]->first_name} {$get_member[0]->last_name} - ID:".$mid."]";
        $actionArray = [
            'action'=> $userAction,
            'type'=> 'Update UserType',
        ];
        $this->insertUserAction($actionArray);

        $msg = 'iziToast.success({ message: "<b>User type changed.</b>", position: "topCenter", theme: "light", timeout:10000 })';
        session()->flash('message', $msg);
        return 'success';
    }


    public function explore_firms(Request $request)
    {    
        if($request->search == null){

            $activeFirms = DB::table('firms')
                ->where('status', '=', '1')
                ->whereNull('deleted_at')
                ->count();

            $inactiveFirms = DB::table('firms')
                ->where('status', '=', '0')
                ->whereNull('deleted_at')
                ->count();

            $getFirms = DB::table('firms')
                ->whereNull('deleted_at')
                ->orderBy('name','ASC')
                ->paginate(25);
        }else{

            $activeFirms = DB::table('firms')
                ->where([
                    ['status', '=', '1'],
                ])
                ->where(function ($query) use($request){
                    $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('address', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->count();

            $inactiveFirms = DB::table('firms')
                ->where([
                    ['status', '=', '0'],
                ])
                ->where(function ($query) use($request){
                    $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('address', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->count();

            $getFirms = DB::table('firms')
                ->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('address', 'like', '%'.$request->search.'%')
                ->whereNull('deleted_at')
                ->orderBy('name','ASC')
                ->paginate(25);
        }
        

        $viewData = [
           'meta_title'=> 'Explore Firms | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'firms'=>$getFirms,
           'activeFirms'=>$activeFirms,
           'inactiveFirms'=>$inactiveFirms,
           'search'=> $request->search,
        ];

        return view('super_admin/explore_firms', $viewData);
    }

    public function explore_firms_enabled(Request $request)
    {     

        $activeFirms = DB::table('firms')
            ->where([
                ['status', '=', '1'],
            ])
            ->whereNull('deleted_at')
            ->count();

        $inactiveFirms = DB::table('firms')
            ->where([
                ['status', '=', '0'],
            ])
            ->whereNull('deleted_at')
            ->count();

        $getFirms = DB::table('firms')
            ->where([
                ['status', '=', '1'],
            ])
            ->whereNull('deleted_at')
            ->orderBy('name','ASC')
            ->paginate(25);

        $viewData = [
           'meta_title'=> 'Explore Firms | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'firms'=>$getFirms,
           'activeFirms'=>$activeFirms,
           'inactiveFirms'=>$inactiveFirms,
           'search'=> $request->search,
           'status'=> 'Enabled',
        ];

        return view('super_admin/explore_firms', $viewData);
    }

    public function explore_firms_disabled(Request $request)
    {     

        $activeFirms = DB::table('firms')
            ->where([
                ['status', '=', '1'],
            ])
            ->whereNull('deleted_at')
            ->count();

        $inactiveFirms = DB::table('firms')
            ->where([
                ['status', '=', '0'],
            ])
            ->whereNull('deleted_at')
            ->count();

        $getFirms = DB::table('firms')
            ->where([
                ['status', '=', '0'],
            ])
            ->whereNull('deleted_at')
            ->orderBy('name','ASC')
            ->paginate(25);

        $viewData = [
           'meta_title'=> 'Explore Firms | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'firms'=>$getFirms,
           'activeFirms'=>$activeFirms,
           'inactiveFirms'=>$inactiveFirms,
           'search'=> $request->search,
           'status'=> 'Disabled',
        ];

        return view('super_admin/explore_firms', $viewData);
    }

    public function status_firm($fid=null,$val=null)
    {
        $statusArray = ['0','1'];

        if(!in_array($val, $statusArray)){
            return;
        }

        $get_firm = DB::table('firms')
                    ->where([
                            ['id','=', $fid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($get_firm)) {
            return 'Invalid firm';
        }

        DB::table('firms')
            ->where('id', $fid)
            ->update(['status'=>$val, 'updated_at'=> date("Y-m-d H:i")]);

        if ($val == 1) {
            $status = 'Enabled';
        }else{
            $status = 'Disabled';
        }

        $userAction = $this->full_name." changed a firm's status to ".$status." [".$get_firm[0]->name." - ID:".$fid."]";
        $actionArray = [
            'action'=> $userAction,
            'type'=> 'Status Firm',
        ];
        $this->insertUserAction($actionArray);

        $msg = 'iziToast.success({ message: "<b>Status Changed.</b>", position: "topCenter", theme: "light", timeout:10000 })';
        session()->flash('message', $msg);
        return 'success';
    }

    public function get_firm_details($fid)
    {    
        
        $getFirm = DB::table('firms')
            ->where([
                ['id', '=', $fid],
            ])
            ->whereNull('deleted_at')
            ->get();

        if (!count($getFirm)) {
            return "No records found. Try again or select another firm.";
        }

        $dataHTML = "
            <div class='row'>
                <div class='col-12 mb-2'>
                    <div class='d-flex align-items-center'>
                        <i class='fa-duotone fa-passport'></i>
                        <div class='ms-2'>
                            <span>{$getFirm[0]->name} <br> ({$getFirm[0]->firm_type})</span>
                        </div>
                    </div>
                </div>

                <div class='col-12 mb-2'>
                    <div class='d-flex align-items-center'>
                        <i class='fa-duotone fa-location-dot'></i>
                        <div class='ms-2'>
                            <h5 class='mb-0'>
                                <a class='text-dark'>Address</a>
                            </h5> 
                            <span>{$getFirm[0]->address}</span>
                        </div>
                    </div>
                </div>

                <div class='col-12 mb-2'>
                    <div class='d-flex align-items-center'>
                        <i class='fa-duotone fa-address-book'></i>
                        <div class='ms-2'>
                            <h5 class='mb-0'>
                                <a class='text-dark'>Contact</a>
                            </h5> 
                            <span>{$getFirm[0]->phone} <br> {$getFirm[0]->email}</span>
                        </div>
                    </div>
                </div>

                <div class='col-12 mb-2'>
                    <div class='d-flex align-items-center'>
                        <i class='fa-duotone fa-chair-office'></i>
                        <div class='ms-2'>
                            <h5 class='mb-0'>
                                <a class='text-dark'>Principal Partner</a>
                            </h5> 
                            <span>{$getFirm[0]->principal_partner} • {$getFirm[0]->pp_year_of_call}</span>
                        </div>
                    </div>
                </div>

                <div class='col-12 mb-2'>
                    <div class='d-flex align-items-center'>
                        <i class='fa-duotone fa-chevron-right'></i>
                        <div class='ms-2'>
                            <h5 class='mb-0'>
                                <a class='text-dark'>Year of Roll Legal Practitioner</a>
                            </h5> 
                            <span>{$getFirm[0]->pp_year_of_roll_legal_practitioner}</span>
                        </div>
                    </div>
                </div>

                <div class='col-12 mb-2'>
                    <div class='d-flex align-items-center'>
                        <i class='fa-duotone fa-briefcase'></i>
                        <div class='ms-2'>
                            <h5 class='mb-0'>
                                <a class='text-dark'>Other Partners</a>
                            </h5> 
                            <span>{$getFirm[0]->other_principal_partner} • {$getFirm[0]->op_year_of_call}</span>
                        </div>
                    </div>
                </div>

                <div class='col-12 mb-2'>
                    <div class='d-flex align-items-center'>
                        <i class='fa-duotone fa-circle-star'></i>
                        <div class='ms-2'>
                            <h5 class='mb-0'>
                                <a class='text-dark'>Specializations</a>
                            </h5> 
                            ";
                            $specs = explode(';', $getFirm[0]->specialization);
                            
                            if (count($specs)) {
                                foreach ($specs as $value) {
                                    $dataHTML.="<span class='badge badge-dark-soft me-1'>{$value}</span>";
                                }
                            } else {
                                $dataHTML.="N/A";
                            }
                            "
                        </div>
                    </div>
                </div>

            </div>
        
        ";

        return $dataHTML;        

    }


    public function docs(Request $request)
    {      

        if($request->search == null){
            $getDocs = DB::table('documents')
                ->whereNull('deleted_at')
                ->orderBy('id','DESC')
                ->paginate(25);
        }else{
            $getDocs = DB::table('documents')
                ->where('name', 'like', '%'.$request->search.'%')
                ->whereNull('deleted_at')
                ->orderBy('id','DESC')
                ->paginate(25);
        }


        $viewData = [
           'meta_title'=> 'Access Documents | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'documents'=> $getDocs,
           'search'=> $request->search,
        ];

        return view('super_admin/docs', $viewData);
    }


    public function upload_docs(Request $request)
    {
        if($_POST){
            // return $_POST;

            if (!empty($_FILES)) {
                // return $_FILES;

                $file_formats = ['pdf','doc','docx','xls','xlsx','ppt','pptx'];
                $count = 0;

                for ($i=0; $i < count($_FILES['doc_file']['name']); $i++) { 
                    $ext = explode('.', $_FILES['doc_file']['name'][$i]);
                    $ext = array_pop($ext);
                    $fname = $this->sanitizeFileName($_FILES['doc_file']['name'][$i], false);
                    $size = $this->formatBytes($_FILES['doc_file']['size'][$i]);

                    if (in_array($ext, $file_formats)) {
                        $flink = hash('sha256', $_FILES['doc_file']['name'][$i]);
                        $flink = $flink.'.'.$ext;

                        //Save to local
                        $path = "public\doc_files\\";
                        $fupath = $request->file('doc_file')[$i]->storeAs($path, $flink);

                        $data['name'] = $fname;
                        $data['link'] = $flink;
                        $data['file_size'] = $size;
                        $data['file_ext'] = $ext;
                        $data['created_at'] = $this->data_date;
                       
                        // return $data;

                        DB::table('documents')->insertGetId($data); //store payment details
                    }
                    $count++;
                }

    
            }
           

            $msg = "iziToast.success({
                title: 'Documents uploaded!',
                message: '',
                position: 'topCenter',
                theme: 'light',
                timeout: 20000,
                });";
 
            session()->flash('message', $msg);

            return 'success';
        }

        return "Error occured. Try again";
        
    }

    public function download_docs($doc_id)
    {      
        // return "success";

        $getDocs = DB::table('documents')
            ->where('id', '=', $doc_id)
            ->whereNull('deleted_at')
            ->get();

        if (!count($getDocs)) {
            return "Error downloading file. Try again.";
        }

        $file= storage_path()."/app/public/doc_files/".$getDocs[0]->link;

        // return $file;
        // dd($file);

        switch ($getDocs[0]->file_ext) {
            case 'pdf':
                $headers = array(
                    'Content-Type: application/pdf',
                );
                break;
            case 'xls':
                $headers = array(
                    'Content-Type: application/vnd.ms-excel',
                    );
                break;
            case 'xlsx':
                $headers = array(
                    'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    );
                break;
            case 'doc':
                $headers = array(
                    'Content-Type: application/msword',
                    );
                break;
            case 'docx':
                $headers = array(
                    'Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    );
                break;
            case 'ppt':
                $headers = array(
                    'Content-Type: application/vnd.ms-powerpoint',
                    );
                break;
            case 'pptx':
                $headers = array(
                    'Content-Type: application/vnd.openxmlformats-officedocument.presentationml.presentation',
                    );
                break;

            default:
                break;
        }
        
        return response()->download($file, $getDocs[0]->name.'.'.$getDocs[0]->file_ext, $headers);


    }



    public function branch_meetings(Request $request)
    {   
        $month = ($request->month == null) ? date('Y-m') : $request->month ;

        if ($this->validateDate($month, 'Y-m')) {
            switch ($request->t) {
                case 'p':
                    # Prev Date
                    $month = date('Y-m', strtotime("-1 month", strtotime($month)));
                    break;

                case 'n':
                    # Next Date
                    $month = date('Y-m', strtotime("+1 month", strtotime($month)));
                    break;
                
                default:
                    # This month
                    $month = date('Y-m');
                    break;
            }
        }else{
            $month = date('Y-m');
        }

        // exclude August & December
        if (date('m') == '08' OR date('m') == '12') {
            $branchMeetingDate = "";
        }else{
            $branchMeetingDate = date('Y-m-d', strtotime('last fri of this month', strtotime($month)));
        }

        $allMeetingsThisMonth = DB::table('meetings')
                ->where([
                    ['meeting_start_date', 'like', '%'.$month.'%'],
                ])
                ->whereNull('deleted_at')
                ->get();

        $viewData = [
           'meta_title'=> 'Branch Meetings | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'branchMeetingDate'=> $branchMeetingDate,
           'allMeetingsThisMonth'=> $allMeetingsThisMonth,
           'month'=> $month,
        ];

        return view('super_admin/branch_meetings', $viewData);
    }

    public function add_branch_meetings(Request $request)
    {
        if($_POST){
            // return $_POST;

            $validationData['meeting_description'] = 'required';
            $validationData['meeting_start_date'] = 'required';
            $validationData['meeting_end_date'] = 'required';
            $validationData['meeting_location'] = 'required';

            if (empty($_POST['meeting_id'])) {
                $validationData['meeting_title'] = 'required|unique:meetings';

                $validator = Validator::make($request->all(), $validationData);

                if (!$validator->passes()) {
                    return response()->json(['error'=>$validator->errors()->all()]);
                }

                // Insert new record
                unset($_POST['meeting_id']);

                $data=[];
                foreach ($_POST as $key => $value) {
                    $data[$key] = $value;
                }

                $data['created_at'] = date("Y-m-d H:i");

                // return $data;
                DB::table('meetings')->insertGetId($data);
            } else {
                $validationData['meeting_title'] = 'required';

                $validator = Validator::make($request->all(), $validationData);

                if (!$validator->passes()) {
                    return response()->json(['error'=>$validator->errors()->all()]);
                }

                // Update record
                $data=[];
                foreach ($_POST as $key => $value) {
                    $data[$key] = $value;
                }

                $data['updated_at'] = date("Y-m-d H:i");

                unset($data['meeting_id']);

                // return $data;
                DB::table('meetings')->where('id', $_POST['meeting_id'])->update($data);
            }

            $msg = "iziToast.success({ title: 'Meeting saved', position: 'topCenter', theme: 'light', timeout: 20000, });";
            session()->flash('message', $msg);

            return 'success';
        }

        return "Error occured. Try again";
        
    }

    public function delete_branch_meetings($mid=null)
    {
        $getMeeting = DB::table('meetings')
                    ->where([
                            ['id','=', $mid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($getMeeting)) {
            return 'Invalid meeting.';
        }

        DB::table('meetings')
            ->where('id', $mid)
            ->update(['deleted_at'=> $this->data_date]);

        $userAction = $this->full_name." deleted a meeting [".$getMeeting[0]->meeting_title." - ID:".$mid."]";
        $actionArray = [
            'action'=> $userAction,
            'type'=> 'Delete Meeting',
        ];
        $this->insertUserAction($actionArray);

        // $msg = 'iziToast.success({ message: "<b>Meeting deleted!</b>", position: "topCenter", theme: "light", timeout:10000 })';
        // session()->flash('message', $msg);
        return 'success';
    }


    public function elections(Request $request)
    {     
        if($request->search == null){

            $activeElections = DB::table('elections')
                ->where([
                    ['status', '=', '1'],
                ])
                ->whereNull('deleted_at')
                ->count();

            $inactiveElections = DB::table('elections')
                ->where([
                    ['status', '=', '0'],
                ])
                ->whereNull('deleted_at')
                ->count();

            $getElections = DB::table('elections')
                ->where([
                    // ['', '=', ''],
                ])
                ->whereNull('deleted_at')
                ->orderBy('start_date_time','ASC')
                ->paginate(25);
        }else{

            $activeElections = DB::table('elections')
                ->where([
                    ['status', '=', '1'],
                ])
                ->where(function ($query) use($request){
                    $query->where('name', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->count();

            $inactiveElections = DB::table('elections')
                ->where([
                    ['status', '=', '0'],
                ])
                ->where(function ($query) use($request){
                    $query->where('name', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->count();

            $getElections = DB::table('elections')
                ->where([
                    // ['', '=', ''],
                ])
                ->where(function ($query) use($request){
                    $query->where('name', 'like', '%'.$request->search.'%');
                })
                ->whereNull('deleted_at')
                ->orderBy('start_date_time','ASC')
                ->paginate(25);
        }
        

        $viewData = [
           'meta_title'=> 'Branch Elections | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'elections'=>$getElections,
           'activeElections'=>$activeElections,
           'inactiveElections'=>$inactiveElections,
           'search'=> $request->search,
        ];

        return view('super_admin/branch_elections', $viewData);
    }

    public function add_election(Request $request)
    {
        if($_POST){
            // return $_POST;

            $validationData['title'] = 'required';
            $validationData['start_date_time'] = 'required';
            $validationData['end_date_time'] = 'required';

            $validator = Validator::make($request->all(), $validationData);

            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            // Insert new record
            $data=[];
            foreach ($_POST as $key => $value) {
                $data[$key] = $value;
            }

            $data['created_at'] = date("Y-m-d H:i");

            // return $data;
            DB::table('elections')->insertGetId($data);
       

            $msg = "iziToast.success({ title: 'New election created', position: 'topCenter', theme: 'light', timeout: 20000, });";
            session()->flash('message', $msg);

            return 'success';
        }

        return "Error occured. Try again";
        
    }


    public function status_election($eid=null,$val=null)
    {
        $statusArray = ['0','1'];

        if(!in_array($val, $statusArray)){
            return;
        }

        $get_election = DB::table('elections')
                    ->where([
                            ['id','=', $eid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($get_election)) {
            return 'Invalid election';
        }

        DB::table('elections')
            ->where('id', $eid)
            ->update(['status'=>$val, 'updated_at'=> date("Y-m-d H:i")]);

        if ($val == 1) {
            $status = 'Enabled';
        }else{
            $status = 'Disabled';
        }

        $userAction = $get_election[0]->title." changed an election's status to ".$status." [{$get_election[0]->title} - ID:".$eid."]";
        $actionArray = [
            'action'=> $userAction,
            'type'=> 'Status Election',
        ];
        $this->insertUserAction($actionArray);

        $msg = 'iziToast.success({ message: "<b>Status Changed.</b>", position: "topCenter", theme: "light", timeout:10000 })';
        session()->flash('message', $msg);
        return 'success';
    }


    public function election_candidates($eid)
    {     

        $get_election = DB::table('elections')
                    ->where([
                            ['id','=', $eid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();
            
        if (!count($get_election)) {
            return redirect(url()->previous());
        }


        $getData = DB::table('election_candidates')
            ->join('members','election_candidates.member_id','members.id')
            ->where([
                ['election_candidates.election_id', '=', $eid],
            ])
            ->whereNull('election_candidates.deleted_at')
            ->orderBy('members.last_name','ASC')
            ->select('election_candidates.*','members.first_name','members.last_name','members.image','members.year_of_call')
            ->get(); 


        $dataArray = [
            'Chairman'=> [],
            'Vice Chairman'=> [],
            'Secretary'=> [],
            'Assistant Secretary'=> [],
            'Treasurer'=> [],
            'Financial Secretary'=> [],
            'Social Secretary'=> [],
            'Publicity Secretary'=> [],
            'Welfare Secretary'=> [],
            'Provost'=> [],
        ];
        foreach ($getData as $value) {
            $dataArray[$value->office][] = $value;
        }

        // dd($dataArray);

        $viewData = [
           'meta_title'=> "#{$eid} Election Candidates | NBA Enugu Member Portal",
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'candidates'=>$dataArray,
           'eid'=>$eid,
           'election_title'=>$get_election[0]->title,
        ];

        return view('super_admin/election_candidates', $viewData);
    }

    public function election_candidates_demo($eid)
    {     

        $token = hash('sha256', $this->user_email.$this->user_id);

        $checkElection = DB::table('election_votes')
                    ->where([
                            ['id','=', $eid],
                            ['voting_hash','=', $token],
                        ])
                    ->whereNull('deleted_at')
                    ->get();
            
            if (count($checkElection)) {
                
                $viewData = [
                    'meta_title'=> 'Elections Candidates | NBA Enugu Member Portal',
                   'meta_desc'=> '...',
                   'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
                ];
        
                return view('super_admin/election_candidates_demo_voted', $viewData);
            }
        

        $viewData = [
            'meta_title'=> 'Elections Candidates | NBA Enugu Member Portal',
           'meta_desc'=> '...',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
        ];

        return view('super_admin/election_candidates_demo', $viewData);
    }


    public function process_voting(Request $request)
    {
        if($_POST){
            // return $_POST;

            if (count($_POST) <=1) {
                return "Please ensure to vote for an office.";
            }

            $token = hash('sha256', $this->user_email.$this->user_id);

            $checkElection = DB::table('election_votes')
                    ->where([
                            ['id','=', $_POST['eid']],
                            ['voting_hash','=', $token],
                        ])
                    ->whereNull('deleted_at')
                    ->get();
            
            if (count($checkElection)) {
                return "You have already voted.";
            }

            // Insert new record
            $data=[];
            foreach ($_POST as $key => $value) {
                unset($data['eid']);
                $data['candidate_scn'] = $value;
                // $data['office'] = $key;
                $data['voting_hash'] =$token;
                $data['created_at'] = date("Y-m-d H:i");

                // return $data;
                DB::table('election_votes')->insertGetId($data);
            }
       
            $msg = "iziToast.success({ title: 'Great Job! You have voted successfully.', position: 'topCenter', theme: 'light', timeout: 20000, });";
            session()->flash('message', $msg);

            return 'success';
        }

        return "Error occured. Try again";
        
    }





}
