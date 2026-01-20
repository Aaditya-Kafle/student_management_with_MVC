@extends('layouts.master')

@section('content')

<h2>Add Student</h2>

<form method="POST" action="index.php?page=store">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="course" placeholder="Course" required>
    <button type="submit">Save</button>
</form>

@endsection
