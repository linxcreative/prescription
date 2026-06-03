<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientApiController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->query('q');

        $patients = Patient::query()
            ->when($q, function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('mobile', 'like', "%{$q}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'mobile', 'age', 'gender', 'address', 'blood_group']);

        return response()->json(['data' => $patients]);
    }
}
