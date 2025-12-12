<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryDetail extends Model
{
    protected $table = 'salary_detail';
        protected $fillable = [
        'user_id',
        'report_to',
        'salary_type',
        'monthly_salary',
        'report_frequency',
        'email_notification',
        'employment_type',
        'department',
        'designation',
        'allowed_leave',
        'duty_shift',
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
