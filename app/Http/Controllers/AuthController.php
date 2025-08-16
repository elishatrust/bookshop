<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function index()
    {
        $data = [
                'title' => 'NSUBILI MWAIPOPO-MINISTRY',
                'header' => 'Login'
            ];
        return view('auth.login', compact('data'));
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()
            ], 422);
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) 
        {
            $userRole = Auth::user();
            
            if($userRole->role == '1')
            {
                return response()->json([
                    'status' => 200,
                    'message' => 'Login Successfully',
                    'redirect_url' => route('admin-dashboard')
                ]);
            }
            elseif($userRole->role == '2')
            {
                return response()->json([
                    'status' => 200,
                    'message' => 'Login Successfully',
                    'redirect_url' => route('user-dashboard')
                ]);
            }
        }

        return response()->json([
            'status' => 500,
            'message' => 'Invalid Email or Password'
        ]);
    }

    public function resetPassword()
    {
        // if (!Auth::check()) {
        //     return redirect()->route('login');
        // }

        $data = [
            'title' => 'NSUBILI MWAIPOPO-MINISTRY',
            'header' => 'Reset Password'
        ];
        return view('auth.reset', compact('data'));
    }

    public function profile()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $data = [
                'title' => 'NSUBILI MWAIPOPO-MINISTRY',
                'header' => 'My Profile'
            ];
        return view('backend.profile', compact('data'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}

