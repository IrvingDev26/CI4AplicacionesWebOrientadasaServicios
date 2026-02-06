<?php

namespace App\Controllers;

class UsersController extends BaseController
{
    public function index()
    {

        return "usuarios";
    }

    public function show($id)
    {

        return "Mostrar el perfil del usuario número: " . $id;
    }

    public function create()
    {

        return view('register');

    }
}