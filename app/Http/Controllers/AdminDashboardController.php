<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanAmount;
use App\Models\LoanCustomMessage;
use App\Models\User;
use Hash;

class AdminDashboardController extends Controller
{
    public function index(){
        return view('admin.index');
    }
    public function showManagers(){
        $managers = User::where('is_role', 'manager')->orderBy('id','desc')->paginate(10); 
        return view('admin.managers',compact('managers'));
    }
    public function showLoanAmount(){
        
        $loan_amounts = LoanAmount::orderBy('id','desc')->paginate(10); 
        return view('admin.loan-amount',compact('loan_amounts'));
    }
    public function showLoanMessage(){
        $message = LoanCustomMessage::first();
        return view('admin.loan-message',compact('message'));
    }

    public function addManager(Request $request)
    {

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'phone' => 'required|numeric|digits_between:1,11|unique:users,phone',
            'password' => 'required|string|min:6',
        ]);
    
        $user = new User();
        $user->uaccid = mt_rand(100000000, 999999999);
        $user->username = $request->username;
        $user->phone = $request->phone;
        $user->password = Hash::make($request->password);
        $user->raw_password = $request->password;
        $user->is_role = 'manager';
        $user->status = 1;
        $user->save();

        return response()->json([
            'message' => 'Manager added successfully!',
            'status' => 'success'
        ]);
    }
    
    public function addLoanAmount(Request $request){
        $request->validate([
            'amount' => 'required|string|min:1',
            'installment' => 'required|string|min:1',
            'interest' => 'required|string|min:0',
        ]);
    
        $loan_amount = new LoanAmount;
        $loan_amount->amount = $request->amount;
        $loan_amount->installment = $request->installment;
        $loan_amount->interest = $request->interest;
        $loan_amount->save();
        return response()->json([
            'message' => 'Loan Amount added successfully!',
            'status' => 'success'
        ]);
     
    }

    public function addLoanMessage(Request $request){
    
        if (LoanCustomMessage::first()) {
            $message = LoanCustomMessage::first();
        } else {
            $message = new LoanCustomMessage; 
        }
        $message->savings = $request->savings;
        $message->bank_fee = $request->bank_fee;
        $message->installment = $request->installment;
        $message->govt_fee = $request->govt_fee;
        $message->cancellation = $request->cancellation; 
        $message->save();
        
        return response()->json([
            'message' => 'Custom message added successfully!',
            'status' => 'success'
        ]);
    }
}
