<?php

namespace App\Controllers;

class Secretary extends BaseController
{
    public function index(): string
    {
        return view('secretary');
    }
}
