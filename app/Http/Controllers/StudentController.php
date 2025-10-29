<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;


class StudentController extends Controller
{
    public function index(Request $request)  //สร้างฟังก์ชัน index
    {
        //Logic to retrieve and display a list of students
        //return ('Hello from controller'); //ให้แสดงข้อความคำว่า Hello from controller
        //  $students = Student::paginate(10);
        $students = Student::when($request->input('search'), function ($query) use ($request) {
            return $query->where('name', 'like', '%' . $request->input('search') . '%')
                         ->orWhere('email', 'like', '%' . $request->input('search') . '%')
                         ->orWhere('address', 'like', '%' . $request->input('search') . '%')
                         ->orWhere('date_of_birth', 'like', '%' . $request->input('search') . '%')
                         ->orWhere('gender', 'like', '%' . $request->input('search') . '%')
                         ->orWhere('age', 'like', '%' . $request->input('search') . '%')
                         ->orWhere('salary', 'like', '%' . $request->input('search') . '%');
        })->paginate(5); // Fetch all students from the database

        $students->appends($request->all());
        return view('students.index', compact('students'));
    }
    public function aboutUs($id, $name)
    {
        //return ('Showing about US page');
        //return 'ID : '.$id.' Name : '.$name;
        return view('aboutus', compact('id', 'name'));
    }
    public function addData()
    {
        //DB::table('students')->insert([
        //     ['name' => 'John Doe',
        //     'email' => 'john@example.com',
        //     'age' => 20,
        //     'address' => '123 Main St',
        //     'date_of_birth' => '2000-01-01',
        //     'gender' => 'm',
        //     'salary' => 25000
        // ],
        //   ['name' => 'Jane Smith',
        //     'email' => 'jane@example.com',
        //     'age' => 21,
        //     'address' => '456 Elm St',
        //     'date_of_birth' => '1998-05-15',
        //     'gender' => 'f',
        //     'salary' => 30000
        //   ],
        // ]);

        $students = new Student();
        $students->name = 'Jumbo';
        $students->email = 'jumbo@example.com';
        $students->age = 20;
        $students->address = '111 Main St';
        $students->date_of_birth = '2000-01-01';
        $students->gender = 'm';
        $students->salary = 40000;
        $students->save();

        return ('added student successfully');
    }
    public function getData()
    {
        // Logic to retrieve and display all list of students
        // $students = DB::table('students')
            //->first();
            // ->limit(5)
            // ->where('age', '<=', 20)
            // ->where('gender', 'f')
            // ->where('id', 2)
            // ->orWhere('id', 6)
            // ->select('id', 'name', 'email')
            // ->get();
            // $students = Student::all();
            $students = Student::select('id', 'name', 'email')->get();

        return $students;
        //return view('students.index', compact('students'));
    }
    public function updateData()
    {
        // DB::table('students')
        //     ->where('id', 2)
        //     ->update([
        //         'name' => 'John Updated Name',
        //         'email' => 'JohnUpdated@example.com'
        //     ]);
        $student = Student::findOrFail(5);
        $student->name = 'Jumbo Updated Name';
        $student->email = 'JumboUpdated@example.com';
        $student->update();

        return ('update successfully');
    }
    public function deleteData()
    {
        // DB::table('students')
        //     ->where('id', 3)
        //     ->delete();
        $student = Student::findOrFail(12);
        $student->delete();

        return ('delete successfully');
    }
    public function createStudent(Request $request)
    {
        $imagePath = '';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store ('images', 'public');  //Store the image
        }

        $student = new Student();
        $student->name = $request->input('name');
        $student->email = $request->input('email');
        $student->age = $request->input('age');
        $student->address = $request->input('address');
        $student->date_of_birth = $request->input('date_of_birth');
        $student->gender = $request->input('gender');
        $student->salary = $request->input('salary');
        $student->image = $imagePath;   //Save the image path to the database
        $student->password = Hash::make($request->input('password'));
        $student->save();

        return redirect('student')->with('success', 'Student created successfully!');
    }
    public function editStudent($id)
    {
        $student = Student::findOrFail($id);
        return view('students.updateForm', compact('student'));
    }
    public function updateStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->name = $request->input('name');
        $student->email = $request->input('email');
        $student->age = $request->input('age');
        $student->address = $request->input('address');
        $student->date_of_birth = $request->input('date_of_birth');
        $student->gender = $request->input('gender');
        $student->salary = $request->input('salary');
        $student->update();

        return redirect('student')->with('success', 'Student updated successfully!');
    }
    public function deleteStudent($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect('student')->with('success', 'Student delete successfully!');
    }
    public function destroy(Request $request,$id)
    {
        $student = Student::findOrFail($id);

        if($student->image){
            Storage::disk('public')->delete($student->image);
        }
        $student->delete();
        return redirect('student');
    }
    public function getStudent($id)
    {
        $student = Student::where('id', $id)->first();
        return response()->json($student);
    }
}
