<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings', $this->base());
    }

    public function update(Request $r)
    {
        $a = Admin::findOrFail(session('admin_id'));

        $d = $r->validate([
            'admin_name' => 'required|max:50',
            'admin_email' => 'required|email|unique:tbl_admin,admin_email,'.$a->admin_id.',admin_id',
            'admin_phone' => 'required|max:20',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $updateData = ['admin_name' => $d['admin_name'], 'admin_email' => $d['admin_email'], 'admin_phone' => $d['admin_phone']]
            + (!empty($d['password']) ? ['admin_password' => Hash::make($d['password'])] : []);

        $newImg = $this->imageDataUri($r, 'admin_img');
        if ($newImg !== null) {
            $updateData['admin_img'] = $newImg;
        }

        $a->update($updateData);
        session(['admin_name' => $a->admin_name]);

        return back()->with('success', 'Profile updated successfully.');
    }
}
