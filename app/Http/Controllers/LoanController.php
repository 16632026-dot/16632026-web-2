<!-- <?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Models\Loan;
// use App\Models\Member;
// use App\Models\LoanType;

// class LoanController extends Controller
// {
//     public function create()
//     {
//         $members = Member::all();
//         $loanTypes = LoanType::all();
//         return view('loan.loan_add', compact('members', 'loanTypes'));
//     }
//     public function store(Request $request)
//     {
//         $loan = new Loan();
//         $loan->contract_number    = $request->contract_number;
//         $loan->member_id          = $request->member_id;
//         $loan->loan_date          = $request->loan_date;
//         $loan->amount             = $request->amount;
//         $loan->installment_count  = $request->installment_count;
//         $loan->installment_amount = $request->installment_amount; 
//         $loan->loan_type_id       = $request->loan_type_id;
//         $loan->save(); 
//         return redirect()->route('loan.index')->with('success', 'บันทึกข้อมูลการกู้เรียบร้อยแล้ว');
//     }
//     public function index()
//     {
//         $loans = Loan::with(['member.agency', 'loanType'])->get();
//         return view('loan.loan_index', compact('loans'));
//     }
// } -->
