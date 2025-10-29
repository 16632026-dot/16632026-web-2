<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Member extends Model
// {
//     protected $table = 'members';
//     protected $primaryKey = 'member_id';
//     public $timestamps = false;

//     protected $fillable = [
//         'member_name', 'address', 'position', 'salary', 'agency_id'
//     ];

//     public function agency()
//     {
//         return $this->belongsTo(Agency::class, 'agency_id', 'agency_id');
//     }

//     public function loans()
//     {
//         return $this->hasMany(Loan::class, 'member_id', 'member_id');
//     }
// }
