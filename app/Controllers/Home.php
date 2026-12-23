<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Controllers\auth;

class Home extends BaseController
{
    public function index()
    {
        $alertScript = (string) (session()->getFlashdata('alertScript') ?? '');
        return view('templates/home',[
        'alertScript' => $alertScript]);
    }
}
