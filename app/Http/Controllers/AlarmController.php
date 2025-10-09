<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class AlarmController extends Controller
{
    public function index()
    {
        return view('alarm');
    }
}
