<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Controllers\auth;

class Home extends BaseController
{
    public function index()
    {
        return view('templates/home');
    }
}
