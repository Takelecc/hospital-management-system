<?php   

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    public function index()
    {
        return Patient::all();
    }

    public function store(Request $request)
    {
        $patient = Patient::create($request->all());
        return response()->json($patient);
    }

    public function show($id)
    {
        return Patient::find($id);
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::find($id);
        $patient->update($request->all());
        return $patient;
    }

    public function destroy($id)
    {
        Patient::destroy($id);
        return response()->json(['message'=>'Deleted']);
    }
}
