<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        return view('admin.packages.index', ['packages' => Package::withCount('invitations')->orderBy('price')->get()]);
    }

    public function create()
    {
        return view('admin.packages.form', ['package' => new Package(['is_active' => true, 'max_guests' => 100, 'active_days' => 90])]);
    }

    public function store(Request $request)
    {
        Package::create($this->payload($request));

        return redirect()->route('admin.packages.index')->with('success', 'Paket ditambahkan.');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.form', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $package->update($this->payload($request));

        return redirect()->route('admin.packages.index')->with('success', 'Paket diperbarui.');
    }

    public function destroy(Package $package)
    {
        if ($package->payments()->exists() || $package->invitations()->exists()) {
            return back()->with('error', 'Paket sudah dipakai. Nonaktifkan saja.');
        }
        $package->delete();

        return back()->with('success', 'Paket dihapus.');
    }

    private function payload(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'max_guests' => ['required', 'integer', 'min:1', 'max:100000'],
            'active_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'features' => ['nullable', 'string', 'max:2000'],
        ]);

        return [
            'name' => $data['name'], 'price' => $data['price'], 'max_guests' => $data['max_guests'], 'active_days' => $data['active_days'],
            'features' => array_values(array_filter(array_map('trim', preg_split('/\R/', $data['features'] ?? '')))),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
