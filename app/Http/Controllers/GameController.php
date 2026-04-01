<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    public function aviator()
    {
        return view('games.aviator');
    }
}
