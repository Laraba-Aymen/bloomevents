<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function adminLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $admin = Admin::where('username', $request->username)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $admin->createToken('admin-token', ['admin'])->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'admin' => [
                'id' => $admin->id,
                'username' => $admin->username,
                'fullName' => $admin->fullName,
                'role' => $admin->role,
            ],
        ]);
    }

    public function customerLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $customer = Customer::where('phone', $request->identifier)
            ->orWhere('username', $request->identifier)
            ->first();

        if (!$customer || !Hash::check($request->password, $customer->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $customer->createToken('customer-token', ['customer'])->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'customer' => [
                'id' => $customer->id,
                'fullName' => $customer->fullName,
                'phone' => $customer->phone,
                'username' => $customer->username,
            ],
        ]);
    }

    public function customerRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|unique:customers,phone',
            'fullName' => 'required|string|max:255',
            'username' => 'nullable|string|unique:customers,username|max:255',
            'password' => 'nullable|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only(['phone', 'fullName', 'username']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $customer = Customer::create($data);

        $token = $customer->createToken('customer-token', ['customer'])->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'customer' => $customer,
        ], 201);
    }

    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'oldPassword' => 'required|string',
            'newPassword' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        if (!Hash::check($request->oldPassword, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 422);
        }

        $user->password = Hash::make($request->newPassword);
        $user->save();

        return response()->json(['message' => 'Password changed successfully']);
    }

    public function me(Request $request)
    {
        return response()->json(['message' => 'Authenticated']);
    }
}
