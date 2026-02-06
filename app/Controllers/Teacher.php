<?php

namespace App\Controllers;

class Teacher extends BaseController
{
    public function index(): string
    {
        return view('teacher');
    }
}
