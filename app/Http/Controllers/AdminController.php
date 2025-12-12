<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\OtherDetail;
use App\Models\SalaryDetail;
use App\Models\User;

class AdminController extends Controller
{
    //

    public function dashboard()
    {
        $employees = User::whereIn('role',['intern','employee'])->get();
        return view('employee-list',compact('employees'));
    }

    public function user_dashboard()
    {
        $user = User::with(['salary_detail','other_detail'])->where('id',auth()->user()->id)->first();
        return view('user-dashboard',compact('user'));
    }

    public function create_user()
    {
        $emp_count = User::count();
        $next_no = $emp_count + 1;
        $EmpId = 'EMP' . str_pad($next_no, 4, '0', STR_PAD_LEFT);
        $users = User::whereIn('role', ['employee', 'admin'])->get();
        return view('add-user',compact('users','EmpId'));
    }

    public function store_user(Request $request)
    {
    $request->validate([
        'name'      => 'required|string|max:255',
        'email'     => 'required|email|unique:users,email',
        'password'  => 'required|min:4',
        'role'      => 'required',
    ]);


    DB::beginTransaction(); 

    try {
        $user = User::create([
            'emp_id'     => $request->emp_id,
            'salutation' => $request->salutation,
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
        ]);

        $profilePhotoPath = null;

        if ($request->hasFile('profile_photo')) {
            $profilePhotoPath = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        SalaryDetail::create([
            'user_id'            => $user->id,
            'report_frequency'   => $request->salary_frequency,
            'salary_type'        => $request->salary_type,
            'monthly_salary'     => $request->salary,
            'email_notification' => $request->email_notification == "yes" ? 1 : 0,
            'employment_type'    => $request->employment_type,
            'duty_shift'         => $request->shift,
            'report_to'          => $request->report_to,
            'designation'       => $request->designation,
            'department'       => $request->department,
            'allowed_leave'       => $request->allowed_leave,
        ]);

        OtherDetail::create([
            'user_id'      => $user->id,
            'gender'       => $request->gender,
            'dob'          => $request->dob,
            'joining_date' => $request->joining_date,
            'languages'    => json_encode($request->language),  
            'about'        => $request->about,
            'address'      => $request->address,
            'profile_photo'=> $profilePhotoPath, 
        ]);


        DB::commit();  

        return redirect()->back()->with('success', 'Employee created successfully!');

    } catch (\Exception $e) {

        DB::rollBack();  

        Log::error('Employee Creation Failed: '.$e->getMessage(), [
            'stack' => $e->getTraceAsString(),
            'input' => $request->all()
        ]);

        return redirect()->back()->with('error', 'Something went wrong! Please try again.');
    }
}

}
