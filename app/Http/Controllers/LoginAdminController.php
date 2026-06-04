<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginAdminController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.admin.loginadmin');
    }
}
