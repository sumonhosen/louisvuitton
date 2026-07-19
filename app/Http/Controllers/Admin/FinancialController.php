<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BindAccount;
use App\Models\Recharge;
use App\Models\Withdraw;
use App\Models\Product;
use App\Models\OrderList;
use App\Models\ShortNegative;
use App\Models\OrderComission;
use App\Models\User;
use Illuminate\Support\Str;

class FinancialController extends Controller
{
    public function index(){
        $withdraws = Withdraw::orderBy('id', 'desc')->paginate(10);
        return view('admin.withdraw.index', compact('withdraws')); 
    }
    public function remarkReview(Request $request){
        $withdraw = Withdraw::where('id',$request->withdraw_id)->first();
        $withdraw->remark = $request->reviewRemark;
        $withdraw->status= $request->transectionStatus;
        $withdraw->save();
        
        // $user = User::where('id',$withdraw->user_id)->first();
        // $user->balance = $user->balance - $withdraw->amount; 
        // $user->save();
        
        return response()->json([
            'status'  => 'success',
            'message' => 'With review send sucess.',
        ]);
    }
    
    
    public function withdrawUpdate(Request $request)
    {
        $user = User::find($request->user_id);
    
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }
    
        $user->isWithdraw = $request->status;
        $user->save();
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Withdraw ' . ($request->status == 1 ? 'OFF' : 'ON') . ' successfully',
        ]);
    }

    public function withdrawCancel(Request $request)
    {

        $withdraw = Withdraw::find($request->id);
        $user = User::where('id', $withdraw->user_id)->first();
        $user->balance += $withdraw->amount;
        $user->save();
    
        $withdraw->status = 2;
        $withdraw->remark = 'Rejected by user';
        $withdraw->save();
        return response()->json(['status' => 'success', 'message' => 'Withdrawal has been Rejected']);
    }

    public function withdrawSearch(Request $request)
    {
        $phone = $request->phone;
        $paymentMethod = $request->paymentMethod;
        $transectionStatus = $request->transectionStatus;
        $memberId = $request->memberId;
    
        if ($request->filled('memberId') || $request->filled('phone')) {
            $user = User::where(function ($query) use ($memberId, $phone) {
                        if ($memberId) $query->where('uaccid', $memberId);
                        if ($phone) $query->orWhere('mobileNumber', $phone);
                    })
                    ->first();
    
            if ($user) {
                $data = Withdraw::with('member', 'account')
                                ->where('user_id', $user->id)
                                ->get();
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found',
                ]);
            }
        } else {
            $query = Withdraw::with('member', 'account');
    
            if ($paymentMethod) {
                $query->where('type', $paymentMethod);
            }
    
            if ($transectionStatus) {
                $query->where('status', $transectionStatus);
            }
    
            $data = $query->get();
        }
    
        if ($data->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Withdraw records not found'
            ]);
        }
    
        $rows = '';
    
        foreach ($data as $key => $withdraw) {
            $time = $withdraw->created_at->format('Y-m-d H:i:s');
            $rows .= '<tr>';
            $rows .= '<td>' . ($key + 1) . '</td>';
            $rows .= '<td>' . ($withdraw->member->uaccid ?? '') . '</td>';
            $rows .= '<td>' . ($withdraw->amount ?? '') . '</td>';
            $rows .= '<td>' . ($withdraw->account->type ?? '') . '</td>';
            $rows .= '<td>' . ($withdraw->member->mobileNumber ?? '') . '</td>';
            $rows .= '<td>' . ($withdraw->member->name ?? '') . '</td>';

          
            if ($withdraw->status == 1) {
                $rows .= '<td><img src="/img/success.png"></td>';
                
            } elseif($withdraw->status == 2){
                $rows .= '<td><img src="/img/rejected.png"></td>';
            }else {
                $rows .= '<td><img src="/img/processing.png"></td>';
            }
        
            if (!$withdraw->remark) {
                $rows .= '<td>';
                $rows .= '<a href="javascript:void(0)" onclick=\'withdrawReview('
                    . json_encode($withdraw) . ',' 
                    . json_encode($withdraw->member) . ',' 
                    . json_encode($withdraw->account) . ',' 
                    . json_encode($time)
                    . ')\' class="badge bg-primary p-4">Withdrawal Review</a>';
        
                if (in_array($withdraw->status, [0])) {
                    $rows .= '<a href="javascript:void(0)" onclick="cancelWithdrawAmount('
                        . $withdraw->id . ', ' . $withdraw->amount . ')"'
                        . ' class="btn bg-warning btn-sm p-2 text-white fs-10">'
                        . 'Reject Amount</a>';
                }
                $rows .= '</td>';
            } else {
                $rows .= '<td>' . $withdraw->remark . '</td>';
            }
            $rows .= '</tr>';
        }
        return response()->json([
            'status' => 'success',
            'html' => $rows
        ]);
    }


    public function rechargeRemarkReview(Request $request){
      
        $recharge = Recharge::where('id',$request->recharge_id)->first();
        $recharge->remark = $request->reviewRemark;
        $recharge->status= $request->transectionStatus;
        $recharge->save();
        
        // $user = User::where('id',$recharge->user_id)->first();

        // $user->balance += ($user->balance > 0) ? ($request->amount + $user->balance) : ($user->balance+$request->amount);
        // $user->save();
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Recharge review send sucess.',
        ]);
    }
    
    
    
    public function rechargeSearch(Request $request)
    {
        $phone = $request->phone;
        $paymentMethod = $request->paymentMethod;
        $transectionStatus = $request->transectionStatus;
        $memberId = $request->memberId;
    
 
        if ($request->filled('memberId') || $request->filled('phone')) {
         
            $user = User::where('uaccid', $memberId)
                        ->orWhere('mobileNumber', $phone)
                        ->first();
  
            if ($user) {
                $data = Recharge::with('member')
                                ->where('user_id', $user->id)
                                ->get();
    
                return response()->json([
                    'status' => 'success',
                    'data' => $data
                ]);
            }
        }

        $query = Recharge::with('member');
    
        if ($paymentMethod) {
            $query->where('type', $paymentMethod);
        }

        
        if ($transectionStatus) {
            $query->where('status', $transectionStatus);
        }

       
    
        $data = $query->get();
    
        if ($data->isNotEmpty()) {
            return response()->json([
                'status' => 'success',
                'data' => $data
            ]);
        }
    
        return response()->json([
            'status' => 'error',
            'message' => 'Withdraw records not found'
        ]);
    }

    
    public function showRecharge(){
        $recharges = Recharge::orderBy('created_at', 'desc')->where('type','recharge')->paginate(10);
        return view('admin.recharge.index', compact('recharges'));
    }
    
    public function showCustomerOrder(){
        $orders = OrderList::where('status',1)->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }
    
}
