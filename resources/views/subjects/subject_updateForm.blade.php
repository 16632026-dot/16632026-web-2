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
{{-- @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}

<section class="container">
    <div class="card shadow-lg">
        <div class="card-header">
            <h3>Edit Subject</h3>
        </div>
        <div class="card-body">
            <form action="{{ url('subject/update/'.$subject->subject_id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="subject_id" class="form-label">Subject ID</label>
                    <input type="text" class="form-control" id="subject_id" name="subject_id"
                        value="{{ $subject->subject_id }}" readonly>
                </div>

                <div class="mb-3">
                    <label for="subject_name" class="form-label">Subject Name</label>
                    <input type="text" class="form-control" id="subject_name" name="subject_name"
                        value="{{ $subject->subject_name }}" required>
                </div>

                <div class="form-group">
                    <label for="credit" class="form-label">Credit</label>
                    <input type="number" class="form-control" id="credit" name="credit"
                        value="{{ $subject->credit }}" required>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Update</button>
                <a href="{{ url('/subject') }}" class="btn btn-secondary mt-3">Back</a>
            </form>
        </div>
    </div>
</section>

@endsection