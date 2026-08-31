<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::getAll();

        return view('service', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'address' => 'required|string',
        ]);

        Service::create($validated);

        return redirect('/service')
            ->with('success', 'Information saved successfully!');
    }

    public function edit($id)
    {
        $service = Service::find($id);

        return view('service', [
            'services' => Service::getAll(),
            'service' => $service,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'address' => 'required|string',
        ]);

        Service::update($id, $validated);

        return redirect('/service')
            ->with('success', 'Information updated successfully!');
    }

    public function destroy($id)
    {
        Service::delete($id);

        return redirect('/service')
            ->with('success', 'Information deleted successfully!');
    }
}
