<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    // GET ALL
    public function index()
    {
        return Appointment::with(['patient','doctor'])->latest()->get();
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required',
            'doctor_id' => 'required',
            'date' => 'required',
            'time' => 'required'
        ]);

        return Appointment::create($request->all());
    }

    // DELETE
    public function destroy($id)
    {
        Appointment::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}