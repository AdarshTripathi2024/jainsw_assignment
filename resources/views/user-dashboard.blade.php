@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="container my-5">

<div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Employee Dahsboard</h4>
        <a href="{{ route('logout') }}" class="btn btn-success">Logout</a>
    </div>
    {{-- Welcome --}}
    <div class="mb-4">

        <h1>Welcome, {{ $user->name }}!</h1>
        <p class="text-muted">Role: {{ ucfirst($user->role) }}</p>
    </div>

    <div class="row g-4">

        {{-- Profile & Other Details --}}
        <div class="col-md-4">
            <div class="card shadow-sm p-3 text-center">
                <div class="mb-3">
                    @if($user->other_detail && $user->other_detail->profile_photo)
                        <img src="{{ asset('storage/' . $user->other_detail->profile_photo) }}" 
                             class="rounded-circle img-fluid" 
                             alt="Profile Photo" style="width:150px; height:150px; object-fit:cover;">
                    @else
                        <img src="{{ asset('images/default-profile.png') }}" 
                             class="rounded-circle img-fluid" 
                             alt="Profile Photo" style="width:150px; height:150px; object-fit:cover;">
                    @endif
                </div>
                <h5>{{ $user->name }}</h5>
                <p class="mb-1"><strong>Gender:</strong> {{ $user->other_detail->gender ?? 'N/A' }}</p>
                <p class="mb-1"><strong>DOB:</strong> {{ $user->other_detail->dob ?? 'N/A' }}</p>
                <p class="mb-1"><strong>Joining Date:</strong> {{ $user->other_detail->joining_date ?? 'N/A' }}</p>
                <p class="mb-1"><strong>Languages:</strong> 
                    {{ $user->other_detail->languages ? implode(', ', json_decode($user->other_detail->languages)) : 'N/A' }}
                </p>
                <p class="mb-1"><strong>About:</strong> {{ $user->other_detail->about ?? 'N/A' }}</p>
                <p class="mb-1"><strong>Address:</strong> {{ $user->other_detail->address ?? 'N/A' }}</p>
            </div>
        </div>

        {{-- Salary Details --}}
        <div class="col-md-8">
            <div class="card shadow-sm p-3">
                <h4 class="mb-3">Salary Details</h4>
                @if($user->salary_detail)
                    <div class="row">
                        <div class="col-md-6 mb-2"><strong>Designation:</strong> {{ $user->salary_detail->designation ?? 'N/A' }}</div>
                        <div class="col-md-6 mb-2"><strong>Department:</strong> {{ $user->salary_detail->department ?? 'N/A' }}</div>
                        <div class="col-md-6 mb-2"><strong>Salary Type:</strong> {{ ucfirst($user->salary_detail->salary_type) ?? 'N/A' }}</div>
                        <div class="col-md-6 mb-2"><strong>Per Month Salary:</strong> ₹{{ $user->salary_detail->monthly_salary ?? '0' }}</div>
                        <div class="col-md-6 mb-2"><strong>Salary Report Frequency:</strong> {{ ucfirst($user->salary_detail->report_frequency) ?? 'N/A' }}</div>
                        <div class="col-md-6 mb-2"><strong>Email Notification:</strong> {{ $user->salary_detail->email_notification ? 'Yes' : 'No' }}</div>
                        <div class="col-md-6 mb-2"><strong>Employment Type:</strong> {{ $user->salary_detail->employment_type ?? 'N/A' }}</div>
                        <div class="col-md-6 mb-2"><strong>Duty Shift:</strong> {{ ucfirst($user->salary_detail->duty_shift) ?? 'N/A' }}</div>
                        <div class="col-md-6 mb-2"><strong>Allowed Leave / Month:</strong> {{ $user->salary_detail->allowed_leave ?? 0 }}</div>
                        <div class="col-md-6 mb-2"><strong>Report To:</strong> {{ $user->salary_detail->report_to ? App\Models\User::find($user->salary_detail->report_to)->name : 'N/A' }}</div>
                    </div>
                @else
                    <p>No salary details found.</p>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection
