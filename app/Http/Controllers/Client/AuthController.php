<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Customer;
use App\User;
use Auth,Validator;
use App\Notifications\CustomerRigisterNotify;
use App\Notifications\testNoti;
use App\models\Bill\BillDetail;
use App\models\Bill\Bill;
use App\models\PasswordReset;
use App\Mail\CustomerOtpMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }
    public function postLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if(Auth::guard('customer')->attempt($credentials)){
            return redirect()->intended('/')->with('success', 'Đăng nhập thành công');
        }else{
            return back()->with('error', 'Đăng nhập thất bại vui lòng kiểm tra thông tin')->withInput();
        }
        
    }
    public function register()
    {
        return view('auth.register');
    }
    public function postRegister(Request $request)
    {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|unique:customer',
                'password' => 'required|min:8',
                'name' => 'required',
                'phone' => 'required'
            ]);
            if ($validator->fails()) {
                return back()
                            ->withErrors($validator)
                            ->withInput();
            }
            $data = new Customer();
            $data->email = $request->email;
            $data->password = bcrypt($request->password);
            $data->name = $request->name;
            $data->phone = $request->phone;
            $data->status = 0;
            $data->save();
            if($data){
                return view('auth.login')->with('success','Đăng ký tài khoản thành công');
            }
    }
    public function logout()
    {
        Auth::guard('customer')->logout();
        return redirect('/');
    }
    public function accoungOrder(){
        $profile = Auth::guard('customer')->user();
        $data['bill'] = Bill::where('code_customer',$profile->id)->get();
        return view('auth.account-order',$data);
    }
    public function accoungOrderDetail($billid){
        $data['bill'] = Bill::where('code_bill',$billid)->first();
        $data['billdetail'] = BillDetail::where('code_bill',$billid)->get();
        return view('auth.account-order-detail',$data);
    }

    public function account()
    {
        return view('auth.account', ['customer' => Auth::guard('customer')->user()]);
    }

    public function updateAccount(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:120',
            'phone' => 'nullable|max:30',
            'email' => 'required|email|unique:customer,email,' . $customer->id,
            'address' => 'nullable|max:255',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $customer->name = $request->name;
        $customer->phone = $request->phone;
        $customer->email = $request->email;
        $customer->address = $request->address;
        $customer->save();
        return back()->with('success', getLanguage('uiAccountSaved'));
    }

    public function updatePassword(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        if (!Hash::check($request->current_password, $customer->password)) {
            return back()->with('error', getLanguage('uiCurrentPasswordWrong'));
        }
        $customer->password = bcrypt($request->password);
        $customer->save();
        return back()->with('success', getLanguage('uiPasswordChanged'));
    }

    public function forgot()
    {
        return view('auth.forgot');
    }

    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $customer = Customer::where('email', $request->email)->first();
        if (!$customer) {
            return back()->with('error', getLanguage('uiEmailMissing'))->withInput();
        }
        $existing = PasswordReset::where('email', $customer->email)->first();
        if ($existing && $existing->created_at && Carbon::parse($existing->created_at)->addSeconds(60)->isFuture()) {
            return back()->with('error', getLanguage('uiWaitOtp'))->withInput();
        }
        $code = (string) random_int(100000, 999999);
        PasswordReset::updateOrCreate(
            ['email' => $customer->email],
            ['token' => Hash::make($code), 'created_at' => Carbon::now()]
        );
        try {
            Mail::to($customer->email)->send(new CustomerOtpMail($code));
        } catch (\Exception $e) {
            PasswordReset::where('email', $customer->email)->delete();
            return back()->with('error', getLanguage('uiMailFailed'))->withInput();
        }
        $request->session()->put('otp_email', $customer->email);
        $request->session()->forget('otp_attempts');
        return redirect()->route('otpForm')->with('success', getLanguage('uiOtpSent'));
    }

    public function otpForm()
    {
        if (!session('otp_email')) {
            return redirect()->route('forgot');
        }
        return view('auth.otp', ['email' => session('otp_email')]);
    }

    public function resetWithOtp(Request $request)
    {
        $email = session('otp_email');
        if (!$email) {
            return redirect()->route('forgot');
        }
        $validator = Validator::make($request->all(), [
            'code' => 'required|digits:6',
            'password' => 'required|min:8|confirmed',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator);
        }
        $reset = PasswordReset::where('email', $email)->first();
        $expired = !$reset || !$reset->created_at || Carbon::parse($reset->created_at)->addMinutes(10)->isPast();
        $wrong = $expired || !Hash::check($request->code, $reset->token);
        if ($wrong) {
            $attempts = (int) $request->session()->get('otp_attempts', 0) + 1;
            $request->session()->put('otp_attempts', $attempts);
            if ($attempts >= 5 && $reset) {
                $reset->delete();
                $request->session()->forget('otp_email');
                return redirect()->route('forgot')->with('error', getLanguage('uiOtpInvalid'));
            }
            return back()->with('error', getLanguage('uiOtpInvalid'));
        }
        $customer = Customer::where('email', $email)->first();
        if (!$customer) {
            return redirect()->route('forgot')->with('error', getLanguage('uiEmailMissing'));
        }
        $customer->password = bcrypt($request->password);
        $customer->save();
        $reset->delete();
        $request->session()->forget('otp_email');
        $request->session()->forget('otp_attempts');
        return redirect()->route('login')->with('success', getLanguage('uiPasswordChanged'));
    }
}
