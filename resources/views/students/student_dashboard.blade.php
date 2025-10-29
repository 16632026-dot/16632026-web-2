@extends('layouts.app')
@section('head')
    <title>Students</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;

        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #9ebcf2;
            color: white;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        h2 {
            color: #2a14f0;
            text-align: center;
        }
        .search{
            width: 100%;

            justify-content: center;
            margin-bottom: 20px;
        }
        .search input{
            padding: 10px;
            width: 50%;
            margin-right: 10px;
            }

        .search button{
            background-color: #249328; /* Green */
            color: white;
            padding: 5px 5px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            border-radius: 5px;
        }
        .search button:hover {
            background-color: #579e5b;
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
            background-color: #90d393; /* Green */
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
        .addStudentButton {
            width: auto;
            padding: 15px;
            border-radius: 5px;
            background-color: #2a14f0;
            color: white;
            margin: 10px 0;
         }
        .addStudentButton:hover {
            background-color: #5e87f0; /* Lighter Blue */
            color:
        }

        form {
            margin: 0 auto;
            max-width: 100%;
            text-align: center;
        }

    </style>
@endsection

@php
    $gradePoints = [
        'A' => 4.0,
        'B+' => 3.5,
        'B' => 3.0,
        'C+' => 2.5,
        'C' => 2.0,
        'D+' => 1.5,
        'D' => 1.0,
        'F' => 0.0,

    ];

    $totalPoints = 0;
    $count = 0;
    $total = 0;
    $total_credit = 0;
@endphp

@section('content')
    <section>
        <div>
            <form method="POST" action="{{  URL('student_auth/logout') }}" >
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
            </form>

            <h3>WElcome, {{ $student->name }}</h3>
            <p>Email:{{ $student->email }}</p>

            <h4>Your Registered Subjects</h4>
            
            @forelse($registrations as $regis)
                <h5>Semester:{{ $regis->semester }}</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr class="table-info">
                            <th>Subject ID</th>
                            <th>Subject Name</th>
                            <th>Midterm</th>
                            <th>Final</th>
                            <th>Total</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($regis->details as $detail)

                        @php
                            $grade = strtoupper($detail->grade ?? '');
                            if(isset($gradePoints[$grade])) {
                                $totalPoints += $gradePoints[$grade];
                                $count++;
                            }
                        @endphp
                            <tr>
                                <td>{{ $detail->subject->subject_id ?? '-' }}</td>
                                <td>{{ $detail->subject->subject_name ?? '-' }}</td>
                                <td>{{ $detail->midterm_score }}</td>
                                <td>{{ $detail->final_score }}</td>
                                <td>{{ $detail->total_score }}</td>
                                <td>{{ $detail->grade }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No subjects</td>
                            </tr>
                @endforeach
            </tbody>
        </table>

        @if($count > 0)
        @php
            $total += $totalPoints;
            $total_credit +=$count
        @endphp
            <h4>GPA: {{ number_format($totalPoints / $count.\, 2) }}</h4>
        @else
            <h4>GPA: N/A</h4>
        @endif
    @empty
        <p>You have not registered for any subjects yet.</p>
    @endforelse


</div>
<h4>Cumulative Grade Point Average (CGPA): {{ number_format($total / $total_credit, 2) }}</h4>
    </section>
@endsection