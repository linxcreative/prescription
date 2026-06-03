<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Advice;
use App\Models\Diagnosis;
use App\Models\FollowUp;
use App\Models\Investigation;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\PrescriptionTemplate;
use App\Models\Procedure;
use Illuminate\Http\Request;

class PrescriptionApiController extends Controller
{
    public function masters($type)
    {
        $map = [
            'diagnoses' => Diagnosis::class,
            'investigations' => Investigation::class,
            'procedures' => Procedure::class,
            'medicines' => Medicine::class,
            'advices' => Advice::class,
            'follow-ups' => FollowUp::class,
        ];

        if (!isset($map[$type])) {
            return response()->json(['data' => [], 'message' => 'Invalid type'], 400);
        }

        $model = $map[$type];
        $data = $model::where('status', true)->get();

        return response()->json(['data' => $data]);
    }

    public function searchMedicines(Request $request)
    {
        $q = $request->query('q');

        $medicines = Medicine::query()
            ->when($q, fn($query) => $query->search($q))
            ->limit(20)
            ->get(['id', 'brand_name', 'generic_name', 'strength', 'dosage_form']);

        return response()->json(['data' => $medicines]);
    }

    public function showTemplate($id)
    {
        $template = PrescriptionTemplate::with([
            'diagnoses',
            'investigations',
            'procedures',
            'advices',
            'medicines.medicine',
            'followUps',
        ])->findOrFail($id);

        return response()->json(['data' => $template]);
    }

    public function listTemplates(Request $request)
    {
        $query = PrescriptionTemplate::with('doctor')
            ->where('status', true)
            ->where(function ($q) {
                $q->where('doctor_id', auth()->id())
                  ->orWhere('is_global', true);
            });

        if ($request->has('category')) {
            $query->where('template_category', $request->category);
        }

        $templates = $query->orderBy('is_favorite', 'desc')->latest()->get();

        return response()->json(['data' => $templates]);
    }

    public function getPatient($id)
    {
        $patient = Patient::findOrFail($id);

        return response()->json(['data' => $patient]);
    }

    public function suggestMedicines(Request $request)
    {
        $request->validate([
            'symptoms' => 'nullable|string',
            'findings' => 'nullable|string',
            'diagnosis' => 'nullable|string',
        ]);

        return response()->json([
            'data' => [
                'medicines' => [
                    ['generic_name' => 'Ofloxacin', 'brand_name' => 'Oflox', 'strength' => '0.3%', 'dosage_form' => 'Eye Drop', 'frequency' => '6 times/day', 'duration' => '7 days', 'eye' => 'Both'],
                    ['generic_name' => 'Ketorolac Tromethamine', 'brand_name' => 'Ketorol', 'strength' => '0.5%', 'dosage_form' => 'Eye Drop', 'frequency' => '4 times/day', 'duration' => '7 days', 'eye' => 'Both'],
                    ['generic_name' => 'Carboxymethylcellulose', 'brand_name' => 'Refresh Tears', 'strength' => '0.5%', 'dosage_form' => 'Eye Drop', 'frequency' => 'PRN', 'duration' => 'As needed', 'eye' => 'Both'],
                    ['generic_name' => 'Prednisolone Acetate', 'brand_name' => 'Pred Forte', 'strength' => '1%', 'dosage_form' => 'Eye Drop', 'frequency' => '4 times/day', 'duration' => '5 days', 'eye' => 'Both'],
                    ['generic_name' => 'Tobramycin', 'brand_name' => 'Tobrex', 'strength' => '0.3%', 'dosage_form' => 'Eye Ointment', 'frequency' => 'At night', 'duration' => '7 days', 'eye' => 'Both'],
                ],
                'investigations' => [
                    'Visual Acuity (Both Eyes)',
                    'Slit Lamp Examination',
                    'Intraocular Pressure (IOP)',
                    'Fundoscopy',
                    'Refraction Test',
                ],
                'procedures' => [
                    'Eye Irrigation',
                    'Foreign Body Removal',
                ],
                'advice' => '১. চোখে হাত দেওয়া থেকে বিরত থাকুন। ২. ঠান্ডা কমপ্রেস ব্যবহার করুন। ৩. রোদ চশমা ব্যবহার করুন। ৪. কন্টাক্ট লেন্স ব্যবহার করবেন না।',
                'follow_up' => '৭ দিন পর পুনরায় পরীক্ষা করুন। যদি উন্নতি না হয় তবে ৩ দিন পর রিপোর্ট করুন।',
            ],
        ]);
    }

    public function suggestDiagnosis(Request $request)
    {
        $request->validate([
            'symptoms' => 'nullable|string',
            'complaints' => 'nullable|string',
            'findings' => 'nullable|string',
        ]);

        return response()->json([
            'data' => [
                'suggestions' => [
                    [
                        'diagnosis_name' => 'Conjunctivitis (কনজাংটিভাইটিস)',
                        'diagnosis_code' => 'H10.9',
                        'confidence' => 'High',
                    ],
                    [
                        'diagnosis_name' => 'Dry Eye Syndrome (শুষ্ক চোখ)',
                        'diagnosis_code' => 'H04.1',
                        'confidence' => 'Medium',
                    ],
                    [
                        'diagnosis_name' => 'Blepharitis (ব্লিফারাইটিস)',
                        'diagnosis_code' => 'H01.0',
                        'confidence' => 'Low',
                    ],
                    [
                        'diagnosis_name' => 'Refractive Error (প্রতিসারন ত্রুটি)',
                        'diagnosis_code' => 'H52.0',
                        'confidence' => 'Medium',
                    ],
                    [
                        'diagnosis_name' => 'Pterygium (পটেরিজিয়াম)',
                        'diagnosis_code' => 'H11.0',
                        'confidence' => 'Low',
                    ],
                ],
            ],
        ]);
    }

    public function createTemplate(Request $request)
    {
        $request->validate([
            'prescription_data' => 'nullable|array',
        ]);

        return response()->json([
            'data' => [
                'template_name' => 'Generic Conjunctivitis Management',
                'category' => 'Conjunctivitis',
                'description' => 'বিভিন্ন ধরনের কনজাংটিভাইটিস এর চিকিৎসার জন্য তৈরি জেনেরিক টেমপ্লেট। এতে প্রয়োজনীয় ওষুধ, পরীক্ষা এবং পরামর্শ সংযোজন করা হয়েছে।',
                'tags' => ['conjunctivitis', 'eye infection', 'চোখের সংক্রমণ', 'antibiotic', 'steroid'],
            ],
        ]);
    }
}
