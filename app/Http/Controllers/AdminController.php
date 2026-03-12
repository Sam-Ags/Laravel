<?php

namespace App\Http\Controllers;

use App\Models\DoctorProfile;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'hospitals' => Hospital::count(),
            'doctors' => User::where('role', 'doctor')->count(),
            'patients' => User::where('role', 'patient')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function hospitals()
    {
        $hospitals = Hospital::orderBy('name')->get();
        return view('admin.hospitals', compact('hospitals'));
    }

    public function storeHospital(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        Hospital::create($data);

        return back()->with('status', 'Hôpital ajouté.');
    }

    public function deleteHospital(Hospital $hospital)
    {
        $hospital->delete();
        return back()->with('status', 'Hôpital supprimé.');
    }

    public function doctors()
    {
        $hospitals = Hospital::orderBy('name')->get();
        $doctors = DoctorProfile::with(['user', 'hospital'])
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.doctors', compact('doctors', 'hospitals'));
    }

    public function storeDoctor(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6'],
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'specialty' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'doctor',
        ]);

        DoctorProfile::create([
            'user_id' => $user->id,
            'hospital_id' => $data['hospital_id'],
            'specialty' => $data['specialty'] ?? null,
        ]);

        return back()->with('status', 'Médecin ajouté.');
    }

    public function users()
    {
        $users = User::orderBy('name')->get();
        return view('admin.users', compact('users'));
    }
}
