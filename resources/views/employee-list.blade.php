@extends('layouts.app')

@section('title', 'All Employees')

@section('content')

<div class="card shadow p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>All Employees</h4>
        <a href="{{ route('user.create') }}" class="btn btn-success">Add Employee</a>
        <a href="{{ route('logout') }}" class="btn btn-success">Logout</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-primary">
                <tr>
                    <th>#ID</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Role</th>
                    <th>Shift</th>
                    <th>Designation</th>
                    <th>Department</th>
                    <th>Salary Type</th>
                    <th>Salary (₹)</th>
                    <th>Salary Report Frequency</th>
                    <th>Email Notification</th>
                    <th>Allowed Leave</th>
                    <th>Languages</th>
                    <th>Joining Date</th>
                    <!-- <th>Action</th> -->
                </tr>
            </thead>

            <tbody>
                @foreach ($employees as $emp)
                <tr>
                    <td>{{ $emp->emp_id }}</td>

                    {{-- Profile Photo --}}
                    <td class="text-center">
                        @if($emp->other_detail && $emp->other_detail->profile_photo)
                            <img src="{{ asset('storage/' . $emp->other_detail->profile_photo) }}" 
                                 class="rounded-circle" width="40" height="40" alt="Photo">
                        @else
                            <img src="{{ asset('images/default-profile.png') }}" 
                                 class="rounded-circle" width="40" height="40" alt="Photo">
                        @endif
                    </td>

                    <td>{{ $emp->salutation }} {{ $emp->name }}</td>
                    <td>{{ $emp->email }}</td>
                    <td>{{ ucfirst($emp->other_detail->gender ?? 'N/A') }}</td>
                    <td><span class="badge bg-info text-dark">{{ ucfirst($emp->role) }}</span></td>
                    <td>{{ ucfirst($emp->salary_detail->duty_shift ?? 'N/A') }}</td>
                    <td>{{ $emp->salary_detail->designation ?? 'N/A' }}</td>
                    <td>{{ $emp->salary_detail->department ?? 'N/A' }}</td>
                    <td>{{ ucfirst($emp->salary_detail->salary_type ?? 'N/A') }}</td>
                    <td>{{ $emp->salary_detail->monthly_salary ?? 0 }}</td>
                    <td>{{ ucfirst($emp->salary_detail->report_frequency ?? 'N/A') }}</td>
                    <td>{{ $emp->salary_detail->email_notification ? 'Yes' : 'No' }}</td>
                    <td>{{ $emp->salary_detail->allowed_leave ?? 0 }}</td>
                    <td>
                        @if($emp->other_detail && $emp->other_detail->languages)
                            {{ implode(', ', json_decode($emp->other_detail->languages)) }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $emp->other_detail->joining_date ?? 'N/A' }}</td>
                    
                    <!-- <td>
                        <a href="/employee/{{ $emp->id }}/view" class="btn btn-sm btn-secondary">View</a>
                        <a href="/employee/{{ $emp->id }}/edit" class="btn btn-sm btn-primary">Edit</a>

                        <form action="/employee/{{ $emp->id }}/delete" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this employee?')">Delete</button>
                        </form>
                    </td> -->
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection
