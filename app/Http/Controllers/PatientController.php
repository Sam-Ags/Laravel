<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\DoctorProfile;
use App\Models\Hospital;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function dashboard(Request $request)
    {
        $appointments = Appointment::with(['doctor', 'hospital'])
            ->where('patient_id', $request->user()->id)
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        return view('patient.dashboard', compact('appointments'));
    }

    public function hospitals()
    {
        $hospitals = Hospital::orderBy('name')->get();
        return view('patient.hospitals', compact('hospitals'));
    }

    public function doctors(Hospital $hospital)
    {
        $doctors = DoctorProfile::with('user')
            ->where('hospital_id', $hospital->id)
            ->get();

        return view('patient.doctors', compact('hospital', 'doctors'));
    }

    public function createAppointment(Request $request)
    {
        $hospitals = Hospital::orderBy('name')->get();
        $doctors = DoctorProfile::with(['user', 'hospital'])->get();
        return view('patient.appointments-create', compact('hospitals', 'doctors'));
    }

    public function storeAppointment(Request $request)
    {
        $data = $request->validate([
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $doctorProfile = DoctorProfile::where('user_id', $data['doctor_id'])
            ->where('hospital_id', $data['hospital_id'])
            ->first();

        if (!$doctorProfile) {
            return back()->withErrors(['doctor_id' => 'Ce médecin ne correspond pas à cet hôpital.'])->withInput();
        }

        $availability = Availability::where('doctor_id', $data['doctor_id'])
            ->where('date', $data['date'])
            ->where('start_time', '<=', $data['time'])
            ->where('end_time', '>=', $data['time'])
            ->first();

        if (!$availability) {
            return back()->withErrors(['time' => 'Ce créneau n\'est pas disponible.'])->withInput();
        }

        $exists = Appointment::where('doctor_id', $data['doctor_id'])
            ->where('date', $data['date'])
            ->where('time', $data['time'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['time' => 'Ce créneau est déjà réservé.'])->withInput();
        }

        Appointment::create([
            'patient_id' => $request->user()->id,
            'doctor_id' => $data['doctor_id'],
            'hospital_id' => $data['hospital_id'],
            'date' => $data['date'],
            'time' => $data['time'],
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('patient.dashboard')->with('status', 'Rendez-vous créé.');
    }

    public function cancelAppointment(Request $request, Appointment $appointment)
    {
        if ($appointment->patient_id !== $request->user()->id) {
            abort(403);
        }

        $appointment->update(['status' => 'cancelled']);

        return back()->with('status', 'Rendez-vous annulé.');
    }
}
