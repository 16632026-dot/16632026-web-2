@extends('layouts.app')
@section('head')
    <title>Edit Subjects</title>
@endsection
@section('styles')
    <style>
        body {
            font-family: 'Figtree', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;

        }
        nav {
            background-color: #9ebcf2;
            padding: 10px;
        }
        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            background-color: #9ebcf2;
            overflow: hidden;
            display: flex;
            justify-content: center;
        }
        nav ul li {
            display: inline;
            margin-right: 20px;
            padding: 14px 20px;

        }
        nav ul li a {
            color: rgb(13, 54, 157);
            text-decoration: none;
            font-weight: bold;
            text-align: center;
        }
        .container{
            display: flex;
            flex:1;

        }
        .sidebar {
            width: 150px;
            background-color: #f4f4f4;
            padding: 15px;
        }
        .main-content {
            flex: 1;
            padding: 20px;
        }
        footer {
            background-color: #9ebcf2;
            color: white;
            text-align: center;
            padding: 10px;
            position: relative;
            bottom: 0;
            width: 100%;
        }
        .card {
            width: 100%;
            margin: 20px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #779fe9;
            color: white;
            padding: 10px;
            border-radius: 20px;
        }
        .card-body {
            padding: 30px;
            border-radius: 10px;
        }
        .form-label {
            font-weight: bold;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-check {
            margin-bottom: 10px;
        }
        .form-check-input {
            margin-right: 5px;
        }
        .form-check-label {
            margin-right: 15px;
        }
        .btn {
            background-color: #2a14f0;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #5e87f0;
        }
        .addStudentButton {
            background-color: #2a14f0; /* Blue */
            color: white;
            padding: 10px 15px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            border-radius: 5px;
            margin: 10px 0;
        }
        .addStudentButton:hover {
            background-color: #5e87f0; /* Lighter Blue */
        }

        h3 {
            color: #2a14f0;
            text-align: center;
        }
        .search{
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .search input{
            padding: 10px;
            width: 70%;
            margin-right: 10px;
            }

        .search button{
            padding: 10px;

            border-radius: 5px;
            background-color: #2a14f0;
            color: white;
        }
        .search button:hover {
            background-color: #5e87f0;
        }

        .editButton {
            background-color: #249328; /* Green */
            color: white;
            padding: 5px 5px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            border-radius: 5px;
        }
        .editButton:hover {
            background-color: #579e5b; /* Green */
        }
        .deleteButton {
            background-color: #cc2115; /* Red */
            color: white;
            padding: 5px 5px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            border-radius: 5px;
        }
        .deleteButton:hover {
            background-color: #ed6060; /* Dark Red */
            color: black
        }

    </style>
@endsection
@section('content')
<section class="container">
    <div class="card shadow-lg">
        <div class="card-header">
            <h3>Edit Registration</h3>
        </div>
        <div class="card-body">
            <form action="{{ url('regist/update/' . $registration->regis_id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="student_id" class="form-label">Student ID</label>
                    <input type="text" class="form-control" name="student_id" 
                           value="{{ $registration->student_id }}" readonly>
                </div>
                <div class="mb-3">
                    <label for="student_name" class="form-label">Student Name</label>
                    <input type="text" class="form-control" 
                           value="{{ $registration->student->student_name ?? '-' }}" readonly>
                </div>
                <div class="mb-3">
                    <label for="regis_date" class="form-label">Registration Date</label>
                    <input type="date" class="form-control" name="regis_date" 
                           value="{{ $registration->regis_date }}">
                </div>
                <div class="mb-3">
                    <label for="semester" class="form-label">Semester</label>
                    <input type="text" class="form-control" name="semester" 
                           value="{{ $registration->semester }}">
                </div>

                <h4>Subjects</h4>
                <div id="subject-wrapper">
                    @foreach ($registration->details as $index => $detail)
                        <div class="subject-row mb-2">
                            <input type="text" name="details[{{ $index }}][subject_id]" 
                                   value="{{ $detail->subject_id }}" class="form-control mb-1">
                            <input type="text" value="{{ $detail->subject->subject_name ?? '-' }}" 
                                   class="form-control mb-1" readonly>
                            <input type="number" name="details[{{ $index }}][midterm_score]" 
                                   value="{{ $detail->midterm_score }}" class="form-control mb-1" placeholder="Midterm">
                            <input type="number" name="details[{{ $index }}][final_score]" 
                                   value="{{ $detail->final_score }}" class="form-control mb-1" placeholder="Final">
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="btn btn-primary mt-3">Update</button>
            </form>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let rowIndex = {{ count($registration->details ?? []) }};
$('#add-row').on('click', function() {
    let wrapper = $('#subject-wrapper');
    let newRow = `
        <div class="subject-row mb-2">
            <input type="text" class="form-control subject-id"
                   name="details[${rowIndex}][subject_id]"
                   placeholder="Subject ID" required>

            <input type="text" class="form-control subject-name"
                   name="details[${rowIndex}][subject_name]"
                   placeholder="Subject Name" readonly>

            <input type="number" class="form-control"
                   name="details[${rowIndex}][midterm_score]"
                   placeholder="Midterm">

            <input type="number" class="form-control"
                   name="details[${rowIndex}][final_score]"
                   placeholder="Final">
        </div>`;
    wrapper.append(newRow);
    rowIndex++;
});
</script>

<script>
$(document).ready(function(){
    // 🔹 Auto lookup subject name by ID
    $(document).on('change', '.subject-id', function(){
        let subjectId = $(this).val();
        let subjectNameInput = $(this).closest('.subject-row').find('.subject-name');
        if(subjectId){
            $.get('/subjects/' + subjectId, function(data){
                if(data){
                    subjectNameInput.val(data.subject_name);
                }else{
                    subjectNameInput.val('Not found');
                }
            });
        }
    });
});
</script>
@endsection