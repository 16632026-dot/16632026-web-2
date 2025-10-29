<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationDetail extends Model
{
    protected $table = 'registration_details';

    // 👇 เพิ่ม 2 บรรทัดนี้
    protected $primaryKey = 'regis_detail_id'; // 🔹 เปลี่ยนชื่อให้ตรงกับคีย์หลักในตารางจริงของคุณ
    public $timestamps = false;          // 🔹 ถ้าไม่มีคอลัมน์ created_at / updated_at

    protected $fillable = [
        'regis_id', 'subject_id', 'midterm_score',
        'final_score', 'total_score', 'grade'
    ];

    public function registration()
    {
        return $this->belongsTo(Registrations::class, 'regis_id', 'regis_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subjects::class, 'subject_id', 'subject_id');
    }
}
