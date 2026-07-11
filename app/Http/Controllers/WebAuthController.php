<?php
namespace App\Http\Controllers;
use App\Models\Admin; use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash;
class WebAuthController extends Controller {
 public function show(){ return session()->has('admin_id') ? redirect()->route('dashboard') : view('auth.login'); }
 public function login(Request $request){ $data=$request->validate(['email'=>'required|email','password'=>'required']); $admin=Admin::where('admin_email',$data['email'])->first(); if(!$admin||!Hash::check($data['password'],$admin->admin_password)) return back()->withInput($request->only('email'))->withErrors(['email'=>'The email or password is incorrect.']); $request->session()->regenerate(); session(['admin_id'=>$admin->admin_id,'admin_name'=>$admin->admin_name]); return redirect()->intended(route('dashboard')); }
 public function logout(Request $request){ $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('login'); }
}
