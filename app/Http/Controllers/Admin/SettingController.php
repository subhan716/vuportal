<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'settings' => SiteSetting::orderBy('group')->orderBy('id')->get()->groupBy('group'),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings' => ['required', 'array'],
            'settings.stat_campuses' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'settings.stat_systems' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'settings.primary_email' => ['nullable', 'email', 'max:150'],
            'settings.vu_email' => ['nullable', 'email', 'max:150'],
            'settings.focal_railway_email' => ['nullable', 'email', 'max:150'],
            'settings.focal_shahabpura_email' => ['nullable', 'email', 'max:150'],
        ], [
            'settings.stat_*.min' => 'Stat values cannot be negative.',
        ]);

        foreach ($request->input('settings', []) as $key => $value) {
            SiteSetting::where('key', $key)->update(['value' => $value]);
        }

        ActivityLogger::log('updated_settings', null, 'Updated site settings');

        return back()->with('success', 'Site settings saved successfully.');
    }
}
