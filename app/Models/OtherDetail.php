<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtherDetail extends Model
{
    //
    protected $table = 'other_detail';
        protected $fillable = [
        'user_id',
        'gender',
        'dob',
        'about',
        'address',
        'languages',
        'profile_photo',
        'about',
        'joining_date'
    ];


     public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

}
