<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = Setting::all();
        return view('settings', compact('settings'));
    }

    public function save(Request $request)
    {
        $settings = Setting::all();
        foreach ($settings as $setting) {
            $value = (bool)($request->{$setting->name});
            $setting->update(['value' => $value]);
        }
        return back();
    }

}
