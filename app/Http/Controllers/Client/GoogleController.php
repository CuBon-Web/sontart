<?php

namespace App\Http\Controllers\Client;

use App\Customer;
use App\Http\Controllers\Controller;
use Auth;
use Exception;
use Illuminate\Support\Str;
use Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        if (!config('services.google.client_id') || !config('services.google.client_secret')) {
            return redirect()->route('login')->with('error', 'Đăng nhập Gmail chưa sẵn sàng. Vui lòng dùng email hoặc thử lại sau.');
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Không đăng nhập được bằng Gmail. Hãy thử lại.');
        }

        $email = strtolower(trim((string) $google->getEmail()));
        if ($email === '' || strpos($email, '@') === false) {
            return redirect()->route('login')->with('error', 'Tài khoản Google không có địa chỉ Gmail.');
        }

        $account = Customer::where('google_id', $google->getId())->first();
        if (!$account) {
            $account = Customer::where('email', $email)->first();
        }

        if ($account) {
            $account->google_id = $google->getId();
            if (!$account->name && $google->getName()) {
                $account->name = $google->getName();
            }
            $account->status = 1;
            $account->save();
        } else {
            $account = Customer::create([
                'name' => $google->getName() ?: strstr($email, '@', true),
                'email' => $email,
                'google_id' => $google->getId(),
                'status' => 1,
                'password' => bcrypt(Str::random(40)),
            ]);
        }

        Auth::guard('customer')->login($account, true);

        return redirect()->intended('/')->with('success', 'Đăng nhập bằng Gmail thành công');
    }
}
