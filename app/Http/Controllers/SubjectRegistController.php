<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class SubjectRegistController extends Controller
{
     public function index(Request $request)
    {
        $search = $request->input('search');

        $query = DB::table('registration_details as rd')
            ->join('registrations as r', 'rd.regis_id', '=', 'r.regis_id')
            ->join('subjects as s', 'rd.subject_id', '=', 's.subject_id')
            ->select(
                'r.semester',
                's.subject_id',
                's.subject_name',
                DB::raw('COUNT(DISTINCT r.student_id) as total_students'),
                DB::raw('AVG(rd.total_score) as average_score')
            )
            ->groupBy('r.semester', 's.subject_id', 's.subject_name')
            ->orderBy('r.semester', 'asc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('s.subject_name', 'like', "%{$search}%")
                  ->orWhere('s.subject_id', 'like', "%{$search}%");
            });
        }

        $subjects = $query->get();

        return view('registration.subject_regist', compact('subjects', 'search'));
    }
}
