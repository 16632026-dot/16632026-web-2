<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Student extends Authenticatable
{
    use HasFactory;

    protected $table = 'students';
    protected $primaryKey = 'id';
    protected $hidden = ['password']; // <- ต้องเป็น array
    protected $fillable = ['id', 'name', 'email', 'password'];

    public function registrations()
    {
        // 1 student มีหลาย registration
        return $this->hasMany(Registrations::class, 'student_id', 'id');
    }
}
