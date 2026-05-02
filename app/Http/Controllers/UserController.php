<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;


class UserController extends Controller
{
    public function show(string $id) {
        return view('user.profile', [
            'user' => [
                'id' => $id,
                'name' => "utilisateur $id",
                'email' => 'user'. $id . "@gmail.com"
            ]
        ]);
    }
}
