<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
class AdminLoginController extends Controller
{
    public function index()
    {

        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        // 1. Validate request inputs
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Check for validation failure
        if ($validator->fails()) {
            return redirect()->route('admin.login')->withErrors($validator)->withInput();

        }

        // 3. Attempt login with guard 'admin'
        if (
            Auth::guard('admin')->attempt([
                'email' => $request->email,
                'password' => $request->password
            ], $request->has('remember'))
        ) {

            $admin = Auth::guard('admin')->user();

            // 4. Check role
            if ($admin->role == 2) {
                return redirect()->route('admin.dashboard');

            } else {
                Auth::guard('admin')->logout(); // Logout if unauthorized
                return redirect()->route('admin.login')->with(['error' => 'You are not authorized to access admin panel.']);
            }
        } else {
            return redirect()->route('admin.login')->with('error', 'Either Email/Password is incorrect');

        }
    }
   
}
