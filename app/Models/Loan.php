<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Loan extends Model
// {
//     protected $table = 'loans';
//     protected $primaryKey = 'loan_id';
//     public $timestamps = false;

//     protected $fillable = [
//         'contract_number', 'member_id', 'loan_date', 'amount',
//         'installment_count', 'installment_amount', 'loan_type_id'
//     ];

//     public function member()
//     {
//         return $this->belongsTo(Member::class, 'member_id', 'member_id');
//     }

//     public function loanType()
//     {
//         return $this->belongsTo(LoanType::class, 'loan_type_id', 'loan_type_id');
//     }
// }
