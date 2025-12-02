@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

<h2 class="page-title">Dashboard Overview</h2>

<div class="card">
    <h3>Upload Trends</h3>
    <img src="{{ asset('images/admin/upload-trends.png') }}" class="chart" alt="Upload Chart">
</div>

<div class="card">
    <h3>Most Popular Departments</h3>
    <img src="{{ asset('images/admin/dept-chart.png') }}" class="chart" alt="Department Chart">
</div>

<div class="stats-row">
    <div class="stat-box">Total Notes<br><span>1023</span></div>
    <div class="stat-box">Active Users<br><span>402</span></div>
    <div class="stat-box">Notes This Week<br><span>59</span></div>
    <div class="stat-box">Top Department<br><span>CCIS</span></div>
</div>

@endsection
