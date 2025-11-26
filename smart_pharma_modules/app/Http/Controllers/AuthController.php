<?php
namespace App\\Http\\Controllers;
use App\\Models\\User;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Auth;
use Illuminate\\Support\\Facades\\Hash;

class AuthController extends Controller {
    public function registerForm(){ return view('auth.register'); }
    public function register(Request $r){
        $r->validate(['name'=>'required','email'=>'required|email|unique:users','password'=>'required|min:6']);
        User::create(['name'=>$r->name,'email'=>$r->email,'password'=>Hash::make($r->password)]);
        return redirect('/login');
    }
    public function loginForm(){ return view('auth.login'); }
    public function login(Request $r){
        if(Auth::attempt($r->only('email','password'))) return redirect('/dashboard');
        return back()->with('error','Invalid credentials');
    }
}
?>