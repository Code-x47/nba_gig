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

class MemberController extends Controller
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
        parent::__construct('m');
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

        // dd($year);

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
           'meta_title'=> 'Member Dashboard | NBA Enugu Member Portal',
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

        return view('member/dashboard', $viewData);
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
                return view('member/my_profile_tnx', $viewData);
                break;
            
            default:
                return view('member/my_profile', $viewData);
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

         return view('member/edit_my_profile', $viewData);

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

            $getMember = DB::table('members')
                ->where([
                        ['email','=', session()->get("email")],
                    ])
                ->whereNull('deleted_at')
                ->first();

        // if ($getMember) {
        //     $year_of_call = date('Y');
        // }else{
        //     $year_of_call = $getMember[0]->year_of_call;
        // }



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
                        $query->where('category', 'like', '%abd%')
                            ->where('name', 'like', '%Annual%')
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
           'category' => $category
        ];

        return view('member/make_a_payment', $viewData);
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
                ['type', '=', 'DD'],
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
      return view("member.dinner_dues", $viewData);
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
                ['type', '=', 'LWD'],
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
                            ->where('name', 'like', '%Law%')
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
           "category" => $category
        ];

      

    

        return view("member.law_week_due", $viewData);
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
                ['type', '=', 'BL'],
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

        return view("member.building_levy", $viewData);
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
            
            if($statusInitTnx['status'] == true){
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
                        $this->insertUserAction($actionArray);

                        $msg = "iziToast.success({
                            title: 'Great! Your payment has been verified.',
                            message: '',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("m/payments/manage-transactions/ABD");
                        
                    }else{
                        $msg = "iziToast.error({
                            title: 'Oops! Payment was not successful. Please try again',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("m/payments/make-a-payment");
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
                    return redirect("m/payments/make-a-payment");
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
                        return redirect("m/payments/manage-transactions/ABD");
                        
                    }else{
                        $msg = "iziToast.error({
                            title: 'Oops! Payment was not successful. Please try again',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("m/payments/make-a-payment");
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
                    return redirect("m/payments/make-a-payment");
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
                        return redirect("m/payments/manage-transactions/ABD");
                        
                    }else{
                        $msg = "iziToast.error({
                            title: 'Oops! Payment was not successful. Please try again',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("m/payments/make-a-payment");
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
                    return redirect("m/payments/make-a-payment");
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
                        return redirect("m/payments/manage-transactions/ABD");
                        
                    }else{
                        $msg = "iziToast.error({
                            title: 'Oops! Payment was not successful. Please try again',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("m/payments/make-a-payment");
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
                    return redirect("m/payments/make-a-payment");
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
                            'created_at'=> date('Y-m-d H:i'),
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
                        return redirect("m/payments/manage-transactions/OP");
                        
                    }else{
                        $msg = "iziToast.error({
                            title: 'Oops! Payment was not successful. Please try again',
                            position: 'topCenter',
                            theme: 'light',
                            timeout: 20000,
                        });";
                        session()->flash('message', $msg);
                        return redirect("m/payments/make-a-payment");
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
                    return redirect("m/payments/make-a-payment");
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


    public function manage_transactions(Request $request,$payment_type=null)
    {     
        # Get ALl Transactions
        $whereData = [
            // ['status','=', '1'],
            ['transactions.email','=', $this->user_email],
        ];

        if($request->search == null){

            switch ($payment_type) {
                case 'ABD':
                    # Get Annual Branch Dues
                    $whereData[] = ['transactions.type','=', 'ABD'];
                    $whereData[] = ['transactions.email','=', $this->user_email];
                    break;

                case 'LWD':
                    # Get Annual Branch Dues
                    $whereData[] = ['transactions.type','=', 'LWD'];
                    $whereData[] = ['transactions.email','=', $this->user_email];
                    break;

                     case 'DD':
                    # Get Annual Branch Dues
                    $whereData[] = ['transactions.type','=', 'DD'];
                    $whereData[] = ['transactions.email','=', $this->user_email];
                    break;

                     case 'BL':
                    # Get Annual Branch Dues
                    $whereData[] = ['transactions.type','=', 'BL'];
                    $whereData[] = ['transactions.email','=', $this->user_email];
                    break;



                case 'OP':
                    # Get Other Payments
                    $whereData[] = ['transactions.type','=', 'OP'];
                    $whereData[] = ['transactions.email','=', $this->user_email];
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
            $whereData[] = ['transactions.transaction_id','like', '%'.$request->search.'%'];

            $sumTxn = DB::table('transactions')
                ->where($whereData)
                ->whereNull('deleted_at')
                ->sum('amount');

            $getTransactions = DB::table('transactions')
                ->join('members','transactions.email','members.email')
                ->where($whereData)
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
           'payment_type'=>$payment_type,
           'sumTxn'=>$sumTxn,
           'search'=> $request->search,
        ];

        return view('member/manage_transactions', $viewData);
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
        
                return view('member/receipt_abd', $viewData);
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
        
                return view('member/receipt_op', $viewData);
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

        return view('member/explore_members', $viewData);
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

        return view('member/explore_members', $viewData);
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

        return view('member/explore_members', $viewData);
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

        
         return view('member/member_profile', $viewData);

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

        return view('member/explore_firms', $viewData);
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

        return view('member/explore_firms', $viewData);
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

        return view('member/explore_firms', $viewData);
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

        return view('member/docs', $viewData);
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

        return view('member/branch_meetings', $viewData);
    }


}
