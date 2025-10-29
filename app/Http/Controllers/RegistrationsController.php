<?php

namespace App\Http\Controllers;
use App\Models\RegistrationDetail;
use App\Models\Subject;
use App\Models\Registrations;
use Illuminate\Http\Request;

class RegistrationsController extends Controller
{
    public function store(Request $request)
    {

        $validated = $request->validate([
        	'student_id' => 'required|integer',
        	'regis_date' => 'required|date',
        	'semester'   => 'required|string',
        	'details.*.subject_id' => 'required|integer',
        	'details.*.midterm_score' => 'nullable|numeric',
        	'details.*.final_score'   => 'nullable|numeric',
        	'details.*.total_score'   => 'nullable|numeric',
        	'details.*.grade'         => 'nullable|string|max:2',
   	 ]);


    // create main registration
    $registration = Registrations::create([
        'student_id' => $validated['student_id'],
        'regis_date' => $validated['regis_date'],
        'semester'   => $validated['semester'],
    ]);

    // create details with calculated total_score
    foreach ($validated['details'] as $detail) {
        $midterm = $detail['midterm_score'] ?? 0;
        $final   = $detail['final_score'] ?? 0;
        $total   = $midterm + $final;
    
    	if ($total >= 80) {   	$grade = 'A';
    	} elseif ($total >= 70) {     	$grade = 'B';
    	} elseif ($total >= 60) {      	$grade = 'C';
    	} elseif ($total >= 50) {           $grade = 'D';
    	} else {        $grade = 'F';    }

        $registration->details()->create([
            'subject_id'    => $detail['subject_id'],
            'midterm_score' => $midterm,
            'final_score'   => $final,
            'total_score'   => $total,
            'grade'         => $grade,
        ]);
    }
     return redirect('regist')->with('success', 'Registration created successfully!');

    }
    // public function index(Request $request)
    // {
    //     $search = $request->input('search');

    //     $registrations = \App\Models\RegistrationDetail::with(['registration.student', 'subject'])
    //         ->when($search, function ($query, $search) {
    //         return $query->whereHas('registration.student', function ($q) use ($search) {
    //             $q->where('student_name', 'like', "%{$search}%");
    //         })->orWhereHas('subject', function ($q) use ($search) {
    //             $q->where('subject_name', 'like', "%{$search}%");
    //         });
    //         })
    //         ->get();

    //     return view('registration.registration_index', compact('registrations', 'search'));
    // }

    public function index(Request $request)
{
    $search = $request->get('search');
    
    $registrations = \App\Models\RegistrationDetail::with([
        'registration.student', // โหลด student ผ่าน registration
        'subject'
    ])
    ->when($search, function ($query, $search) {
        $query->whereHas('registration.student', function ($q) use ($search) {
            $q->where('student_name', 'like', "%{$search}%");
        });
    })
    ->get();

    return view('registration.registration_index', compact('registrations'));
}
public function edit($id)
{
    // ดึงข้อมูล registration หลักพร้อมรายละเอียด
    $registration = Registrations::with(['details.subject', 'student'])->findOrFail($id);
    return view('registration.registration_updateForm', compact('registration'));
}
public function destroy($id)
{
    $detail = RegistrationDetail::findOrFail($id);
    $detail->delete();

    return redirect()->back()->with('success', 'Record deleted successfully!');
}


public function update(Request $request, $id)
{
    $validated = $request->validate([
        'regis_date' => 'required|date',
        'semester' => 'required|string',
        'details.*.subject_id' => 'required|integer',
        'details.*.midterm_score' => 'nullable|numeric',
        'details.*.final_score' => 'nullable|numeric',
    ]);

    $registration = Registrations::findOrFail($id);
    $registration->update([
        'regis_date' => $validated['regis_date'],
        'semester' => $validated['semester'],
    ]);

    // ลบข้อมูลเก่าใน registration_details ก่อนเพิ่มใหม่
    $registration->details()->delete();

    foreach ($request->details as $detail) {
        $midterm = $detail['midterm_score'] ?? 0;
        $final   = $detail['final_score'] ?? 0;
        $total   = $midterm + $final;

        if ($total >= 80) $grade = 'A';
        elseif ($total >= 70) $grade = 'B';
        elseif ($total >= 60) $grade = 'C';
        elseif ($total >= 50) $grade = 'D';
        else $grade = 'F';

        $registration->details()->create([
            'subject_id' => $detail['subject_id'],
            'midterm_score' => $midterm,
            'final_score' => $final,
            'total_score' => $total,
            'grade' => $grade,
        ]);
    }

    return redirect('regist')->with('success', 'Registration updated successfully!');
}
}

