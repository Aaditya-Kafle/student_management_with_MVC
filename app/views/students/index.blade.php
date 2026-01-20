@extends('layouts.master')

@section('content')

<h2>Student List</h2>
<a href="index.php?page=create">+ Add Student</a>

@if(isset($_GET['success'])) <div class="success">Student added successfully!</div> @endif
@if(isset($_GET['updated'])) <div class="success">Student updated successfully!</div> @endif
@if(isset($_GET['deleted'])) <div class="success">Student deleted successfully!</div> @endif

<table>
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
</tr>

@foreach($students as $s)
<tr>
    <td>{{ $s['id'] }}</td>
    <td>{{ $s['name'] }}</td>
    <td>{{ $s['email'] }}</td>
    <td>{{ $s['course'] }}</td>
    <td>
        <a href="index.php?page=edit&id={{ $s['id'] }}">Edit</a>
        <a href="index.php?page=delete&id={{ $s['id'] }}">Delete</a>
    </td>
</tr>
@endforeach
</table>

@endsection
