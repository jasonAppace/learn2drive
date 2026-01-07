<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function all_packages()
    {
        $packages = Package::with('addOns')->get();
        return view('admin.packages.all-packages', compact('packages'));
    }
    public function add_packages()
    {
        return view('admin.packages.add-package');
    }

    public function store_packages(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'addons' => 'nullable|array',
            'addons.*' => 'nullable|string|max:255',
        ]);

        $package = Package::create([
            'title' => $request->title,
        ]);

        if ($request->has('addons')) {
            foreach ($request->addons as $addon) {
                if (!empty($addon)) {
                    $package->addOns()->create(['text' => $addon]);
                }
            }
        }

        return redirect()->route('all.packages')->with('success', 'Package and add-ons saved successfully.');
    }
}
