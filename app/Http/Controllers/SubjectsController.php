<?php

namespace App\Http\Controllers;

use App\Models\Subjects;
use Illuminate\Http\Request;

class SubjectsController extends Controller
{
    public function index()
    {
        // $subjects = Subjects::paginated(5);
$subjects = Subjects::all();
        return view('subjects.subject_index', compact('subjects'));
    }
    public function createSubject(Request $request)
    {
        $subject = new Subjects();
        $subject->subject_id = $request->input('subject_id');
        $subject->subject_name = $request->input('subject_name');
        $subject->credit = $request->input('credit');
        $subject->save();

        return redirect('subject')->with('success', 'Subject created successfully!');
    }
    public function editSubject($id)
    {
        $subject = Subjects::find($id);

        if (!$subject) {
            return redirect('/subject')->with('error', 'ไม่พบข้อมูลวิชา');
        }

        return view('subjects.subject_updateForm', compact('subject'));
    }
    public function updateSubject(Request $request, $id)
    {
        $request->validate([
            'subject_name' => 'required|string|max:255',
            'credit' => 'required|integer|min:1',
        ]);

        $subject = Subjects::find($id);

        if (!$subject) {
            return redirect('/subject')->with('error', 'ไม่พบข้อมูลวิชา');
        }

        $subject->subject_name = $request->subject_name;
        $subject->credit = $request->credit;
        $subject->save();

        return redirect('/subject')->with('success', 'อัปเดตข้อมูลวิชาเรียบร้อยแล้ว');
    }
    public function deleteSubject($id)
    {
        $subject = Subjects::findOrFail($id); // ใช้ได้แน่ เพราะ primaryKey = subject_id แล้ว
        $subject->delete();

        return redirect('subject')->with('success', 'Subject deleted successfully!');
    }




    public function getSubject($id)
    {
        $subject = Subjects::where('subject_id', $id)->first();
        //or use subject_id if that's your PK
        return response()->json($subject);
    }
}
