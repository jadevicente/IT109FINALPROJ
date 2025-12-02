@extends('admin.layout')

@section('title', 'Analytics')

@section('content')

<h2 class="page-title">Analytics</h2>

<div class="card">
    <h3>Weekly Uploads</h3>
    <img src="{{ asset('images/admin/uploads-bar.png') }}" class="chart">
</div>

<div class="card">
    <h3>Active Users by Department</h3>
    <img src="{{ asset('images/admin/users-chart.png') }}" class="chart">
</div>

<div class="card">
    <h3>Most Engaged Subject</h3>
    <img src="{{ asset('images/admin/engagement-chart.png') }}" class="chart">
</div>

@endsection
