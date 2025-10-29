@extends('layouts.app')
@section('head')
    <title>Loan</title>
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

@section('content')
<section>
    <h2>รายการข้อมูลการกู้</h2>

    <div class="search">
        <form action="{{ URL('loan') }}" method="GET">
            <div class="search">
                @csrf
                <input type="text" name="search" id="search" placeholder="กรอกข้อความเพื่อค้นหา"
                    value="{{ request('search') }}">
                <button type="submit" class="searchButton">ค้นหา</button>
                <a href="{{ URL('loan/add') }}" class="editButton">เพิ่มข้อมูลการกู้</a>
            </div>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>หมายเลขสมาชิก</th>
                <th>ชื่อสมาชิก</th>
                <th>ชื่อประเภทการกู้</th>
                <th>เลขที่ใบสัญญา</th>
                <th>วันที่กู้</th>
                <th>จำนวนเงินที่กู้</th>
                <th>การจัดการ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $loan)
            <tr>
                {{-- ใช้ชื่อคีย์จริงใน database --}}
                <td>{{ $loan->member->member_id }}</td>
                <td>{{ $loan->member->member_name }}</td>
                <td>{{ $loan->loanType->loan_type_name }}</td>
                <td>{{ $loan->contract_number }}</td>
                <td>{{ $loan->loan_date }}</td>
                <td>{{ number_format($loan->amount, 2) }}</td>
                <td style="display: flex; gap: 5px;">
                    {{-- แก้ไขใช้ loan_id แทน id --}}
                    <a href="{{ URL('loan/edit', $loan->loan_id) }}" class="editButton">แก้ไข</a>
                    {{-- 
                    <a href="{{ URL('loan/delete', $loan->loan_id) }}" 
                       class="deleteButton" 
                       onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?')">
                       ลบ
                    </a> 
                    --}}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Pagination ถ้ามี --}}
    {{-- 
    <div class="paginationDiv">
        {{ $loans->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div> 
    --}}
</section>
@endsection
