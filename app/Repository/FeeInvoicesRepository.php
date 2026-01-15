<?php


namespace App\Repository;

use App\Models\Classroom;
use App\Models\Fee;
use App\Models\Fee_invoice;
use App\Models\FeeInvoice;
use App\Models\Grade;
use App\Models\Stage;
use App\Models\Student;
use App\Models\StudentAccount;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class FeeInvoicesRepository implements FeeInvoicesRepositoryInterface
{

    public function index($request)
    {
        
        $fee_invoices = FeeInvoice::where('student_id',$request->student_id)->where('fee_id',$request->fee_id)->get();
        $student_name = Student::select('name->ar')->where('id',$request->student_id)->first();
        //$student_name = Student::select('name->ar')->where('id',$request->student_id)->first();
        return view('pages.Fee_Invoices.index',compact('fee_invoices','student_name'));
    }

    public function students_fees($request)
    {
        $classroom_id = $request->classroom_id;
        $stage_id = $request->stage_id;
        $list_students = Student::where('classroom_id',$classroom_id)->get();
        $classroom = Classroom::where('id',$classroom_id)->first();
        $stage = Stage::select('stage_name')->where('id',$stage_id)->first();
        $stages = Stage::all(); 
        //$classrooms = Classroom::where("stage_id", $request->stage_id)->get();
        return view('pages.Fee_Invoices.create',compact('stages','list_students','classroom','stage'));
    }


    public function create()
    {
      //  $fees = Fee::where('classroom_id',$student->classroom_id)->get();
        $stages = Stage::all();
        $list_students=[];
        $classroom = "";
        $stage = "";
        return view('pages.Fee_Invoices.create',compact('stages','list_students','classroom','stage'));
    }

    public function show($id)
    {
        $student = Student::findorfail($id);
        $classroom_id = $student->classroom_id;
        $stage_id = $student->stage_id;
        // $fees = Fee::where('classroom_id',$student->classroom_id)->orwhere('stage_id',null)->orwhere('classroom_id',null)->with('feeinvoice')->get();
        //$fee_invoices = FeeInvoice::with('fees')->where('student_id',$student->id)->get();
        


        $student_fees = DB::table('students')->where('students.id',$id)
       
      
            ->join('fees', function (JoinClause $join) {
            $join->on('students.classroom_id', '=', 'fees.classroom_id')->orWhereNull('fees.classroom_id');
        })
           
            ->Join('fee_types', 'fee_types.id', '=', 'fees.type_id')            
            ->select('students.name->ar as student_name','students.id as student_id', 'fees.name->ar as fee_name','fees.id as fee_id','fees.total_amount as total_amount','fee_types.type->ar as type')
            ->get();

        return view('pages.Fee_Invoices.show',compact('student_fees','classroom_id','stage_id'));    
    }

    
    public function edit($id)
    {
        $fee_invoices = FeeInvoice::findorfail($id);
        $fee_invoice_classroom_id = $fee_invoices->fees->classroom->id;
        $fees = Fee::where('classroom_id',$fee_invoice_classroom_id)->get();
        return view('pages.Fee_Invoices.edit',compact('fee_invoices','fees'));
    }


    public function store($request)
    {
       if($request->remaining_amount>0 && $request->remaining_amount >= $request->invoice_amount){
       $fee_invoices = new FeeInvoice();
       $fee_invoices->student_id = $request->student_id;
       $fee_invoices->fee_id = $request->fee_id;
       $fee_invoices->invoice_amount = $request->invoice_amount;
       //$rm = Fee::where('id',$request->fee_id)->first()->value('total_amount') - FeeInvoice::where('fee_id',$request->fee_id)->where('student_id',$request->student_id)->last()->remaining_amount;	
       $fee_invoices->remaining_amount = $request->remaining_amount - $request->invoice_amount; 
       $ra = $fee_invoices->remaining_amoun;
       $fee_invoices->description =  $request->description;
       $fee_invoices->invoice_date = date('Y-m-d');
       $fee_invoices->save();

       $fee_invoices = FeeInvoice::all();
       foreach($fee_invoices as $fee_invoice){
        $fee_invoice->remaining_amount = $ra;
       }

       }
       // return redirect()->route('fee_invoices');

        
    }

    public function update($request)
    {
        DB::beginTransaction();
        try {
            // تعديل البيانات في جدول فواتير الرسوم الدراسية
            $Fees = FeeInvoice::findorfail($request->id);
           // $Fees->fee_id = $request->fee_id;
            $Fees->invoice_amount = $request->invoice_amount;
            $Fees->description = $request->description;
            $Fees->save();
            $invoice_amounts=0;
             $fee_invoices = FeeInvoice::all();
                foreach($fee_invoices as $fee_invoice){
                    $invoice_amounts += $fee_invoice->invoice_amount;
                }
                $ra = $Fees->fees->total_amount  - $invoice_amounts;
            $fee_invoices = FeeInvoice::all();
            foreach($fee_invoices as $fee_invoice){
                $fee_invoice->remaining_amount = $ra;
            }  


           

            // تعديل البيانات في جدول حسابات الطلاب
            /* $StudentAccount = StudentAccount::where('fee_invoice_id',$request->id)->first();
            $StudentAccount->debit = $request->amount;
            $StudentAccount->description = $request->description;
            $StudentAccount->save();
            DB::commit(); */

            toastr()->success(trans('messages.Update'));
           // return redirect()->route('fee_invoices');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        try {
            FeeInvoice::destroy($request->id);
            toastr()->error(trans('messages.Delete'));
            return redirect()->back();
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


}
