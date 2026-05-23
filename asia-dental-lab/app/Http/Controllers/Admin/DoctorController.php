<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Clinic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('clinic')->withCount('orders');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('clinic_id')) {
            $query->where('clinic_id', $request->clinic_id);
        }

        $doctors = $query->orderBy('name')->paginate(20)->appends($request->query());
        $clinics = Clinic::where('is_active', true)->orderBy('name')->get();

        return view('admin.doctors.index', compact('doctors', 'clinics'));
    }

    public function create()
    {
        $clinics = Clinic::where('is_active', true)->orderBy('name')->get();
        return view('admin.doctors.create', compact('clinics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'           => 'required|string|max:20|unique:doctors',
            'name'           => 'required|string|max:255',
            'clinic_id'      => 'required|exists:clinics,id',
            'specialization' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:255',
            'notes'          => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        Doctor::create($validated);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor)
    {
        $clinics = Clinic::where('is_active', true)->orderBy('name')->get();
        return view('admin.doctors.edit', compact('doctor', 'clinics'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'code'           => ['required', 'string', 'max:20', Rule::unique('doctors')->ignore($doctor->id)],
            'name'           => 'required|string|max:255',
            'clinic_id'      => 'required|exists:clinics,id',
            'specialization' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:255',
            'notes'          => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $doctor->update($validated);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Data dokter berhasil diupdate.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->orders()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus dokter yang memiliki order.');
        }
        $doctor->delete();
        return back()->with('success', 'Dokter berhasil dihapus.');
    }
}
