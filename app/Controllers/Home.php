<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        session()->get('log', true);
        session()->get('username');
        session()->get('level');
        session()->get('pengguna');;
        return view('welcome_message');
    }
}
