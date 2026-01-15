<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Traits\AuthTrait;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

//use Illuminate\Support\Facades\Request;

class AuthenticatedSessionController extends Controller
{
   
    use AuthTrait;

    public function create()
    {
        return view('auth.login');
    }

    public function registeruser(Request $request)
    {
        //$type = $request->type;
        return view('auth.register');
    }

     public function register(Request $request)
    {
         $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed'],
        ]);

        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return response()->noContent(); 
    } 


    public function loginForm($type)
    {
       
        return view('auth.login',compact('type'));
    }


    public function store( Request $request ) // email password type
    {
        Auth::guard($this->chekGuard($request))->logout();

        $request->session()->invalidate();
         if (Auth::guard($this->chekGuard($request))->attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            return $this->redirect($request);
            //return redirect()->intended('dashboard');
         } 

    //  $request->authenticate();

       // $request->session()->regenerate();

     // return  redirect()->intended(RouteServiceProvider::HOME);
    }

 
    public function destroy(Request $request,$type)
    {
        Auth::guard($type)->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
