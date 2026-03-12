<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Availability;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function dashboard(Request $request)
    {
        $appointments = Appointment::with(['patient', 'hospital'])
            ->where('doctor_id', $request->user()->id)
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        return view('doctor.dashboard', compact('appointments'));
    }

    public function appointments(Request $request)
    {
        $appointments = Appointment::with(['patient', 'hospital'])
            ->where('doctor_id', $request->user()->id)
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        return view('doctor.appointments', compact('appointments'));
    }

    public function availabilities(Request $request)
    {
        $availabilities = Availability::where('doctor_id', $request->user()->id)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('doctor.availabilities', compact('availabilities'));
    }

    public function storeAvailability(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
        ]);

        Availability::create([
            'doctor_id' => $request->user()->id,
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
        ]);

        return back()->with('status', 'Disponibilité ajoutée.');
    }

    public function deleteAvailability(Request $request, Availability $availability)
    {
        if ($availability->doctor_id !== $request->user()->id) {
            abort(403);
        }

        $availability->delete();

        return back()->with('status', 'Disponibilité supprimée.');
    }
}
