<?php

namespace App\Services;

class UserService
{
    public function getUsers()
    {
        return [
            [
                'id' => 1,
                'nombre' => 'Juan'
            ],
            [
                'id' => 2,
                'nombre' => 'Maria'
            ],
            [
                'id' => 3,
                'nombre' => 'Pedro'
            ],
            [
                'id' => 4,
                'nombre' => 'Miuller'
            ]
        ];
    }
}