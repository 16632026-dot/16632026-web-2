<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subjects extends Model
{
    // use HasFactory;

    protected $table = 'subjects';          // ชื่อตาราง
    protected $primaryKey = 'subject_id';   // ใช้ subject_id เป็น primary key
    public $incrementing = false;           // ถ้า subject_id ไม่ใช่ auto increment
    protected $keyType = 'string';          // หรือ 'int' ถ้า subject_id เป็นตัวเลข

    protected $fillable = [
        'subject_id',
        'subject_name',
        'credit',
    ];
    
}
