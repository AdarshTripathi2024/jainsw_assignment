@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
{{-- Success Message --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Error Message --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Validation Errors --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Add Employees</h4>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-success">Employee List</a>
        <a href="{{ route('logout') }}" class="btn btn-success">Logout</a>
    </div>

    <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">

            <!-- Dynamic ID -->
            <div class="col-md-3">
                <label>Employee ID</label>
                <input type="text" class="form-control" name="emp_id" value="{{$EmpId}}" readonly>
            </div>

            <!-- Salutation -->
            <div class="col-md-2">
                <label>Salutation</label>
                <select name="salutation" class="form-select">
                    <option>Mr.</option>
                    <option>Mrs.</option>
                    <option>Miss</option>
                    <option>Dr.</option>
                </select>
                    @error('salulation')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Name -->
            <div class="col-md-4">
                <label>Full Name</label>
                <input type="text" class="form-control" name="name" required>
                    @error('name')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Gender -->
            <div class="col-md-3">
                <label>Gender</label>
                <select name="gender" class="form-select">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
                    @error('gender')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Email -->
            <div class="col-md-4">
                <label>Email</label>
                <input type="email" class="form-control" name="email" required>
                    @error('email')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Password -->
            <div class="col-md-4">
                <label>Password</label>
                <input type="password" class="form-control" name="password" required>
                    @error('password')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- DOB -->
            <div class="col-md-4">
                <label>Date of Birth</label>
                <input type="date" class="form-control" name="dob">
                    @error('dob')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Joining Date -->
            <div class="col-md-4">
                <label>Joining Date</label>
                <input type="date" class="form-control" name="joining_date">
                    @error('joining_date')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Languages -->
            <div class="col-md-4">
                <label>Languages Known</label>
                <select name="language[]" class="form-select" multiple>
                    <option>English</option>
                    <option>Hindi</option>
                    <option>Marathi</option>
                    <option>Bengali</option>
                </select>
                    @error('language')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- User Role -->
            <div class="col-md-4">
                <label>User Role</label>
                <select name="role" class="form-select">
                    <option value="intern">Intern</option>
                    <option value="employee">Employee</option>
                    <option value="admin">Admin</option>
                </select>
                    @error('role')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- About -->
            <div class="col-md-12">
                <label>About</label>
                <textarea class="form-control" name="about" rows="2"></textarea>
                    @error('about')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Address -->
            <div class="col-md-12">
                <label>Address</label>
                <textarea class="form-control" name="address" rows="2"></textarea>
                    @error('address')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!--  Profile Picture -->
            <div class="col-md-4">
                <label>Profile Picture</label>
                
                <div class="border rounded p-2 bg-light text-center" 
                     style="height: 160px; display:flex; align-items:center; justify-content:center;">
                    <input type="file" name="profile_photo" 
                           class="form-control" 
                           accept="image/*"
                           style="background:white;">
                </div>
                    @error('profile_photo')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Designation -->
            <div class="col-md-4">
                <label>Designation</label>
                <select name="designation" class="form-select">
                    <option>Laravel Developer</option>
                    <option>UI UX Designer</option>
                    <option>Video Editor</option>
                    <option>Marketing Head</option>
                    <option>Project Manager</option>
                </select>
                    @error('designation')
        <span class="text-danger small">{{ $message }}</span>
    @enderror            
            </div>

            <!-- Department -->
            <div class="col-md-4">
                <label>Department</label>
                <select name="department" class="form-select">
                    <option>IT</option>
                    <option>HR</option>
                    <option>Finance</option>
                    <option>Marketing</option>
                    <option>Operations</option>
                </select>
                    @error('department')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Allowed Leave Per Month -->
            <div class="col-md-4">
                <label>Allowed Leave Per Month</label>
                <input type="number" class="form-control" name="allowed_leave" min="0" max="30" value="2">
                    @error('allowed_leave')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Salary Report Frequency -->
            <div class="col-md-4">
                <label>Salary Report Frequency</label>
                <select name="salary_frequency" class="form-select">
                    <option value="monthly">Monthly</option>
                    <option value="weekly">Weekly</option>
                    <option value="daily">Daily</option>
                </select>
                    @error('salary_frequency')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Salary Type -->
            <div class="col-md-4">
                <label>Salary Type</label>
                <select name="salary_type" class="form-select">
                    <option value="fixed">Fixed</option>
                    <option value="timebased">Time Based</option>
                </select>
                    @error('salary_type')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Salary -->
            <div class="col-md-4">
                <label>Per Month Salary</label>
                <input type="number" class="form-control" name="salary" placeholder="₹">
                    @error('salary')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Email Notification -->
            <div class="col-md-4">
                <label>Email Notification</label><br>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" name="email_notification" value="yes">
                    <label class="form-check-label">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" name="email_notication" value="no" checked>
                    <label class="form-check-label">No</label>
                </div>
                    @error('email_notification')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Employment Type -->
            <div class="col-md-4">
                <label>Employment Type</label>
                <select name="employment_type" class="form-select">
                    <option>Full Time</option>
                    <option>Part Time</option>
                    <option>Contract</option>
                </select>
                    @error('employment_type')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <!-- Duty Shift -->
            <div class="col-md-4">
                <label>Duty Shift</label>
                <select name="shift" class="form-select">
                    <option value="general">General</option>
                    <option value="night">Night Shift</option>
                </select>
                    @error('shift')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
            </div>

            <div class="col-md-4">
                <label>Report To </label>
                <select name="report_to" class="form-select">
                    
                    @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
                    @error('report_to')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
        </div>

        <!-- Submit + RESET BUTTON -->
        <div class="mt-4">
            <button class="btn btn-primary px-4">Save Employee</button>
            <button type="reset" class="btn btn-secondary px-4 ms-2">Reset</button>
        </div>

    </form>
</div>
@endsection
