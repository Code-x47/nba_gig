<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Validator;
use DateTime;
use View;
use stdClass;

class AuthController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

     public function __construct() {

        $this->middleware(function ($request, $next) {
        // Get the full current URL safely
        $currentUrl = $request->fullUrl();

        // Use referer if available, otherwise current URL
        $back_url = $request->headers->get('referer', $currentUrl);

        // Store link in session
        session(['back_url' => $back_url]);

        return $next($request);
        });

        //ALTERNATIVELLY AND SIMPLER
        //  $this->middleware(function ($request, $next) {
        //    // Get the previous URL safely (Laravel handles everything)
        //    $back_url = url()->previous();

        //   // Store it in session to redirect later
        //   session(['back_url' => $back_url]);

        //   return $next($request);
        //   });


        if (env('APP_ENV') === 'local') {
        $this->fsURL = url('storage') . '/';
        } else {
        $this->fsURL = env('AWS_BUCKET_LINK');
        }

        View::share('fsURL', $this->fsURL);
    }



        /**
     * Show the application Login.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
     
    }


      public function test()
        {
        

              $passwordFromDb = DB::table('accounts')
        ->where('email', 'tester@gmail.com')
        ->value('password');

    dd($passwordFromDb, Hash::check('password', $passwordFromDb));
          
            // $passwordFromDb = DB::table('accounts')->where('email', 'tester@gmail.com')->value('password');

            // dd($passwordFromDb, Hash::check('thepasswordyoutyped', $passwordFromDb));

            //  DB::table('accounts')->insert([
            // 'email' => "tester@gmail.com",
            // 'password' => Hash::make("password"),
            // 'full_name' => "Tester",
            // 'role' => "m",
            // 'status' => 1,
            // 'verified' => 1
            // ]);


        //     DB::table('members')->insert([
        //     'sc_number' => "000001",
        //     'first_name' => "Tester",
            
        //     'last_name' => "Tru_Tester",
        //     'phone' => "08153777234",
        //     'gender' => "Male",
        //     'firm_id' => "Other",
        //     'other_firm' => "Teranium co.",
        //     'year_of_call' => 2019,
        //     'residential_address' => "11A Colliery Avenue, G.R.A, Enugu",
        //     'email' => "tester@gmail.com",
        //     ]);



         }

    public function login()
    {
        if (Auth::check()) {
            $url = url(strtolower(session()->get("role")).'/dashboard');
            header("Location: ".$url); 
            return redirect($url);
        }

      
        $viewData = [
           'meta_title'=> 'Login | NBA Enugu Member Portal',
           'meta_desc'=> 'All-in-one platform for quick and easy member registration & verification. Securely pay dues/levies in short time. Access past reports and member-only documents and many more.',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
        ];

        return view('login', $viewData);
    }

    public function login_process(Request $request)
    {
        // return $_POST;
        $email = $request->email;
        $password = $request->password;
        $remember_me = false;
        if ($request->remember_me != null) {
            $remember_me = true;
        }
        
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);

        if (!$validator->passes()) {
            return response()->json(['error'=>$validator->errors()->all()]);
        }

        $getAccount = DB::table('accounts')
                    ->where('email', $email)
                    ->whereNull('deleted_at')
                    ->get();
                   
        if (count($getAccount)) {

            if ($getAccount[0]->verified != 1) {
                $url = url('auth/email-reverify?email='.$email);
                return response()->json([
                    'status'=> "You may not log in for now. <a style='text-decoration: underline !important;' href='{$url}' target='_blank' rel='noopener noreferrer'>Please verify your email.</a> If you have done so, please, contact support engineers.",
                ]);
            }

            $getMember = DB::table('members')
                        ->where('email', $email)
                        ->whereNull('deleted_at')
                        ->get();

            if (count($getMember)) {
                $userImage = ($getMember[0]->image == null) ? url('assets/images/user-male-circle.png') : url('storage/accounts_img/'.$getMember[0]->image);
                $year_of_call = $getMember[0]->year_of_call;
            }else{
                $userImage = url('assets/images/user-male-circle.png');
                $year_of_call = 2024;
            }

            switch ($getAccount[0]->role) {
                case 'm':
                    $userData = [
                        'user_id' => $getAccount[0]->id, 
                        'email' => $getAccount[0]->email, 
                        'full_name' => $getAccount[0]->full_name,
                        'role' => $getAccount[0]->role,
                        'year_of_call' => $year_of_call,
                        'member_status' => $getMember[0]->status,
                        'user_image' => $userImage,
                    ];
                    break;

                case 'a':
                    $userData = [
                        'user_id' => $getAccount[0]->id, 
                        'email' => $getAccount[0]->email, 
                        'full_name' => $getAccount[0]->full_name,
                        'role' => $getAccount[0]->role,
                        'member_status' => $getMember[0]->status,
                        'user_image' => $userImage,
                        'year_of_call' => $year_of_call,
                    ];
                    break;

                case 'sa':
                    $userData = [
                        'user_id' => $getAccount[0]->id, 
                        'email' => $getAccount[0]->email,
                        'full_name' => $getAccount[0]->full_name,
                        'role' => $getAccount[0]->role,
                        'member_status' => (isset($getMember[0]->status)) ? $getMember[0]->status : '1' ,
                        'user_image' => $userImage,
                        'year_of_call' => $year_of_call,
                    ];
                    break;

                default:
                    return response()->json([
                                    'status'=> "Invalid User.",
                                ]);
                    break;
            }

        
            if (Auth::attempt(['email' => $email, 'password' => $password], $remember_me)) {
                // Authentication passed...
                session($userData); //  set Session data

                $updateUserData = [
                    'logged_in' => 1,
                    'last_logged_in' => date('Y-m-d H:i'),
                ];
                DB::table('accounts')->where('id', $getAccount[0]->id)->update($updateUserData);
                $url = match ($getAccount[0]->role) {
                'm'  => url('m/dashboard'),
                'a'  => url('a/dashboard'),
                'sa' => url('sa/dashboard'),
                default => url('/'),
                };

                return redirect($url);
                // return response()->json([
                //     'status'=> "success",
                //     'role'=> $getAccount[0]->role,
                // ]);
                
            }else{

               return response()->json([
                        'status'=> "Authentication failed. Check login details.",
                    ]);
            }
            
        }else{
            return response()->json([
                'status'=> "Invalid credentials.",
            ]);
        }
        
    }

    public function logout()
    {
        Auth::logout();        
        $user_id = session()->get('user_id');
         $updateUserData = [
                'logged_in' => 0,
            ];
        DB::table('accounts')->where('id', $user_id)->update($updateUserData);
        session()->flush();
        return redirect('auth/login');
    }


    public function signup(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();        
            $user_id = session()->get('user_id');
            $updateUserData = [
                    'logged_in' => 0,
                ];
            DB::table('accounts')->where('id', $user_id)->update($updateUserData);
            $userData = ['user_id','uid','email','full_name','role'];
            session()->forget($userData);
            // session()->flush();
        }

        $get_firms = DB::table('firms')
                    ->where([
                            ['status','=', '1'],
                        ])
                    ->whereNull('deleted_at')
                    ->orderBy('name','ASC')
                    ->get();

      
        $viewData = [
           'meta_title'=> 'Create User Account | NBA Enugu Member Portal',
           'meta_desc'=> 'All-in-one platform for quick and easy member registration & verification. Securely pay dues/levies in short time. Access past reports and member-only documents and many more.',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'type'=> $request->type,
           'firms'=> $get_firms,
        ];

        return view('signup', $viewData);
    }


    public function signup_process(Request $request)
    {
        if($_POST){
            $first_name = $request->first_name;
            $last_name = $request->last_name;
            $phone = $request->phone;
            $full_phone = $request->full_phone;
            $gender = $request->gender;
            
            $sc_number = $request->sc_number;
            $university_attended = $request->university_attended;
            $year_of_graduation = $request->year_of_graduation;
            $year_of_call = $request->year_of_call;
            $firm = $request->firm;
            $other_firm = $request->other_firm;
            $is_san = $request->is_san;

            $email = $request->email;
            $password = $request->password;

            $validationData['first_name'] = 'required';
            $validationData['last_name'] = 'required';
            $validationData['phone'] = 'required';
            $validationData['full_phone'] = 'required';
            $validationData['gender'] = 'required';
            $validationData['sc_number'] = 'required|unique:members';
            $validationData['university_attended'] = 'required';
            $validationData['year_of_graduation'] = 'required';
            $validationData['year_of_call'] = 'required';
            $validationData['email'] = 'required|unique:accounts';
            $validationData['password'] = 'required|confirmed|min:6';
            // $validationData['terms_and_condition'] = 'accepted';

            if ($firm == 'Other') {
                $validationData['other_firm'] = 'required';
            }else{
                $validationData['firm'] = 'required';
            }

            $validator = Validator::make($request->all(), $validationData);

            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            if(preg_match('/[\s\+]/', $phone))
            {
                return "Phone number MUST be numeric. No other character should be included.";
            }

            unset($_POST['terms_and_condition']);
            unset($_POST['password_confirmation']);

            $data=[];
            foreach ($_POST as $key => $value) {
                if ($key == 'firm') {
                    $data['firm_id'] = $value;
                    continue;
                } elseif ($key == 'phone') {
                    $data[$key] = $_POST['full_phone'];
                    continue;
                }else {
                    $data[$key] = $value;
                }
            }

            unset($data['full_phone']);
            unset($data['password']);

            // return $data;
            DB::table('members')->insertGetId($data);

            $verify_token = $this->generateString(100);

            $data2 =[
                'email'=> $email,
                'full_name'=> "$first_name $last_name",
                'password'=> password_hash($password, PASSWORD_DEFAULT),
                'role'=> 'm',
                'verify_token'=> $verify_token,
                'created_at'=> date("Y-m-d H:i")
            ];

            // return;

            $email_data = [
                'confirmation_code' => $verify_token, 
                'email' => $email, 
                'name' => "$first_name $last_name", 
            ];

            // return $email_data;

            $uid = DB::table('accounts')->insertGetId($data2);

            $sessionData = ['uid' => $uid, 'email' => $email];
            session($sessionData); //  store Session data
            // return session()->get('uid');

            $this->user_welcome_mail($email_data);

            return 'success';
        }

        return "Error occured. Try again";
        
    }

    public function signup_success(Request $request)
    {
        $uid = session()->get('uid');
        $email = session()->get('email');

        if (!$request->session()->has('uid') OR !$request->session()->has('email')) {
            $msg = "showMsgNote('error', 'Oops! Invalid route. It seems you want to signup. Do it here or go login.')";
            session()->flash('message', $msg);

            return redirect('signup');
        }

        // session()->flush();
      
        $viewData = [
           'meta_title'=> 'Signup is successful | NBA Enugu Member Portal',
           'meta_desc'=> 'All-in-one platform for quick and easy member registration & verification. Securely pay dues/levies in short time. Access past reports and member-only documents and many more.',
           'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
           'email'=> $email,
        ];

        return view('signup_success', $viewData);
    }

    public function email_reverify(Request $request)
    {
        // dd($request->email);

        $get_user = DB::table('members')
                    ->where([
                        ['email','=',$request->email],
                    ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($get_user)) {
            $msg = "iziToast.error({ title: 'Invalid user.', position: 'topCenter', theme: 'light', timeout: 20000, });";
            session()->flash('message', $msg);

            return redirect('auth/login');
        }
        $verify_token = $this->generateString(100);

        $data =[
            'verified' => 0,
            'verify_token'=> $verify_token,
            'updated_at'=> date("Y-m-d H:i")
        ];

        // dd($data);

        DB::table('accounts')->where('email', $request->email)->update($data);

        $email_data = [
            'confirmation_code' => $verify_token, 
            'email' => $request->email, 
            'name' => "{$get_user[0]->first_name} {$get_user[0]->last_name}", 
        ];

        // return $email_data;
        $this->email_reverify_mail($email_data);

        $viewData = [
            'meta_title'=> 'Email Re-verification | NBA Enugu Member Portal',
            'meta_desc'=> 'All-in-one platform for quick and easy member registration & verification. Securely pay dues/levies in short time. Access past reports and member-only documents and many more.',
            'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
            'email'=> $request->email,
         ];
 
        return view('email_reverify', $viewData);
        
    }


    public function email_verify(Request $request) 
    {
        if ($request->email == null AND $request->cc == null) {
            return 'Invalid action.';
        }

        // dd($request->email);

        $get_user = DB::table('accounts')
                    ->where([
                        // ['status','=','0'],
                        ['verified','=','0'],
                        ['email','=',$request->email],
                        ['verify_token','=',$request->cc]
                    ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($get_user)) {
            $msg = "iziToast.success({ title: 'Invalid action or Email verified. Try to login. If persist, contact us.', position: 'topCenter', theme: 'light', timeout: 20000, });";
            session()->flash('message', $msg);

            return redirect('auth/login');
        }

        $data =[
            // 'status' => 1,
            'verified' => 1,
            'verify_token' => NULL,
            'updated_at'=> date("Y-m-d H:i")
        ];

        DB::table('accounts')->where('email', $request->email)->update($data);

        $msg = "iziToast.success({ title: 'Email verified. You can now login.', position: 'topCenter', theme: 'light', timeout: 20000, });";
        session()->flash('message', $msg);

        return redirect('auth/login');

    }


    public function forgot_password(Request $request)
    {
        if (Auth::check() AND session()->get('user_id') != null) {
            $url = url(strtolower(session()->get("role")).'/dashboard');
            return redirect($url);
        }
        
        $viewData = [
            'meta_title'=> 'Forgot Password? | NBA Enugu Member Portal',
            'meta_desc'=> 'All-in-one platform for quick and easy member registration & verification. Securely pay dues/levies in short time. Access past reports and member-only documents and many more.',
            'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
        ];

        return view('forgot_password', $viewData);
    }


    public function forgot_password_process(Request $request)
    {
        if ($_POST) {
            $email = $request->email;
            
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
            ]);
    
            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            $getUser = DB::table('accounts')
                    ->where([
                        ['accounts.email','=', $email],
                    ])
                    ->whereNull('accounts.deleted_at')
                    ->get();

            if (!count($getUser)) {
                return 'This email is not registered or active.';
            }

            $token = hash('sha256', $email.'_'.date('Y-m-d h:i'));
            $name = $getUser[0]->full_name;

            $userData = [
                'forgot_password_token' => $token, 
                'forgot_password_date' => date('Y-m-d H:i'), 
                'updated_at' => date('Y-m-d H:i'), 
            ];

            DB::table('accounts')->where('email',$email)->update($userData);

            $mailData = [
                'name' => $name, 
                'token' => $token, 
                'email' => $email, 
            ];
            $this->forgot_password_mail($mailData);

            return 'success';
        }        
        return 'Error occured. Try again';
    }


    public function reset_password(Request $request)
    {
        if (Auth::check() AND session()->get('user_id') != null) {
            $url = url(strtolower(session()->get("role")).'/dashboard');
            return redirect($url);
        }

        if ($request->resetToken == null OR $request->email == null) {
            return redirect('auth/login');
        }

        $getUser = DB::table('accounts')
                ->where('email', $request->email)
                ->whereNull('deleted_at')
                ->get();

        if (!count($getUser)) {
            die('User is not valid!');
        }

        if ($getUser[0]->forgot_password_token == null) {
            die('Invalid password reset or password has been reset.');
        }

        if ($getUser[0]->forgot_password_token != $request->resetToken OR $request->email != $getUser[0]->email) {
            die('Invalid password reset');
        }

        $d1 = date_create(date('Y-m-d H:i'));
        $d2 = date_create(date('Y-m-d H:i', strtotime($getUser[0]->forgot_password_date)));
        $diff = date_diff($d2,$d1); 

        // dd($diff);

        if ($diff->format('%d') >= 1 OR $diff->format('%m') != 0 OR $diff->format('%y') != 0){
            die('Reset Action has expired!');
        }

        $viewData = [
            'meta_title'=> 'Reset your password | NBA Enugu Member Portal',
            'meta_desc'=> 'All-in-one platform for quick and easy member registration & verification. Securely pay dues/levies in short time. Access past reports and member-only documents and many more.',
            'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
            "email"=> $request->email,
            "resetToken"=> $request->resetToken,
        ];

        return view('reset_password', $viewData);
    }


    public function reset_password_process(Request $request)
    {
        if ($_POST) {
            $validator = Validator::make($request->all(), [
                'password' => 'required|min:6|confirmed',
            ]);
    
            if (!$validator->passes()) {
                return response()->json(['error'=>$validator->errors()->all()]);
            }

            if ($request->resetToken == null OR $request->email == null) {
                return 'Error occured. Try again.';
            }
    
            $getUser = DB::table('accounts')
                    ->where([
                        ['email','=', $request->email],
                    ])
                    ->whereNull('deleted_at')
                    ->get();
    
            if (!count($getUser)) {
                return 'User is not valid!';
            }
    
            if ($getUser[0]->forgot_password_token == null) {
                return 'Invalid password reset or password has been reset.';
            }
    
            $d1 = date_create(date('Y-m-d H:i'));
            $d2 = date_create(date('Y-m-d H:i', strtotime($getUser[0]->forgot_password_date)));
            $diff = date_diff($d2,$d1); 
    
            if ($diff->format('%d') >= 1 OR $diff->format('%m') != 0 OR $diff->format('%y') != 0){
                return 'Reset Action has expired!';
            }
            
            $userData = [
                'password' => password_hash($request->password, PASSWORD_DEFAULT), 
                'forgot_password_token' => null, 
                'forgot_password_date' => null, 
                'updated_at' => date('Y-m-d H:i'), 
            ];
    
            $name = $getUser[0]->full_name;

            DB::table('accounts')->where('email',$request->email)->update($userData);
            $this->password_recovery_success_mail($request->email,$name);

            $msg = 'showMsgNote("success", "Great! You have reset password. Now, you can login with your new password.")';
            session()->flash('message', $msg);

            return 'success';
            

        }
    }


    public function forgot_password_mail(Array $mailData)
    {
        if (!count($mailData)) {
            return 'failed';
        }

        $name = 'Portal - NBA Enugu';
        $email = 'portal@nbaenugu.org.ng';

        $data2 = array('data' => $mailData);

        Mail::send('email.password_recovery_mail', $data2, function($message) use ($mailData, $email, $name) {
            $message->to($mailData['email'], $mailData['name'])->subject('Request for password reset');
            $message->from($email, $name);
        });

        return 'success';

    }


    public function password_recovery_success_mail($email,$name)
    {
        $from_name = 'Portal - NBA Enugu';
        $from_email = 'portal@nbaenugu.org.ng';

        $data2 = array('email' => $email, 'name' => $name,);

        Mail::send('email.password_recovery_success_mail', $data2, function($message) use ($email, $name, $from_email, $from_name) {
            $message->to($email, $name)->subject('Your Account Password Changed!');
            $message->from($from_email, $from_name);
        });

        return 'success';
    }   


}
