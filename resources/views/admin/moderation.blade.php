@extends('admin.layout')

@section('title', 'Content Moderation')

@section('content')

<h2 class="page-title">Content Moderation</h2>

<div class="moderation-bar">
    <input type="text" placeholder="Search notes">
    <select>
        <option>All Departments</option>
    </select>
</div>

<table class="moderation-table">
    <thead>
        <tr>
            <th>Title</th>
            <th>Uploader</th>
            <th>Course Code</th>
            <th>Department</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>General Zoology</td>
            <td>Sydney Climaco</td>
            <td>BIO 120</td>
            <td>COFES</td>
            <td>07-17-2025</td>
            <td>🗑️ ✏️</td>
        </tr>
        <!-- Insert real data here -->
    </tbody>
</table>

@endsection
