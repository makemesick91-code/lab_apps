<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClinicController extends Controller
{
    public function index(Request $request)
    {
        $query = Clinic::withCount(['orders', 'doctors']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%")
                  ->orWhere('city', 'like', "%{$request->search}%");
            });
        }

        $clinics = $query->orderBy('name')->paginate(20)->appends($request->query());

        return view('admin.clinics.index', compact('clinics'));
    }

    public function create()
    {
        return view('admin.clinics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'          => 'required|string|max:20|unique:clinics',
            'name'          => 'required|string|max:255',
            'address'       => 'nullable|string',
            'city'          => 'nullable|string|max:100',
            'province'      => 'nullable|string|max:100',
            'phone'         => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:255',
            'contact_person'=> 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'notes'         => 'nullable|string',
            'is_active'     => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        Clinic::create($validated);

        return redirect()->route('admin.clinics.index')
            ->with('success', 'Klinik berhasil ditambahkan.');
    }

    public function show(Clinic $clinic)
    {
        $clinic->load(['doctors', 'orders' => fn($q) => $q->latest()->limit(10)]);
        return view('admin.clinics.show', compact('clinic'));
    }

    public function edit(Clinic $clinic)
    {
        return view('admin.clinics.edit', compact('clinic'));
    }

    public function update(Request $request, Clinic $clinic)
    {
        $validated = $request->validate([
            'code'          => ['required', 'string', 'max:20', Rule::unique('clinics')->ignore($clinic->id)],
            'name'          => 'required|string|max:255',
            'address'       => 'nullable|string',
            'city'          => 'nullable|string|max:100',
            'province'      => 'nullable|string|max:100',
            'phone'         => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:255',
            'contact_person'=> 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'notes'         => 'nullable|string',
            'is_active'     => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $clinic->update($validated);

        return redirect()->route('admin.clinics.index')
            ->with('success', 'Data klinik berhasil diupdate.');
    }

    public function destroy(Clinic $clinic)
    {
        if ($clinic->orders()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus klinik yang memiliki order.');
        }
        $clinic->delete();
        return back()->with('success', 'Klinik berhasil dihapus.');
    }
}
