<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthManager extends Controller
{
    function login(){
        return view('login');
    }

    function registration(){
        return view('registration');
    }

    function adminView(){
        return view('Admin.admin_home');
    }

    function registrationPost(Request $request){
       $request->validate([
          'name' => 'required',
          'email' => 'required|email|unique:users',
          'password' => 'required',
       ]);

       $data['name'] = $request->name;
       $data['email'] = $request->email;
       $data['password'] = $request->password;

       $user = User::create($data);
       if (!$user) {
           return redirect(route('registration'))->with("error","Registration failed");
       }
       return redirect(route('login'))->with("success","Registration successfull");
    }

    function loginPost(Request $request){
        $request->validate([
           'email' => 'required|email',
            'password' => 'required',
            'g-recaptcha-response' => 'required|captcha',

        ]);

        $credentials = $request->only('email', 'password');

        // Predefined admin credentials
        $adminCredentials = [
            'email' => 'admin@gmail.com',
            'password' => 'admin.123'
        ];

        // Check for admin credentials
        if ($request->email === $adminCredentials['email'] && $request->password === $adminCredentials['password']) {
            Auth::loginUsingId(1); // Assuming the admin user ID is 1
            return redirect()->route('admin.home'); // Redirect admin to admin home
        }

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            return redirect()->route('welcome');
        }
        return redirect(route('login'))->with("error","Login failed");
    }

    function logout(){
        Session::flush();
        Auth::logout();
        return redirect(route('login'))->with("success","Logged out successfully");
    }


    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // 2) Handle callback from Google
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Find existing user OR create new one
            $user = User::where('email', $googleUser->getEmail())->first();

            if (! $user) {
                $user = User::create([
                    'name'              => $googleUser->getName(),
                    'email'             => $googleUser->getEmail(),
                    'password'          => bcrypt(Str::random(16)), // random password
                    'email_verified_at' => now(), // optional
                ]);
            }

            // Log the user in
            Auth::login($user);

            return redirect()->route('welcome'); // or home page

        } catch (\Exception $e) {
            // You can dd($e->getMessage()) while testing
            return redirect()->route('login')->with('error', 'Something went wrong with Google login.');
        }
    }



}
