<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderComission;
use App\Models\ShortNegative;
use App\Models\BindAccount;
use App\Models\Recharge;
use App\Models\ProductPrice;
use App\Models\OrderList;
use Hash;
use GeoIp2\Database\Reader;

class UsersController extends Controller
{
    public function index(){
        $databasePath = storage_path('app/GeoLite2-City.mmdb'); 
        $ip_reader = new Reader($databasePath);
        $members = User::where('isRole', 'user')->orderBy('id','desc')->paginate(10); 

        return view('admin.users.index',compact('members','ip_reader'));
    }
    
    public function bankcardShow(){
        $bank_cards = BindAccount::get();
        return view('admin.users.bank-card',compact('bank_cards'));
    }
    
    public function bankcardUpdate(Request $request){
        
        $account = BindAccount::find($request->bankId);
    
        if (!$account) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Account not found.',
            ], 404);
        }
    
        // Always update type
        $account->type = $request->type;
    
        // If type is wallet
        if ($request->type == 'wallet') {
    
            $account->mobileAccName   = $request->mobileAccName;
            $account->walletType      = $request->walletType;
            $account->mobileAccNumber = $request->mobileAccNumber;
    
            // Clear bank fields
            $account->accHolderName = null;
            $account->accNumber     = null;
            $account->bankName      = null;
            $account->branceName    = null;
            $account->routingNumber = null;
    
        } else { // type = bank
    
            $account->accHolderName = $request->accHolderName;
            $account->accNumber     = $request->accNumber;
            $account->bankName      = $request->bankName;
            $account->branceName    = $request->branceName;
            $account->routingNumber = $request->routingNumber;
    
            // Clear wallet fields
            $account->mobileAccName   = null;
            $account->walletType      = null;
            $account->mobileAccNumber = null;
        }
    
        $account->save();
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Your account has been successfully updated.',
        ]);
    }


    
    public function allowTakeOrder(Request $request){
        $member = User::where('id', $request->memberId)->first();
        $member->allowOrderNo = $request->allowOrderNo;
        $member->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Order Reset successfully!'
        ]);
    }

    public function memberLevelAdd(Request $request){
        $member = User::where('id', $request->memberId)->first();
        $member->memberLevel = $request->level;
        $member->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Member Level added successfully!'
        ]);
    }
    
    
    
    public function creditScore(Request $request){
        $member = User::where('id', $request->memberId)->first();
        $member->creditScore = $request->score;
        $member->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Score added successfully!'
        ]);
    }
    
    public function deleteUninon($id){

        $productPrice = ProductPrice::find($id);

        if($productPrice) {
            $productPrice->delete();
            return back()->with('success', 'Product price has been deleted');
        } else{
            return back();
        } 
    }

    public function deleteUser($id){

        $member = User::find($id);

        if($member) {
            $member->delete();
            return redirect()->route('admin.user-show')->with('success', 'Member has been deleted');
        } else{
            return back();
        } 
    }
    
    public function modifySingularAdd(Request $request){
        $member = User::where('id', $request->memberId)->first();
        $member->isSingular = $request->isSingular;
        $member->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Modify Singular added successfully!'
        ]);
    }
    
    public function showRechargeAmount(Request $request){
        $member = User::where('id', $request->member_id)->first();
        return response()->json([
            'status' => 'success',
            'data'=> $member
        ]);
    }
    
    public function bonusAdd(Request $request){
        $member = User::where('id', $request->memberId)->first();
        $member->bonusBalance = (int)$request->amount;
        $member->bonusOrderNo = (int)$request->bonusOrderNo;
        
        if($member->is_bonus==1){
            $member->is_bonus = 0;
        }
        $member->save(); 
        
        return response()->json([
            'status' => 'success',
            'new_bonus'=> $member->bonusBalance,
            'message' => 'Bonus added successfully!'
        ]);
     }
    
    public function amountAdd(Request $request){
        $member = User::where('id', $request->memberId)->first();
    //   /  $member->balance = (int)$request->amount;
    //     $member->save();
        $member->balance += $request->rechargeAmount;
        
        $member->save();
        $recharge = new Recharge;
        $recharge->user_id = $member->id;
        $recharge->type = $request->amountType;
        $recharge->status = 1;
        $recharge->amount = $request->rechargeAmount;
        $recharge->save();
    
        return response()->json([
            'status' => 'success',
            'new_balance' => $member->balance,
            'message' => 'Amount added successfully!'
        ]);
    }
    
    public function bankcardSearch(Request $request)
    {
        $accountNumber = $request->accountNumber;
    
        $user = null;
        
        if ($request->filled('memberId')) {
            $user = User::where('uaccid', $request->memberId)->first();
            $data = BindAccount::with('member')->where('user_id',$user->id??'')->first();
            if ($data) {
                return response()->json([
                    'status' => 'success',
                    'data' => $data
                ]);
            }
        }
    
        $query = BindAccount::with('member')
            ->where(function ($q) use ($accountNumber) {
                $q->where('mobileAccNumber', 'like', "%{$accountNumber}%")
                  ->orWhere('accNumber', 'like', "%{$accountNumber}%");
            });
    
        $data = $query->first();
    
        if ($data) {
            return response()->json([
                'status' => 'success',
                'data' => $data
            ]);
        }
    
        return response()->json([
            'status' => 'error',
            'message' => 'Bank card not found'
        ]);
    }

    public function memberSearch(Request $request)
    {
        $databasePath = storage_path('app/GeoLite2-City.mmdb'); 
        $ip_reader = new Reader($databasePath);
        $query = User::query();
        if ($request->memberId) {
            $query->where('uaccid', $request->memberId);
        }
        if ($request->mobile) {
            $query->where('mobileNumber', 'like', '%' . $request->mobile . '%');
        }
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        $members = $query->get();
        $view = view('admin.users.search-member', compact('members','ip_reader'))->render();
    
        if ($members->isNotEmpty()) {
            // $totalRecharge = $members->sum('total_recharge');
            // $totalWithdraw = $members->sum('total_withdraw');
            // $totalOrder    = $members->sum('total_order');
    
            return response()->json([
                'status'         => 'success',
                'html'           => $view
                // 'totalRecharge'  => $totalRecharge,
                // 'totalWithdraw'  => $totalWithdraw,
                // 'totalOrder'     => $totalOrder,
            ]);
        } else {
            return response()->json([
                'status'  => 'error',
                'message' => 'Member not found'
            ]);
        }
    }


    public function shortNegative(Request $request){
        $shortNegative = new ShortNegative;

        $shortNegative->memberId = $request->memberId;
        $shortNegative->giftType = $request->giftType;
        $shortNegative->orderId = $request->orderId;
        $shortNegative->orderAmountRange = $request->orderAmountRange;
        $shortNegative->noOfTargetOrder = $request->noOfTargetOrder;
        $shortNegative->negativeBonusBalance = $request->negativeBonusBalance;
        $shortNegative->orderOfAmount = $request->orderOfAmount;
        $shortNegative->save();
     
        return response()->json([
            'status' => 'success',
            'order_name'=> $shortNegative->product->name,
            'data' => $shortNegative,
            'message' => 'Negative added success!'
        ]);
                
    }
    public function showUninonSettig($member_id){
        $orders = Product::get();
        $comissions = OrderComission::where('memberId',$member_id)->get();
        $negative_orders = ShortNegative::where('memberId',$member_id)->get();
        
        $member = User::where('id',$member_id)->first();
        $productPrices = ProductPrice::where('member_id',$member_id)->get();
        return view('admin.uninon-setting.index',compact('member_id','member','orders','comissions','negative_orders','productPrices'));
    }

    public function addOrderComission(Request $request){

        $request->validate([
            'orderType' => 'required',
            'productValue' => 'required',
            'comissonBdt' => 'nullable',
        ]);  

        $orderComission = new OrderComission;
        $orderComission->orderType = $request->orderType;
        $orderComission->productValue = $request->productValue;
        $orderComission->comissonBdt = $request->comissonBdt;
        $orderComission->comissionParsent = $request->comissionParsent;
        $orderComission->memberId = $request->memberId;
        $orderComission->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Order Comission added success!'
        ]);
    }
    
    
    public function userPasschange(Request $request)
    {
        $member = User::find($request->memberId);
    
        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'Member not found.',
            ], 404);
        }
        
        $member->password = Hash::make($request->password);
        $member->rawPassword = $request->password;
        $member->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Password changed successfully!',
        ]);
    }
    
    public function orderReset(Request $request)
    {
   
        $member = User::find($request->memberId);
    
        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'Member not found.',
            ], 404);
        }
    
        $originalOrderCount = $member->noOfOrder;
    
        $member->is_trail = (int)$request->orderGrab;
        $member->noOfOrder = $request->noOfOrder;
    
        if ($member->save()) {
            $orderCount = OrderList::where('user_id', $member->id)
                ->where('is_trail', 1)
                ->count();
            if ($orderCount == 90) {
                OrderList::where('user_id', $member->id)
                    ->where('is_trail', 1)
                    ->update(['is_trail' => 0]); 
            }
        }
    
        return response()->json([
            'status' => 'success',
            'new_order' => $member->noOfOrder,
            'message' => 'Order is reset successfully!',
        ]);
    }




    
    public function changeFrozeUnfrozen(Request $request){
        $member = User::where('id', $request->memberId)->first();
        $frozeUnfroze = '';
        if($member->status==0){
            $member->status = 1; 
            $frozeUnfroze = 'Unfrozen';
        }else{
            $frozeUnfroze='Frozen';
            $member->status = 0; 
        }
        $member->save();
        
        return response()->json([
            'status' => $member->status,
            'frozeUnfroze' => $frozeUnfroze,
            'message' => 'Account status successfully updated!'
        ]);
    }


    function generateInviteCode() {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code = '';
        for ($i = 0; $i < 6; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $code;
    }
    
 
    public function store(Request $request){

        $member = User::where('id', $request->memberId)->first();

        if (!$member) {
            $request->validate([
                'mobileNumber' => 'required|unique:users,mobileNumber',
                'name' => 'required',
                'password' => 'nullable|min:6',
            ]);            
            $member = new User();
        }
        $member->uaccid = mt_rand(100000000, 999999999);
        $member->trailBalance = 9000;
        $member->mobileCode = $request->mobileCode;
        $member->invitationCode = $this->generateInviteCode();
        $member->mobileNumber = $request->mobileNumber;
        $member->name = $request->name;
        $member->status = 1;
        $member->email = $request->email;
        $member->password = Hash::make($request->password);
        $member->rawPassword = $request->password;
        $member->transactionPassword = $request->transactionPassword;
        $member->parentId = $request->parentId;
        $member->memberNote = $request->memberNote;
        $member->reputationPoint = $request->reputationPoint;
        $member->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Member added successfully!'
        ]);
    }
    public function uploadImage(UploadedFile $file, $filePath)
    {
        $destinationPath = public_path($filePath);
        $file->move(dirname($destinationPath), basename($destinationPath));
        return $filePath;
    }



}
