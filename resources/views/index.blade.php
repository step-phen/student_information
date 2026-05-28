@extends('layouts.master')
@section('content')
    <h1>Input Student Info.</h1>
    <form action="{{ route('student_info.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <br>
        <div>
            <label for="image">Student ID:</label>
            <input type="file" id="image" name="image" required>
        </div>
        <br>
        <div>
            <label for="birthday">Birthday:</label>
            <input type="date" id="birthday" name="birthday" required>
        </div>
        <br>
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <br>
        <button type="submit">Submit</button>
    </form>
    <h1>Student Information</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Name</th>
                <th>Student ID</th>
                <th>Birthday</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($student_info as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td align="center"><img src="{{ asset('image/' . $student->student_id) }}" alt="Student ID" width="50" height="50" style="object-fit:cover;"></td>
                    <td>{{ $student->birthday }}</td>
                    <td>{{ $student->email }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
