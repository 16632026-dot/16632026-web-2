<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registrations extends Model
{
    protected $table = 'registrations';
    protected $primaryKey = 'regis_id';

    protected $fillable = ['student_id', 'regis_date', 'semester'];

    public function details()
    {
        return $this->hasMany(RegistrationDetail::class, 'regis_id', 'regis_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'id');
    }
    
}
