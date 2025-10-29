<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\SuperAdminController; 
use App\Http\Controllers\MemberController; 
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('clear/{type}', function ($type) {
    // dd($type);
    switch ($type) {
        case 'cache':
            Artisan::call('cache:clear');
            dd("Cache is cleared");
            break;
        case 'view':
            Artisan::call('view:clear');
            dd("Views cache is cleared");
            break;
        case 'config':
            Artisan::call('config:clear');
            dd("Config cache is cleared");
            break;
        case 'route':
            Artisan::call('route:clear');
            dd("Route cache is cleared");
            break;
        default:
            return "Invalid route. check route.";
            break;
    }
});

Route::get('/', function ()
{
    return redirect('auth/login');
});
Route::get("test",[AuthController::class, 'test']);
Route::get('auth/login', [AuthController::class, 'login']);
Route::post('auth/login', [AuthController::class, 'login_process'])->name('loginProcess');
Route::get('auth/logout', [AuthController::class, 'logout']);
Route::get('auth/signup', [AuthController::class, 'signup']);
Route::post('auth/signup', [AuthController::class, 'signup_process']);
Route::get('signup/success', [AuthController::class, 'signup_success']);
Route::get('auth/email-verify', [AuthController::class, 'email_verify']);
Route::get('auth/email-reverify', [AuthController::class, 'email_reverify']);
Route::get('auth/forgot-password', [AuthController::class, 'forgot_password']);
Route::post('auth/forgot-password', [AuthController::class, 'forgot_password_process']);
Route::get('auth/reset-password', [AuthController::class, 'reset_password']);
Route::post('auth/reset-password', [AuthController::class, 'reset_password_process']);

// Super Admin Dashboard
Route::get('sa/dashboard', [SuperAdminController::class, 'index']);

Route::get('sa/my-profile', [SuperAdminController::class, 'my_profile']);
Route::get('sa/my-profile/edit', [SuperAdminController::class, 'edit_my_profile']);
Route::post('sa/my-profile/edit', [SuperAdminController::class, 'save_my_profile']);

Route::get('sa/payments/make-a-payment', [SuperAdminController::class, 'make_a_payment'])->name('sa_annual_branch_due');
Route::get("sa/dinner_dues", [SuperAdminController::class,"DinnerDues"])->name('sa_dinner_dues');
Route::get("sa/law_week_dues", [SuperAdminController::class,"LawWeekDues"])->name('sa_law_week_dues');
Route::get("sa/building_levy", [SuperAdminController::class,"BuildingLevy"])->name('sa_building_levy');
Route::post('sa/add-fee', [SuperAdminController::class, 'add_fee']);
Route::post('sa/edit-fee/{fid}', [SuperAdminController::class, 'edit_fee']);
Route::get('sa/get-fee-detail/{fid}', [SuperAdminController::class, 'get_fee_detail']);
Route::get('sa/status_fee/{fid}/{status}', [SuperAdminController::class, 'status_fee']);

Route::post('sa/payments/process-abd', [SuperAdminController::class, 'process_abd_payment'])->name('pay_abd');
Route::post('sa/payments/process-dd', [SuperAdminController::class, 'process_dd_payment'])->name('sa_pay_dinner_due');
Route::post('sa/payments/process-bl', [SuperAdminController::class, 'process_bl_payment'])->name("pay_building_levy");
Route::post('sa/payments/process-lwd', [SuperAdminController::class, 'process_lwd_payment'])->name("pay_law_week_due");

Route::get('sa/payments/verify-abd', [SuperAdminController::class, 'verify_abd']);
Route::get('sa/payments/verify-lwd', [SuperAdminController::class, 'verify_lwd']);
Route::get('sa/payments/verify-dd', [SuperAdminController::class, 'verify_dd']);
Route::get('sa/payments/verify-bl', [SuperAdminController::class, 'verify_bl']);
Route::get('sa/payments/process-op/{fid}', [SuperAdminController::class, 'process_payment']);
Route::get('sa/payments/verify-op', [SuperAdminController::class, 'verify_op']);
Route::get('sa/payments/manage-transactions/{viewing_type}', [SuperAdminController::class, 'manage_transactions']);
Route::get('sa/payments/manage-transactions/{viewing_type}/{payment_type}', [SuperAdminController::class, 'manage_transactions']);
Route::get('sa/payments/receipt/{tnx_id}', [SuperAdminController::class, 'payment_receipt']);
Route::get('sa/manual-payments/process-abd/{mid}', [SuperAdminController::class, 'manual_process_abd']);
Route::post('sa/manual-payments/process-abd/{mid}', [SuperAdminController::class, 'save_manual_process_abd']);
Route::get('sa/manual-payments/process-op/{mid}', [SuperAdminController::class, 'manual_process_abd']);
Route::get('sa/manual-payments/process-op/{mid}', [SuperAdminController::class, 'save_manual_process_abd']);

Route::get('sa/explore-members', [SuperAdminController::class, 'explore_members']);
Route::get('sa/explore-members/view-enabled', [SuperAdminController::class, 'explore_members_enabled']);
Route::get('sa/explore-members/view-disabled', [SuperAdminController::class, 'explore_members_disabled']);
Route::get('sa/status_member/{mid}/{status}', [SuperAdminController::class, 'status_member']);
Route::get('sa/explore-members/profile/{member_id}', [SuperAdminController::class, 'member_profile']);
Route::get('sa/explore-members/change-user-type/{member_id}/{user_type}', [SuperAdminController::class, 'member_change_user_type']);

Route::get('sa/explore-firms', [SuperAdminController::class, 'explore_firms']);
Route::get('sa/explore-firms/view/{fid}', [SuperAdminController::class, 'get_firm_details']);
Route::get('sa/explore-firms/view-enabled', [SuperAdminController::class, 'explore_firms_enabled']);
Route::get('sa/explore-firms/view-disabled', [SuperAdminController::class, 'explore_firms_disabled']);
Route::get('sa/status_firm/{fid}/{status}', [SuperAdminController::class, 'status_firm']);

Route::get('sa/branch-meetings', [SuperAdminController::class, 'branch_meetings']);
Route::post('sa/branch-meetings/add', [SuperAdminController::class, 'add_branch_meetings']);
Route::get('sa/branch-meetings/delete/{mid}', [SuperAdminController::class, 'delete_branch_meetings']);

Route::get('sa/docs', [SuperAdminController::class, 'docs']);
Route::post('sa/docs/upload', [SuperAdminController::class, 'upload_docs']);
Route::get('sa/docs/download/{doc_id}', [SuperAdminController::class, 'download_docs']);


// Member Dashboard
Route::get('m/dashboard', [MemberController::class, 'index']);

Route::get('m/my-profile', [MemberController::class, 'my_profile']);
Route::get('m/my-profile/edit', [MemberController::class, 'edit_my_profile']);
Route::post('m/my-profile/edit', [MemberController::class, 'save_my_profile']);

Route::get('m/payments/make-a-payment', [MemberController::class, 'make_a_payment'])->name('annual_branch_due');
Route::get("m/dinner_dues", [MemberController::class,"DinnerDues"])->name('dinner_dues');
Route::get("m/last_week_dues", [MemberController::class,"LawWeekDues"])->name('law_week_dues');
Route::get("m/building_levy", [MemberController::class,"BuildingLevy"])->name('building_levy');
Route::post('m/payments/process-abd', [MemberController::class, 'process_abd_payment'])->name('pay_abd');
Route::post('m/payments/process-dd', [MemberController::class, 'process_dd_payment'])->name('pay_dinner_due');
Route::post('m/payments/process-bl', [MemberController::class, 'process_bl_payment'])->name("pay_building_levy");
Route::post('m/payments/process-lwd', [MemberController::class, 'process_lwd_payment'])->name("pay_law_week_due");
Route::get('m/payments/verify-abd', [MemberController::class, 'verify_abd']);
Route::get('m/payments/verify-lwd', [MemberController::class, 'verify_lwd']);
Route::get('m/payments/verify-bl', [MemberController::class, 'verify_bl']);
Route::get('m/payments/verify-dd', [MemberController::class, 'verify_dd']);
Route::get('m/payments/process-op/{fid}', [MemberController::class, 'process_payment']);
Route::get('m/payments/verify-op', [MemberController::class, 'verify_op']);
Route::get('m/payments/manage-transactions/', [MemberController::class, 'manage_transactions']);
Route::get('m/payments/manage-transactions/{payment_type}', [MemberController::class, 'manage_transactions']);
Route::get('m/payments/receipt/{tnx_id}', [MemberController::class, 'payment_receipt']);

Route::get('m/explore-members', [MemberController::class, 'explore_members']);
Route::get('m/explore-members/view-enabled', [MemberController::class, 'explore_members_enabled']);
Route::get('m/explore-members/view-disabled', [MemberController::class, 'explore_members_disabled']);
Route::get('m/explore-members/profile/{member_id}', [MemberController::class, 'member_profile']);

Route::get('m/explore-firms', [MemberController::class, 'explore_firms']);
Route::get('m/explore-firms/view-enabled', [MemberController::class, 'explore_firms_enabled']);
Route::get('m/explore-firms/view-disabled', [MemberController::class, 'explore_firms_disabled']);
Route::get('m/explore-firms/view/{fid}', [MemberController::class, 'get_firm_details']);

Route::get('m/branch-meetings', [MemberController::class, 'branch_meetings']);

Route::get('m/docs', [MemberController::class, 'docs']);
Route::get('m/docs/download/{doc_id}', [MemberController::class, 'download_docs']);



Route::get('auth/user-banned', function ()
{
    $viewData = [
        'meta_title'=> 'Account is disabled | NBA Enugu Member Portal',
        'meta_desc'=> '...',
        'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
     ];
     
    return view('user_banned', $viewData);
});

Route::get('sa/elections', function ()
{
    $viewData = [
        'meta_title'=> 'Branch Elections | NBA Enugu Member Portal',
        'meta_desc'=> '...',
        'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
     ];
     
    return view('branch_elections_demo', $viewData);
});

Route::get('m/elections', function ()
{
    $viewData = [
        'meta_title'=> 'Branch Elections | NBA Enugu Member Portal',
        'meta_desc'=> '...',
        'meta_image'=> url('pwa_assets/android-chrome-256x256.png'),
     ];
     
    return view('branch_elections_demo', $viewData);
});