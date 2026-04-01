<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    // رجسٹریشن فارم دکھانے کا طریقہ
    public function showRegistrationForm()
    {
        return view('auth.register');
    }
}
