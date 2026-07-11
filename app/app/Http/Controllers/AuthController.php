<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Feature/Function: Admin Login
 * Related table: tbl_admin
 */
class AuthController extends Controller
{
    /**
     * 2.1 Admin Login (Authentication)
     * POST /api/login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'admin_email'    => 'required|email',
            'admin_password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }

        $admin = Admin::where('admin_email', $request->admin_email)->first();

        if (!$admin || !Hash::check($request->admin_password, $admin->admin_password)) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        $token = $admin->createToken('admin-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'admin'   => $admin->only(['admin_id', 'admin_name', 'admin_email']),
            'token'   => $token,
        ]);
    }

    /**
     * 2.2 Register New Admin Account
     * POST /api/admins
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'admin_name'     => 'required|string|max:50',
            'admin_email'    => 'required|email|unique:tbl_admin,admin_email',
            'admin_password' => 'required|string|min:6',
            'admin_phone'    => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }

        $admin = Admin::create([
            'admin_name'     => $request->admin_name,
            'admin_img'      => $request->admin_img ?? '',
            'admin_email'    => $request->admin_email,
            'admin_password' => Hash::make($request->admin_password),
            'admin_phone'    => $request->admin_phone,
        ]);

        return response()->json(['message' => 'Admin account created', 'admin' => $admin], 201);
    }

    /**
     * 2.3 View Admin List
     * GET /api/admins
     */
    public function index()
    {
        $admins = Admin::orderByDesc('admin_createat')->get();

        return response()->json($admins);
    }

    /**
     * 2.4 Update Admin Profile / Change Password
     * PUT /api/admins/{admin}
     */
    public function update(Request $request, Admin $admin)
    {
        $validator = Validator::make($request->all(), [
            'admin_name'     => 'sometimes|string|max:50',
            'admin_phone'    => 'sometimes|string|max:20',
            'admin_password' => 'sometimes|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }

        $data = $request->only(['admin_name', 'admin_phone']);

        if ($request->filled('admin_password')) {
            $data['admin_password'] = Hash::make($request->admin_password);
        }

        $admin->update($data);

        return response()->json(['message' => 'Admin updated', 'admin' => $admin]);
    }

    /**
     * 2.5 Delete Admin Account
     * DELETE /api/admins/{admin}
     */
    public function destroy(Admin $admin)
    {
        // tbl_stock and tbl_stock_transaction reference admin_id via
        // foreign key, so this will throw a QueryException if the
        // admin still has stock/transaction history -- caught globally
        // by the app's exception handler and returned as a 409.
        $admin->delete();

        return response()->json(['message' => 'Admin deleted']);
    }
}
