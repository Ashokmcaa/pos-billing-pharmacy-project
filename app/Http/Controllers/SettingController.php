<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Only authenticated users
    }

    /**
     * Show settings form
     */
    public function index()
    {
        $settings = Setting::first(); // Assuming single row settings table
        return view('settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $settings = Setting::first();

        $rules = [
            'site_name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only([
            'site_name',
            'company_name',
            'email',
            'phone',
            'address',
            'tax_percentage'
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            if ($settings->logo && Storage::exists($settings->logo)) {
                Storage::delete($settings->logo);
            }
            $path = $request->file('logo')->store('public/settings');
            $data['logo'] = $path;
        }

        if (!$settings) {
            Setting::create($data);
        } else {
            $settings->update($data);
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
