<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return response()->json(SiteSetting::all()->pluck('value', 'key'));
    }

    public function update(Request $request)
    {
        $settings = $request->all();
        
        foreach ($settings as $key => $value) {
            SiteSetting::set($key, $value);
        }

        return response()->json(['message' => 'Settings updated successfully']);
    }

    public function getSliderSettings()
    {
        $settings = SiteSetting::get('hero_slider_settings', [
            'autoplay' => true,
            'autoplay_speed' => 5000,
            'effect' => 'fade',
            'show_navigation' => true,
            'show_pagination' => true
        ]);

        return response()->json($settings);
    }
}
