@extends('layouts.master')

@section('content')

<h2>Edit Student</h2>

<form method="POST" action="index.php?page=update&id={{ $student['id'] }}">
    <input type="text" name="name" value="{{ $student['name'] }}" required>
    <input type="email" name="email" value="{{ $student['email'] }}" required>
    <input type="text" name="course" value="{{ $student['course'] }}" required>
    <button type="submit">Update</button>
</form>

@endsection
