<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use View;
use DateTime;

abstract class Controller extends BaseController
{

     use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function __construct($role)
    {
        if (env('APP_ENV') == 'local') {
            $this->fsURL = url('storage/').'/';
        } else {
            $this->fsURL = env('AWS_BUCKET_LINK');
        }


        View::share ('fsURL', $this->fsURL);

        $this->middleware(function ($request, $next) use ($role) {
            switch (session()->get('role')) {
                case 'm':
                    $this->check_member($role);
                    break;
                case 'a':
                    $this->check_admin($role);
                    break;
                case 'sa':
                    $this->check_super_admin($role);
                    break;
                default:
                    session(['back_url'=> $_SERVER['REQUEST_SCHEME'].'://'.$_SERVER['HTTP_HOST'].''.$_SERVER['REQUEST_URI']]); //  store link to redirect to after login.
                    return redirect('auth/login');
                    break;
            }

            View::share ('urlHead', url(strtolower(session()->get('role'))));

            $this->urlHead = url(strtolower(session()->get('role')));

            $this->data_date = date("Y-m-d H:i");

            return $next($request);
        });
       
    }

    public function check_member($role)
    {
        if(session()->get("member_status") != 1){
            $url = url('auth/user-banned');
            header("Location: ".$url); 
            die();
        }

        if ($role != 'm') {
            $url = url(strtolower(session()->get("role")).'/dashboard');
            header("Location: ".$url); 
            die();
        }
    }

    public function check_admin($role)
    {
        if(session()->get("member_status") != 1){
            $url = url('auth/user-banned');
            header("Location: ".$url); 
            die();
        }

        if ($role != 'a') {
            $url = url(strtolower(session()->get("role")).'/dashboard');
            header("Location: ".$url); 
            die();
        }
    }

    public function check_super_admin($role)
    {
        if(session()->get("member_status") != 1){
            $url = url('auth/user-banned');
            header("Location: ".$url); 
            die();
        }

        if ($role != 'sa') {
            $url = url(strtolower(session()->get("role")).'/dashboard');
            header("Location: ".$url); 
            die();
        }
    }
    
    public function randString($length = 6)
    {
        $str = "";
        // $char = range('0','9');
        $char = array_merge(range('A','Z'),range('0','9'));
        $max = count($char)-1;

        for ($i=0; $i < $length ; $i++) { 
            
            $rand = mt_rand(0,$max);
            $str.= $char[$rand];
        }
        
        return $str;
    }

    public function randNumber($length = 8)
    {
        $str = "";
        $char = range('0','9');
        // $char = array_merge(range('A','Z'),range('0','9'));
        $max = count($char)-1;

        for ($i=0; $i < $length ; $i++) { 
            
            $rand = mt_rand(0,$max);
            $str.= $char[$rand];
        }
        
        return $str;
    }

    public function generateString($length = 12, $extra = false)
    {
        $str = "";
        $char = array_merge(range('a','z'),range('A','Z'),range('0','9'));
        $max = count($char)-1;

        for ($i=0; $i < $length ; $i++) { 
            $rand = mt_rand(0,$max);
            $str.= $char[$rand];
        }

        if ($extra == true) {
            // return date('Y').$str.date('md');
            return $str.date('Ymd');
        }
        
        return $str;
    }


    public function genOnlinePassword($length = 12)
    {
        $str = "";
        $char = array_merge(range('a','z'),range('A','Z'),range('0','9'));
        $max = count($char)-1;

        for ($i=0; $i < $length ; $i++) { 
            $rand = mt_rand(0,$max);
            $str.= $char[$rand];
        }
        
        return $str;
    }

    static function thousandsCurrencyFormat($num) {
        if($num>1000) {
            $x = round($num);
            $x_number_format = number_format($x);
            $x_array = explode(',', $x_number_format);
            $x_parts = array('K', 'M', 'B', 'T');
            $x_count_parts = count($x_array) - 1;
            $x_display = $x;
            $x_display = $x_array[0] . ((int) $x_array[1][0] !== 0 ? '.' . $x_array[1][0] : '');
            // $x_display = $x_array[0] . (isset($x_array[1][1]) ? '.' . $x_array[1][0].$x_array[1][1] : '.'.$x_array[1][0]);
            $x_display .= $x_parts[$x_count_parts - 1];
    
            return $x_display;
        }
        return $num;
    }


    function weekOfMonth($date) {
        //Get the first day of the month.
        $firstOfMonth = strtotime(date("Y-m-01", strtotime($date)));
        //Apply above formula.
        return $this->weekOfYear(strtotime($date)) - $this->weekOfYear($firstOfMonth) + 1;
    }
    
    function weekOfYear($date) {
        $weekOfYear = intval(date("W", $date));
        if (date('n', $date) == "1" && $weekOfYear > 51) {
            // It's the last week of the previos year.
            return 0;
        }
        else if (date('n', $date) == "12" && $weekOfYear == 1) {
            // It's the first week of the next year.
            return 53;
        }
        else {
            // It's a "normal" week.
            return $weekOfYear;
        }
    }

    public function insertUserAction(Array $actionArray = null)
    {
        if(!count($actionArray)){return;}
        $user_email = session()->get('email');
        $data = [
            'user_email'=> $user_email,
            'type'=> $actionArray['type'],
            'action'=> $actionArray['action'],
            'created_at' => $this->data_date,
        ];
        DB::table('user_action_trail')->insertGetId($data);
    }

    function validateDate($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);
        // The Y ( 4 digits year ) returns TRUE for any integer with any number of digits so changing the comparison from == to === fixes the issue.
        return $d && $d->format($format) === $date;
    }

    static function formatDate($date, $time=true) {
        
        if ($time == true) {
            if(date('Y-m-d', strtotime($date)) == date('Y-m-d')) {
                $date = 'Today • '.date('h:ia', strtotime($date));
              } 
              else if(date('Y-m-d', strtotime($date)) == date('Y-m-d', strtotime('-1day'))) {
                $date = 'Yesterday • '.date('h:ia', strtotime($date));
              }else{
                $date = date('d-M-Y • h:ia', strtotime($date));
              }

            return $date;

        }

        if(date('Y-m-d', strtotime($date)) == date('Y-m-d')) {
            $date = 'Today';
          } 
          else if(date('Y-m-d', strtotime($date)) == date('Y-m-d', strtotime('-1day'))) {
            $date = 'Yesterday';
          }else{
            $date = date('d-M-Y', strtotime($date));
          }


        return $date;
    }

    function sanitizeFileName($fileName, $addFileExt=true)
    {
        $arr = ['?','[',']','/','\\','=','<','>',':',';',',', "'",'"','&','$','#','*','(',')','|','~','`','!','{','}','%','+','’','«','»','”','“'];
        $info = pathinfo($fileName);
        $name = $info['filename'];
        $ext  = $info['extension'];
        
        $name = str_replace( $arr, '', $name );
        $name = preg_replace( '/[\. _-]+/', '-', $name );
        $name = trim( $name, '-' );

        if ($addFileExt == false) {
            return "$name"; 
        }
        
        return "$name.$ext"; 
    }

    function renameFileIfExists($name, $dir) 
    {
        $file = $dir.DIRECTORY_SEPARATOR.$name;
        $info = pathinfo($file);
        $i = 0;
        while ( file_exists($file) ) {
         $i++;
         $file = $info['dirname'] .DIRECTORY_SEPARATOR
                .$info['filename'].$i.'.'
                .$info['extension'];  
        }
        return pathinfo($file, PATHINFO_BASENAME);
    }


    function formatBytes($bytes, $precision = 2) { 
        $units = array('B', 'KB', 'MB', 'GB', 'TB'); 
    
        $bytes = max($bytes, 0); 
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024)); 
        $pow = min($pow, count($units) - 1); 
    
        // Uncomment one of the following alternatives
        // $bytes /= pow(1024, $pow);
        $bytes /= (1 << (10 * $pow)); 
    
        return round($bytes, $precision) . ' ' . $units[$pow]; 
    } 


    public function hashUID()
    {
        $uid = $this->randNumber(6);
        while (!preg_match('~[0-9]+~', $uid)) {
            $uid = $this->randNumber(6);
        }

        $uid = 'U'.$uid;

        return $uid;
    }


    public function user_welcome_mail(Array $data)
    {
        if (!count($data)) {
            return 'failed';
        }
        $name = 'Portal - NBA Enugu';
        $email = 'portal@nbaenugu.org.ng';

        $data2 = array('data' => $data);

        Mail::send('email.user_welcome_mail', $data2, function($message) use ($data, $email, $name) {
            $message->to($data['email'], $data['name'])->subject('Verify your account - NBA Enugu Member Portal');
            $message->from($email, $name);
        });

        return 'success';
    }

    public function email_reverify_mail(Array $data)
    {
        if (!count($data)) {
            return 'failed';
        }
        $name = 'Portal - NBA Enugu';
        $email = 'portal@nbaenugu.org.ng';

        $data2 = array('data' => $data);

        Mail::send('email.email_reverify_mail', $data2, function($message) use ($data, $email, $name) {
            $message->to($data['email'], $data['name'])->subject('Verify your account - NBA Enugu Member Portal');
            $message->from($email, $name);
        });

        return 'success';
    }


    public function payment_mail(Array $data)
    {
        if (!count($data)) {
            return 'failed';
        }
        $name = 'Portal - NBA Enugu';
        $email = 'portal@nbaenugu.org.ng';

        $data2 = array('data' => $data);

        Mail::send('email.payment_mail', $data2, function($message) use ($data, $email, $name) {
            $message->to($data['email'], $data['name'])->subject('Awesome! Payment is successful');
            $message->from($email, $name);
        });

        return 'success';
    }


    static function getMemberCallDuration()
    {
        $getMember = DB::table('members')
                    ->where([
                            ['email','=', session()->get("email")],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($getMember)) {
            //Uncomment next live, when you have more than the default Super Admin account
            return 'Invalid member.'; 
        }

        $date2 = date('Y-m');
        $diff = abs(strtotime($date2)-strtotime($getMember[0]->year_of_call.date('-m')));
        $yearDiffByCall = floor($diff / (365*60*60*24));

        // Annuanl Branch Due
        // 1. 1 - 2 years 
        // 2. 3 - 5 years
        // 3. 6 - 10 years 
        // 4. 11 - 15 years 
        // 5. 16 - 20 years
        // 6. Above 20 years
        // 7. SAN

        $getPayments = DB::table('settings')
                ->where([
                        ['type','=', "payments"],
                    ])
                ->whereNull('deleted_at')
                ->get();

                // $paymentsArray = DB::table('settings')
                // ->where('type', 'payments')
                // ->whereNull('deleted_at')
                // ->pluck('value', 'pay_code')
                // ->toArray();


        $paymentsArray = [];
        foreach ($getPayments as $value) {
            $paymentsArray[$value->pay_code] = $value->value;
        }

        switch ($getMember[0]->is_san) {
            case '1': // Member is a SAN. Should pay SAN Fee ID 7.
                $amount = (isset($paymentsArray['code5'])) ? $paymentsArray['code5'] : '0.00' ;
                return 'Your '.date('Y').' branch due payment is ₦'.number_format($amount).' and falls into <b>SAN category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                break;
            
            default: // Member is NOT a SAN. Should pay any of the other dues.
                if ((($yearDiffByCall >= '1') AND ($yearDiffByCall <= '4')) OR ($getMember[0]->year_of_call == date('Y'))) { 
                    // 1-4 years. Pay Fee ID 1 
                    $amount = (isset($paymentsArray['code1'])) ? $paymentsArray['code1'] : '0.00' ;
                    return 'Your '.date('Y').' branch due payment is ₦'.number_format($amount).' and falls into <b>1-4 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                } elseif (($yearDiffByCall >= '5') AND ($yearDiffByCall <= '9')) { 
                    // 4-9 years. Pay Fee ID 2
                    $amount = (isset($paymentsArray['code2'])) ? $paymentsArray['code2'] : '0.00' ;
                    return 'Your '.date('Y').' branch due payment is ₦'.number_format($amount).' and falls into <b>5-9 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                }elseif (($yearDiffByCall >= '10') AND ($yearDiffByCall <= '14')) { 
                    // 10-14 years. Pay Fee ID 3
                    $amount = (isset($paymentsArray['code3'])) ? $paymentsArray['code3'] : '0.00' ;
                    return 'Your '.date('Y').' branch due payment is ₦'.number_format($amount).' and falls into <b>6-10 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                }elseif (($yearDiffByCall >= '15')) { 
                    // 15 years and above. Pay Fee ID 4
                    $amount = (isset($paymentsArray['code4'])) ? $paymentsArray['code4'] : '0.00' ;
                    return 'Your '.date('Y').' branch due payment is ₦'.number_format($amount).' and falls into <b>Above 15 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';

                }else {
                    return 'Oops! Ensure the year you selected is atleast 1 year from your Year of Call.';
                }
                return "success";
    
                break;
        }

    }



    static function DinnerDue()
    {
        $getMember = DB::table('members')
                    ->where([
                            ['email','=', session()->get("email")],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($getMember)) {
            //Uncomment next live, when you have more than the default Super Admin account
            return 'Invalid member.'; 
        }

        $date2 = date('Y-m');
        $diff = abs(strtotime($date2)-strtotime($getMember[0]->year_of_call.date('-m')));
        $yearDiffByCall = floor($diff / (365*60*60*24));

        // Annuanl Branch Due
        // 1. 1 - 2 years 
        // 2. 3 - 5 years
        // 3. 6 - 10 years 
        // 4. 11 - 15 years 
        // 5. 16 - 20 years
        // 6. Above 20 years
        // 7. SAN

        $getPayments = DB::table('settings')
                ->where([
                        ['type','=', "payments"],
                    ])
                ->whereNull('deleted_at')
                ->get();

                // $paymentsArray = DB::table('settings')
                // ->where('type', 'payments')
                // ->whereNull('deleted_at')
                // ->pluck('value', 'pay_code')
                // ->toArray();


        $paymentsArray = [];
        foreach ($getPayments as $value) {
            $paymentsArray[$value->pay_code] = $value->value;
        }

        switch ($getMember[0]->is_san) {
            case '1': // Member is a SAN. Should pay SAN Fee ID 7.
                $amount = (isset($paymentsArray['code10'])) ? $paymentsArray['code10'] : '0.00' ;
                return 'Your '.date('Y').' dinner due payment is ₦'.number_format($amount).' and falls into <b>SAN category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                break;
            
            default: // Member is NOT a SAN. Should pay any of the other dues.
                if ((($yearDiffByCall >= '1') AND ($yearDiffByCall <= '4')) OR ($getMember[0]->year_of_call == date('Y'))) { 
                    // 1-4 years. Pay Fee ID 1 
                    $amount = (isset($paymentsArray['code6'])) ? $paymentsArray['code6'] : '0.00' ;
                    return 'Your '.date('Y').' dinner due payment is ₦'.number_format($amount).' and falls into <b>1-4 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                } elseif (($yearDiffByCall >= '5') AND ($yearDiffByCall <= '9')) { 
                    // 4-9 years. Pay Fee ID 2
                    $amount = (isset($paymentsArray['code7'])) ? $paymentsArray['code7'] : '0.00' ;
                    return 'Your '.date('Y').' dinner due payment is ₦'.number_format($amount).' and falls into <b>5-9 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                }elseif (($yearDiffByCall >= '10') AND ($yearDiffByCall <= '14')) { 
                    // 10-14 years. Pay Fee ID 3
                    $amount = (isset($paymentsArray['code8'])) ? $paymentsArray['code8'] : '0.00' ;
                    return 'Your '.date('Y').' dinner due payment is ₦'.number_format($amount).' and falls into <b>6-10 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                }elseif (($yearDiffByCall >= '15')) { 
                    // 15 years and above. Pay Fee ID 4
                    $amount = (isset($paymentsArray['code9'])) ? $paymentsArray['code9'] : '0.00' ;
                    return 'Your '.date('Y').' dinner due payment is ₦'.number_format($amount).' and falls into <b>Above 15 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';

                }else {
                    return 'Oops! Ensure the year you selected is atleast 1 year from your Year of Call.';
                }
                return "success";
    
                break;
        }

    }


    static function LawWeekDue()
    {
        $getMember = DB::table('members')
                    ->where([
                            ['email','=', session()->get("email")],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($getMember)) {
            //Uncomment next live, when you have more than the default Super Admin account
            return 'Invalid member.'; 
        }

        $date2 = date('Y-m');
        $diff = abs(strtotime($date2)-strtotime($getMember[0]->year_of_call.date('-m')));
        $yearDiffByCall = floor($diff / (365*60*60*24));

        // Annuanl Branch Due
        // 1. 1 - 2 years 
        // 2. 3 - 5 years
        // 3. 6 - 10 years 
        // 4. 11 - 15 years 
        // 5. 16 - 20 years
        // 6. Above 20 years
        // 7. SAN

        $getPayments = DB::table('settings')
                ->where([
                        ['type','=', "payments"],
                    ])
                ->whereNull('deleted_at')
                ->get();

                // $paymentsArray = DB::table('settings')
                // ->where('type', 'payments')
                // ->whereNull('deleted_at')
                // ->pluck('value', 'pay_code')
                // ->toArray();


        $paymentsArray = [];
        foreach ($getPayments as $value) {
            $paymentsArray[$value->pay_code] = $value->value;
        }

        switch ($getMember[0]->is_san) {
            case '1': // Member is a SAN. Should pay SAN Fee ID 7.
                $amount = (isset($paymentsArray['code15'])) ? $paymentsArray['code10'] : '0.00' ;
                return 'Your '.date('Y').' law week due payment is ₦'.number_format($amount).' and falls into <b>SAN category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                break;
            
            default: // Member is NOT a SAN. Should pay any of the other dues.
                if ((($yearDiffByCall >= '1') AND ($yearDiffByCall <= '4')) OR ($getMember[0]->year_of_call == date('Y'))) { 
                    // 1-4 years. Pay Fee ID 1 
                    $amount = (isset($paymentsArray['code11'])) ? $paymentsArray['code11'] : '0.00' ;
                    return 'Your '.date('Y').' law weeek dues payment is ₦'.number_format($amount).' and falls into <b>1-4 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                } elseif (($yearDiffByCall >= '5') AND ($yearDiffByCall <= '9')) { 
                    // 4-9 years. Pay Fee ID 2
                    $amount = (isset($paymentsArray['code12'])) ? $paymentsArray['code12'] : '0.00' ;
                    return 'Your '.date('Y').' law week dues payment is ₦'.number_format($amount).' and falls into <b>5-9 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                }elseif (($yearDiffByCall >= '10') AND ($yearDiffByCall <= '14')) { 
                    // 10-14 years. Pay Fee ID 3
                    $amount = (isset($paymentsArray['code13'])) ? $paymentsArray['code13'] : '0.00' ;
                    return 'Your '.date('Y').' law week dues payment is ₦'.number_format($amount).' and falls into <b>6-10 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                }elseif (($yearDiffByCall >= '15')) { 
                    // 15 years and above. Pay Fee ID 4
                    $amount = (isset($paymentsArray['code14'])) ? $paymentsArray['code14'] : '0.00' ;
                    return 'Your '.date('Y').' law week dues payment is ₦'.number_format($amount).' and falls into <b>Above 15 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';

                }else {
                    return 'Oops! Ensure the year you selected is atleast 1 year from your Year of Call.';
                }
                return "success";
    
                break;
        }

    }




    static function Building_Levy()
    {
        $getMember = DB::table('members')
                    ->where([
                            ['email','=', session()->get("email")],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($getMember)) {
            //Uncomment next live, when you have more than the default Super Admin account
            return 'Invalid member.'; 
        }

        $date2 = date('Y-m');
        $diff = abs(strtotime($date2)-strtotime($getMember[0]->year_of_call.date('-m')));
        $yearDiffByCall = floor($diff / (365*60*60*24));

        // Annuanl Branch Due
        // 1. 1 - 2 years 
        // 2. 3 - 5 years
        // 3. 6 - 10 years 
        // 4. 11 - 15 years 
        // 5. 16 - 20 years
        // 6. Above 20 years
        // 7. SAN

        $getPayments = DB::table('settings')
                ->where([
                        ['type','=', "payments"],
                    ])
                ->whereNull('deleted_at')
                ->get();

                // $paymentsArray = DB::table('settings')
                // ->where('type', 'payments')
                // ->whereNull('deleted_at')
                // ->pluck('value', 'pay_code')
                // ->toArray();


        $paymentsArray = [];
        foreach ($getPayments as $value) {
            $paymentsArray[$value->pay_code] = $value->value;
        }

        switch ($getMember[0]->is_san) {
            case '1': // Member is a SAN. Should pay SAN Fee ID 7.
                $amount = (isset($paymentsArray['code20'])) ? $paymentsArray['code20'] : '0.00' ;
                return 'Your '.date('Y').' building levy payment is ₦'.number_format($amount).' and falls into <b>SAN category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                break;
            
            default: // Member is NOT a SAN. Should pay any of the other dues.
                if ((($yearDiffByCall >= '1') AND ($yearDiffByCall <= '4')) OR ($getMember[0]->year_of_call == date('Y'))) { 
                    // 1-4 years. Pay Fee ID 1 
                    $amount = (isset($paymentsArray['code16'])) ? $paymentsArray['code16'] : '0.00' ;
                    return 'Your '.date('Y').' building levy payment is ₦'.number_format($amount).' and falls into <b>1-4 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                } elseif (($yearDiffByCall >= '5') AND ($yearDiffByCall <= '9')) { 
                    // 4-9 years. Pay Fee ID 2
                    $amount = (isset($paymentsArray['code17'])) ? $paymentsArray['code17'] : '0.00' ;
                    return 'Your '.date('Y').' building levy payment is ₦'.number_format($amount).' and falls into <b>5-9 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                }elseif (($yearDiffByCall >= '10') AND ($yearDiffByCall <= '14')) { 
                    // 10-14 years. Pay Fee ID 3
                    $amount = (isset($paymentsArray['code18'])) ? $paymentsArray['code18'] : '0.00' ;
                    return 'Your '.date('Y').' building levy payment is ₦'.number_format($amount).' and falls into <b>6-10 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';
                }elseif (($yearDiffByCall >= '15')) { 
                    // 15 years and above. Pay Fee ID 4
                    $amount = (isset($paymentsArray['code19'])) ? $paymentsArray['code19'] : '0.00' ;
                    return 'Your '.date('Y').' building levy payment is ₦'.number_format($amount).' and falls into <b>Above 15 years category (Year of Call - '.$getMember[0]->year_of_call.')</b>. Ensure you are always UP-TO-DATE.';

                }else {
                    return 'Oops! Ensure the year you selected is atleast 1 year from your Year of Call.';
                }
                return "success";
    
                break;
        }

    }

    static function getMemberYearDue($year)
    {

        $getMember = DB::table('members')
                    ->where([
                            ['email','=', session()->get("email")],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($getMember)) {
            //Uncomment next live, when you have more than the default Super Admin account
            return 'Invalid member.'; 
        }

        $date2 = date($year.'-m');
        $diff = abs(strtotime($date2)-strtotime($getMember[0]->year_of_call.date('-m')));
        $yearDiffByCall = floor($diff / (365*60*60*24));

        // Annuanl Branch Due
        // 1. 1 - 2 years 
        // 2. 3 - 5 years
        // 3. 6 - 10 years 
        // 4. 11 - 15 years 
        // 5. 16 - 20 years
        // 6. Above 20 years
        // 7. SAN

        $getPayments = DB::table('settings')
                ->where([
                        ['type','=', "payments"],
                    ])
                ->whereNull('deleted_at')
                ->get();

        $paymentsArray = [];
        foreach ($getPayments as $value) {
            $paymentsArray[$value->pay_code] = $value->value;
        }

        switch ($getMember[0]->is_san) {
            case '1': // Member is a SAN. Should pay SAN Fee ID 7.
                $amount = (isset($paymentsArray['code7'])) ? $paymentsArray['code7'] : '0.00' ;
                return $amount;
                break;
            
            default: // Member is NOT a SAN. Should pay any of the other dues.
                if ((($yearDiffByCall >= '1') AND ($yearDiffByCall <= '2')) OR ($getMember[0]->year_of_call == date('Y'))) { 
                    // 1-2 years. Pay Fee ID 1 
                    $amount = (isset($paymentsArray['code1'])) ? $paymentsArray['code1'] : '0.00' ;
                    return $amount;
                } elseif (($yearDiffByCall >= '3') AND ($yearDiffByCall <= '5')) { 
                    // 3-5 years. Pay Fee ID 2
                    $amount = (isset($paymentsArray['code2'])) ? $paymentsArray['code2'] : '0.00' ;
                    return $amount;
                }elseif (($yearDiffByCall >= '6') AND ($yearDiffByCall <= '10')) { 
                    // 6-10 years. Pay Fee ID 3
                    $amount = (isset($paymentsArray['code3'])) ? $paymentsArray['code3'] : '0.00' ;
                    return $amount;
                }elseif (($yearDiffByCall >= '11') AND ($yearDiffByCall <= '15')) { 
                    // 11-15 years. Pay Fee ID 4
                    $amount = (isset($paymentsArray['code4'])) ? $paymentsArray['code4'] : '0.00' ;
                    return $amount;

                }elseif (($yearDiffByCall >= '16') AND ($yearDiffByCall <= '20')) { 
                    // 16-20 years. Pay Fee ID 5
                    $amount = (isset($paymentsArray['code5'])) ? $paymentsArray['code5'] : '0.00' ;
                    return $amount;

                }elseif ($yearDiffByCall > '20') { 
                    // Above 20 years. Pay Fee ID 6
                    $amount = (isset($paymentsArray['code6'])) ? $paymentsArray['code6'] : '0.00' ;
                    return $amount;

                }else {
                    return 'Error!';
                }
    
                break;
        }

    }

    static function get_ABD_code($year)
    {
        $getMember = DB::table('members')
                ->where([
                        ['email','=', session()->get("email")],
                    ])
                ->whereNull('deleted_at')
                ->get();

        if (!count($getMember)) {
            //Uncomment next live, when you have more than the default Super Admin account
            return 'Invalid member.';
        }

        if ($year < $getMember[0]->year_of_call) {
            return "You can only pay for years starting from your year of call and above.";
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
            return "You must clear previous years before paying for this year.";
        }

        $date2 = date($year.'-m');
        $diff = abs(strtotime($date2)-strtotime($getMember[0]->year_of_call.date('-m')));
        $yearDiffByCall = floor($diff / (365*60*60*24));

        // Annuanl Branch Due
        // 1. 1 - 2 years 
        // 2. 3 - 5 years
        // 3. 6 - 10 years 
        // 4. 11 - 15 years 
        // 5. 16 - 20 years
        // 6. Above 20 years
        // 7. SAN

        switch ($getMember[0]->is_san) {
        case '1': // Member is a SAN. Should pay SAN code7.
            return "code5";
            break;

        default: // Member is NOT a SAN. Should pay any of the other dues.
            if ((($yearDiffByCall >= '1') AND ($yearDiffByCall <= '4')) OR ($getMember[0]->year_of_call == date('Y'))) { 
                // 1-4 years. Pay code1 
                return "code1";
            } elseif (($yearDiffByCall >= '5') AND ($yearDiffByCall <= '9')) { 
                // 5-9 years. Pay code2
                return "code2";
            }elseif (($yearDiffByCall >= '10') AND ($yearDiffByCall <= '14')) { 
                // 10-14 years. Pay code3
                return "code3";
            }
            elseif ($yearDiffByCall >= '15') { 
                // Above 15 years. Pay code4
                return "code4";
            }else {
                return 'Oops! Ensure the year you selected is atleast 1 year from your Year of Call.';
            }

            break;
        }
    }


    static function get_ABD_code_2($email, $year)
    {
        $getMember = DB::table('members')
                ->where([
                        ['email','=', $email],
                    ])
                ->whereNull('deleted_at')
                ->get();

        if (!count($getMember)) {
            //Uncomment next live, when you have more than the default Super Admin account
            return 'Invalid member.';
        }

        if ($year < $getMember[0]->year_of_call) {
            return "You can only pay for years starting from your year of call and above.";
        }

        $date2 = date($year.'-m');
        $diff = abs(strtotime($date2)-strtotime($getMember[0]->year_of_call.date('-m')));
        $yearDiffByCall = floor($diff / (365*60*60*24));

        // Annuanl Branch Due
        // 1. 1 - 2 years 
        // 2. 3 - 5 years
        // 3. 6 - 10 years 
        // 4. 11 - 15 years 
        // 5. 16 - 20 years
        // 6. Above 20 years
        // 7. SAN

        switch ($getMember[0]->is_san) {
        case '1': // Member is a SAN. Should pay SAN code7.
            return "code7";
            break;

        default: // Member is NOT a SAN. Should pay any of the other dues.
            if ((($yearDiffByCall >= '1') AND ($yearDiffByCall <= '2')) OR ($getMember[0]->year_of_call == date('Y'))) { 
                // 1-2 years. Pay code1 
                return "code1";
            } elseif (($yearDiffByCall >= '3') AND ($yearDiffByCall <= '5')) { 
                // 3-5 years. Pay code2
                return "code2";
            }elseif (($yearDiffByCall >= '6') AND ($yearDiffByCall <= '10')) { 
                // 6-10 years. Pay code3
                return "code3";
            }elseif (($yearDiffByCall >= '11') AND ($yearDiffByCall <= '15')) { 
                // 11-15 years. Pay code4
                return "code4";
            }elseif (($yearDiffByCall >= '16') AND ($yearDiffByCall <= '20')) { 
                // 16-20 years. Pay code5
                return "code5";
            }elseif ($yearDiffByCall > '20') { 
                // Above 20 years. Pay code6
                return "code6";
            }else {
                return 'Oops! Ensure the year you selected is atleast 1 year from your Year of Call.';
            }

            break;
        }
    }


    static function getFirm($fid,$type)
    {
        $getFirm = DB::table('firms')
                    ->where([
                            ['id','=', $fid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($getFirm)) {
            return 'N/A'; 
        }

        switch ($type) {
            case 'name':
                return $getFirm[0]->name;
                break;
            
            default:
                return 'N/A'; 
                break;
        }

     

    }

    static function getFee($fid,$type)
    {
        $getFee = DB::table('fees')
                    ->where([
                            ['id','=', $fid],
                        ])
                    ->whereNull('deleted_at')
                    ->get();

        if (!count($getFee)) {
            return 'N/A'; 
        }

        switch ($type) {
            case 'name':
                return $getFee[0]->name;
                break;
            
            default:
                return 'N/A'; 
                break;
        }

     

    }


    
}
