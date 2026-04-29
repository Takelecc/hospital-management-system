<?php

namespace App\Http\Controllers\Api;



use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    public function index()
    {
        return Doctor::all();
    }

    public function store(Request $request)
    {
        $doctor = Doctor::create($request->all());
        return response()->json($doctor);
    }

    public function show($id)
    {
        return Doctor::find($id);
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::find($id);
        $doctor->update($request->all());
        return $doctor;
    }

    public function destroy($id)
    {
        Doctor::destroy($id);
        return response()->json(['message'=>'Doctor Deleted']);
    }
}

