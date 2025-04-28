<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{

        public function login(Request $request)
        {
            $credentials = $request->only('email', 'password');

            if (!$token = auth('admin')->attempt($credentials)) {
                return response()->json(['error' => 'بيانات الدخول غير صحيحة'], 401);
            }

            return $this->respondWithToken($token);
        }

        public function me()
        {
            return response()->json(auth('admin')->user());
        }

        public function logout()
        {
            auth('admin')->logout();
            return response()->json(['message' => 'تم تسجيل الخروج بنجاح']);
        }

        protected function respondWithToken($token)
        {
            return response()->json([
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth('admin')->factory()->getTTL() * 60
            ]);
        }
    }
