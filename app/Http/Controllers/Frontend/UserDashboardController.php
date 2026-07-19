<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BindAccount;
use App\Models\Recharge;
use App\Models\Withdraw;
use App\Models\Product;
use App\Models\OrderList;
use App\Models\ShortNegative;
use App\Models\OrderComission;
use App\Models\ProductPrice;
use App\Models\User;
use App\Models\TempOrder;
use App\Models\UserBonus;
use App\Models\UserComission;
use App\Models\UserGiftBonus;
use DB;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Hash;


class UserDashboardController extends Controller
{
    public function index(){
        return view('frontend.index');
    }

    public function showTask(){
        
        $totalOrders = OrderList::where('user_id',auth()->id())->where('status',1)->count(); 
        return view('frontend.task',compact('totalOrders'));
    }
    
    public function stats(){

        if (now()->format('H:i') >= '00:00') {
            User::where(function ($query) {
                $query->whereDate('commission_reset_at', '!=', now()->toDateString())
                      ->orWhereNull('commission_reset_at');
            })->update([
                'comission' => 0,
                'commission_reset_at' => now()->toDateString(),
            ]);
        }
        
        $user = auth()->user();
        
        $comission = UserComission::where('user_id',$user->id)->whereDate('created_at', today())->sum('comission');
        
        $allowOrderNo = $user->noOfOrder;
        
        $productPrice = ProductPrice::where('member_id', $user->id)
            ->where('noOfTargetOrder', $allowOrderNo + 1)
            ->where('giftType','4DxMystryGift')
            ->where('status', 0)
            ->first();
        $ordersReceived = $productPrice ? ($user->noOfOrder + 1) : ($user->noOfOrder ?? 0);
        
        return response()->json([
            'balance' => number_format($user->balance, 2),
            'insufficientBalance' => $user->balance < 0  ? number_format(abs($user->balance), 2) : '0.00',
            'commission' => number_format($user->comission, 2),
            'todayComission' => number_format($comission,2),
            'trailBalance' => number_format($user->trailBalance, 2),
            'pendingBalance' => number_format($user->pendingBalance, 2),
            'ordersReceived' => $ordersReceived,
            'creditScore' => $user->creditScore??0
        ]);
    }

    
    public function showProductDetails(){
        return view('frontend.product-detail');
    }

    public function showCreditScore(){

        $trailCount = OrderList::where('user_id', auth()->id())
                  ->where('is_trail', 1)
                  ->count();
        return view('frontend.credit-score',compact('trailCount'));
    }
    
    public function showEvent(){
        return view('frontend.event');
    }
    
    public function showProfile(){
        return view('frontend.profile');
    }
    
    public function showRecharge(){
        return view('frontend.recharge');
    }
    
    public function invitationCode(){
        return view('frontend.invitation-code');
    }
    
    public function  showBindAcc(){
        $bindacc = BindAccount::where('user_id',auth()->id())->first();
        return view('frontend.bind-acc',compact('bindacc'));
    }

    public function  showRechargeRewards(){
        return view('frontend.recharge-rewards');
    }
    
    public function  showBankAcc($detail){
        $bindacc = BindAccount::where('user_id',auth()->id())->first();
        return view('frontend.bank-acc',compact('detail','bindacc'));
    }

    public function orderSubmit(Request $request)
    {
      
        $user = auth()->user();
        $user->refresh();
        $product = Product::findOrFail($request->productId);
        // $rechargeBalance = Recharge::where('user_id', $user->id)->sum('amount');
        
        // dd($rechargeBalance+$user->comiss);
        
    
        $temp_order = $this->getTempOrder(auth()->id());
        $orderId = $temp_order->order_id??'';

        $order = OrderList::where([
            'id' => $orderId,
            'user_id' => $user->id,
            'product_id' => $request->productId,
            'status' => 0
        ])->first();
        
        $price = $product->price;
        $giftType = $request->giftType??'';

        $user->refresh();

        // Golden Surge / short order: require non-negative wallet (after admin recharge) before submit
        if ($order && $order->is_short == 1 && $user->balance < 0) {
            return response()->json([
                'status' => 'balanceError',
                'message' => 'Congratulations! You have successfully triggered a Golden Surge Order. For more details and next steps, please contact to Customer Service.'
            ]);
        }
     
        DB::beginTransaction();
        try {
          
            // Create new order if not found
            if (!$order) {
                $order = new OrderList([
                    'product_id' => $request->productId,
                    'user_id' => $user->id,
                    'order_id' => Str::upper(Str::random(10)),
                    'name' => $product->name,
                    'category' => $product->category,
                    'price' => $price,
                    'departure' => $product->departure,
                    'arrival' => $product->arrival,
                    'giftType' => $request->giftType
                ]);
            }
            $order->status = 1;
            $order->save();
            // Update user info
            $user->increment('noOfOrder');
            $user->refresh();

            $addToBalance = 0;
        
            // Move on-hold (pendingBalance) into wallet once balance is no longer negative (includes exact zero after admin top-up)
            if ($order->is_short == 1 && $user->balance >= 0) {
                $addToBalance = $user->pendingBalance;
                $user->update([
                    'pendingBalance' => 0,
                    'negativeBonusBalance' => 0,
                    'balance' => $addToBalance + $user->balance,
                ]);
                $user->refresh();
                ProductPrice::where([
                    'member_id' => $user->id,
                    'product_id' => $request->productId,
                ])->update(['status' => 1]);
            }
            
            TempOrder::where(['user_id' => $user->id,'order_id' => $order->id, 'product_id' => $product->id])->delete();
            
            $giftBoxMessage='';
            $bonusBalance=0;
            
            if ((int)$user->noOfOrder === (int)$user->bonusOrderNo && $user->is_bonus == 0) {
                UserGiftBonus::create(['user_id'=>$user->id,'product_id'=>$product->id,'bonus_amount'=>$user->bonusBalance]);
                User::where('id',auth()->id())->update(['is_bonus'=>1,'balance'=>$user->balance+$user->bonusBalance]);
                $bonusBalance = $user->bonusBalance;
                $giftBoxMessage = 'you have got gift box bunus';
            }
        
            if($user->noOfOrder >= 30){
               User::where('id', $user->id)->update(['trailBalance' => 0]);
            }

            DB::commit();
            $user->refresh();
            return response()->json([
                'status' => 'success',
                'orders' => $user->noOfOrder,
                'comisson' => number_format($user->comission, 2),
                'balance' => number_format($user->balance, 2),
                'message' => "Hey! Thanks for the Purchasing's with us. The supplier have received the Purchasing's data. Your Purchasing's funds and your income now have been refund to your wallet thank you!",
                'giftbox' => $giftBoxMessage,
                'bonusBalance' => $bonusBalance
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
    
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong. Please try again.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
      
         
  
    
    public function orderAdd(Request $request){
        
        $type = $request->type;
        $user = auth()->user();
        $user->refresh();
    
        $temp_order = $this->getTempOrder(auth()->id());
        
        $orderId = $temp_order->order_id??'';
        $productId = $temp_order->product_id??'';
        $allowOrderNo = $user->noOfOrder;
        
        $productPrice = ProductPrice::where('member_id', $user->id)
            ->where('noOfTargetOrder', $allowOrderNo + 1)
            ->where('status', 0)
            ->first();

        $processingOrderQuery = OrderList::where([
            'id'        => $orderId,
            'user_id'   => $user->id,
            'product_id'=> $productId,
            'status'    => 0
        ]);
        
        $giftType = $productPrice->giftType??'';
        
        if ($processingOrderQuery->exists()) {
            
            $processingOrder = $processingOrderQuery->first();
            $commission = $this->calculateCommission($processingOrder->price, $giftType, $user);
            $orders = OrderList::with('product')
                ->where('user_id', $user->id)
                ->where('status', 1)
                ->orderByDesc('id')
                ->get();
            $viewProduct = view('frontend.order-detail', compact('orders', 'type','commission', 'processingOrder'))->render();
            return response()->json([
                'status' => 'success',
                'html'   => $viewProduct,
            ]);
        }

        
        if (($allowOrderNo >= 30) && ($user->is_trail==0)) {
            return response()->json([
                'status' => 'error',
                'trailBalance' => 0,
                'message' => 'Congratulations! You have completed this trial round. Please proceed with the withdrawal procedure.',
            ]);
        }
        
        $orderCount = OrderList::where('user_id', $user->id)
            ->where('is_trail', 1)
            ->count();
        
        if (($allowOrderNo >= 30) && ($user->is_trail) && ($orderCount == 90)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Congratulations! You have completed this order round. Please contact customer service for next order round',
            ]);
        }
        
        if (($allowOrderNo >= 30) && ($user->is_trail)) {
            return response()->json([
                'status' => 'error',
                'trailBalance' => 0,
                'message' => 'Congratulations! You have completed this order round. Please proceed with the withdrawal procedure.Please contact customer service',
            ]);
        }

    
        $productPriceMessage = '';
        $targetMystryImage = '';
  
        if ($productPrice && isset($productPrice->giftType, $productPrice->noOfTargetOrder)) {
            $targetReached = (int)($allowOrderNo + 1) === (int) $productPrice->noOfTargetOrder;
            $product = Product::find($productPrice->product_id);
          
            if ($giftType === '7xProfit'){
                $productPriceMessage = 'Congratulations! You have successfully triggered a Golden Surge Order. For more details and next steps, please contact to Customer Service.';
            } elseif ($giftType === '4DxMystryGift'){
                $targetMystryImage = asset('img/mystry.jpeg');
            }

            if ($targetReached && !($productId && $orderId)) {
                $order = $this->createOrder($product, $user,$giftType);
                $this->createTempOrder($order->id,$product->id,$giftType);
                return response()->json([
                    'status' => 'success',
                    'targetOrderMessage' => $productPriceMessage,
                    'targetMystryImage' => $targetMystryImage,
                    'html' => '',
                ]);
            }
        }
        $productTmpPrice = TempOrder::where('user_id',auth()->id())->where('product_id',$productId)->where('order_id',$orderId)->first();
        $product = (!$productId && !$orderId) ? (Product::where('price', '<=', 30000)->inRandomOrder()->first()) : (Product::find($productId));
       
        if (!$productId && !$orderId) {
            $order = $this->createOrder($product, $user,'');
            $this->createTempOrder($order->id,$product->id,'');
        }
        $commission = $this->calculateCommission($product->price, $giftType, $user);
        $viewProduct = view('frontend.order-detail', compact('product', 'type','productTmpPrice','commission'))->render();
        
        return response()->json([
            'status' => 'success',
            'html' => $viewProduct,
        ]);
    }
    
    
    
    /**
     * Higher VIP levels earn a larger multiplier on the base grab commission (admin "Modify Membership level").
     */
    private function memberLevelCommissionMultiplier(?string $memberLevel): float
    {
        $normalized = preg_replace('/\s+/', ' ', trim((string) $memberLevel));
        $map = [
            'VIP 1' => 1.0,
            'VIP 2' => 1.10,
            'VIP 3' => 1.20,
            'VIP 4' => 1.30,
            'VIP 5' => 1.40,
            'VIP 6' => 1.50,
        ];
        if ($normalized !== '' && isset($map[$normalized])) {
            return $map[$normalized];
        }
        if (preg_match('/vip\s*(\d)/i', $normalized, $m)) {
            $n = max(1, min(6, (int) $m[1]));

            return $map['VIP '.$n] ?? 1.0;
        }

        return 1.0;
    }

    private function calculateCommission($price, $giftType, ?User $user = null)
    {
        $total = 0;
    
        $comissions = [17.5 ,17.9, 18, 18.5, 19, 19.20];
        $total = $comissions[array_rand($comissions)];

        $user = $user ?? auth()->user();
        $total *= $this->memberLevelCommissionMultiplier($user?->memberLevel);
        
        
    
        // $tiers = [
        //     [0, 2000, 0.0],
        //     [2001, 3000, 0.01],
        //     [3001, 4000, 0.0075],
        //     [4001, 5000, 0.005],
        //     [5001, 6000, 0.004],
        //     [6001, 7000, 0.0033],
        //     [7001, 8000, 0.0025],
        //     [8001, 9000, 0.0018],
            
        //     [9000, 14000, 0.0035],
            
        //     [14000, 18000, 0.0045],
        //     [18000, 22000, 0.0065],
       
        //     [30001, 33000, 0.0240],
        //     [33001, 40000, 0.0243],
        //     [40001, 50000, 0.0248],
        //     [50001, 60000, 0.0253],
        //     [60001, 70000, 0.0258],
        //     [70001, 80000, 0.0263],
        //     [80001, 90000, 0.0268],
        //     [90001, 100000, 0.0273],
        //     [100001, 120000, 0.0278],
        //     [120001, 140000, 0.0283],
        //     [140001, 160000, 0.0288],
        //     [160001, 180000, 0.0293],
        //     [180001, 200000, 0.0298],
        //     [200001, 240000, 0.0300],
        //     [240001, 280000, 0.0305],
        //     [280001, 320000, 0.0310],
        //     [320001, 360000, 0.0315],
        //     [360001, 400000, 0.0320],
        //     [400001, 440000, 0.0325],
        //     [440001, 480000, 0.0330],
        //     [480001, 520000, 0.0335],
        //     [520001, 560000, 0.0340],
        //     [560001, 600000, 0.0345],
        //     [600001, 640000, 0.0350],
        //     [640001, 680000, 0.0355],
        //     [680001, 720000, 0.0360],
        //     [720001, 760000, 0.0365],
        //     [760001, 800000, 0.0370],
        //     [800001, PHP_INT_MAX, 0.04],
        // ];
    
        // foreach ($tiers as [$min, $max, $percent]) {
        //     if ($price >= $min && $price <= $max) {
        //         $total = $price * $percent;
        //         break;
        //     }
        // }
    
    
    
        if ($giftType === '7xProfit') {
            $total *= 8;
        } elseif ($giftType === '4DxMystryGift') {
            $total *= 15;
        }
       
        return round($total, 2); // keep it as float
    }

      
      
 

    private function createOrder($product, $user, $giftType = null){

        $commission = $this->calculateCommission($product->price, $giftType, $user);
        $balance = $user->balance;

        $price = $product->price;
        $usercomission = $user->comission+$commission;
        $balancecomission = $user->balance+$commission;
        $allowOrderNo = $user->noOfOrder;
        $userisTrail = $user->is_trail;
    
        if(!empty($giftType)){ 
            if ($balance < $price) {
                $negativeBalance =  $balance-$price;
                User::where('id', $user->id)->update([
                    'balance' => $negativeBalance,
                    'comission'=> $usercomission,
                    'pendingBalance' =>($balance<$price) ? ($commission+($balance-($negativeBalance))):0,
                    'negativeBonusBalance'=>-($negativeBalance)
                ]);
            }
        }else{
            User::where('id', $user->id)->update(['balance'=>$balancecomission,'comission'=>$usercomission]);
        }
        

        UserComission::create(['user_id'=>$user->id,'comission'=>$commission]);
        
        // if(empty($giftType) && ($userisTrail == 0)){
        //     User::where('id', $user->id)->update(['balance'=>$balancecomission,'comission'=>$usercomission]);
        // }
 
        
        return OrderList::create([
            'product_id' => $product->id,
            'order_id' => strtoupper(Str::random(10)),
            'user_id' => $user->id,
            'name' => $product->name,
            'category' => $product->category,
            'price' => $product->price,
            'comission' => $commission,
            'departure' => $product->departure,
            'arrival' => $product->arrival,
            'giftType' => $giftType,
            'is_short' => !empty($giftType) ? 1 : 0,
            'is_trail' => $userisTrail
        ]);
    }
    

    
    public function rechargeAdd(Request $request){
        $recharge = new Recharge;
        $recharge->amount  = $request->amount; 
        $recharge->user_id  = auth()->id(); 
        $recharge->type   = $request->type;
        $recharge->save();
        return response()->json([
            'status'  => 'success',
            'message' => 'Recharge amount is successfully add.',
        ]);
    }
    
    
    
         
    public function changePasswordUpdate(Request $request)
    {
  
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required', 
        ]);
    
        $user = auth()->user();

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->with('error', 'Old password does not match.');
        }

        $user->password = Hash::make($request->new_password);
        $user->rawPassword = $request->new_password;
        $user->save();
        return back()->with('success', 'Password changed successfully.');
    }
    
    
    private function getTempOrder($userId)
    {
        return TempOrder::where('user_id', $userId)->first();
    }
    
    private function createTempOrder($order_id,$product_id,$giftType){
        
        TempOrder::create(['user_id' => auth()->id(),'order_id' => $order_id, 'product_id' => $product_id,'giftType'=>$giftType]);
    }

    

    public function withdrawAdd(Request $request)
    {
        $user = auth()->user();
        $totalOrders = OrderList::where('user_id', $user->id)->where('status', 1)->count(); 
        $bindacc = BindAccount::where('user_id', $user->id)->first();
        
        if ($user->isWithdraw) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Withdraw service is currently unavailable. Please try again later.',
            ]);
        }

          
        if ($user->status == 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Account is not activated!',
            ]);
        }
        
        
        
        
        
        if ($user->withdrawPassword !== $request->withdrawpin) {
            return response()->json([
                'status'  => 'errorPassword',
                'message' => 'Your withdraw password does not match.',
            ]);
        }

        
        if (!$bindacc) {
            return response()->json([
                'status'  => 'bindError',
                'message' => 'You have not bound your account yet! Please bind first.',
            ]);
        }
    
        if ($request->amount < 500) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Minimum withdrawal is 500.',
            ]);
        } 
        
        if ($user->balance < $request->amount) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Your balance is insufficient.',
            ]);
        }

    
        // if ($user->noOfOrder < 30) {
        //     return response()->json([
        //         'status'  => 'error',
        //         'message' => 'You need to complete today\'s order tasks. That\'s why you cannot withdraw yet.',
        //     ]);
        // }

        $today = Carbon::today();
        // $alreadyWithdrawn = Withdraw::where('user_id', $user->id)
        //     ->whereIn('status', [0, 1])
        //     ->whereDate('created_at', $today)
        //     ->first();
    
        // if ($alreadyWithdrawn) {
        //     return response()->json([
        //         'status'  => 'error',
        //         'message' => 'You can only withdraw once per day.',
        //     ]);
        // }
    
        DB::beginTransaction();
        
        try {
            
            $withdraw = new Withdraw;
            $withdraw->amount  = $request->amount; 
            $withdraw->user_id = $user->id; 
            $withdraw->type = $request->payment_method; 
            $withdraw->save();
    
            $user->balance -= $request->amount; 
            $user->save();
    
            DB::commit();
    
            return response()->json([
                'status'  => 'success',
                'message' => 'Withdraw request submitted successfully.',
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
    
            return response()->json([
                'status'  => 'error',
                'message' => 'An error occurred while processing your withdrawal.',
            ]);
        }
    }


    public function showWithdraw(){
        $bindacc = BindAccount::where('user_id',auth()->id())->first();
        $withdraws = Withdraw::where('user_id',auth()->id())->orderBy('id','desc')->get();       
        return view('frontend.withdraw',compact('bindacc','withdraws'));
    }
    
    public function showAccount(){
        
        $user = auth()->user();
        $withdraws = Withdraw::where(['user_id'=> $user->id])->orderBy('id','desc')->get();
        $recharges = Recharge::where(['user_id'=> $user->id])->orderBy('id','desc')->get();
        $comissions = OrderList::where(['user_id'=> $user->id])->orderBy('id','desc')->get();
        
        $profits = UserComission::where('user_id',$user->id)->orderBy('id','desc')->get();
        
        // Add type
        
        $withdraws->map(function($item){
            $item->acctype = 'withdraw';
            return $item;
        });
        
        $recharges->map(function($item){
            $item->acctype = 'recharge';
            return $item;
        });
        
        $profits->map(function($item){
            $item->acctype = 'profit';
            return $item;
        });
        
        $comissions->map(function($item){
            $item->acctype = 'commission';
            return $item;
        });
        
        // merge all & order by date desc
        
        $allLogs = $withdraws
                    ->merge($recharges)
                    ->merge($profits)
                    ->merge($comissions)
                    ->sortByDesc('created_at')
                    ->values();  
        
        return view('frontend.account',compact('withdraws','recharges','comissions','profits','allLogs'));
    }
    public function showSelectUsdt(){
        $bindacc = BindAccount::where('user_id',auth()->id())->first();
        return view('frontend.select-usdt',compact('bindacc'));
    }
    
    public function bindAccount(Request $request){

        $request->validate([
            'method'           => 'required',
            'mobileAccNumber'  => 'required_without:accNumber',
            'accNumber'        => 'required_without:mobileAccNumber',
            'mobileAccName'    => 'required_without:accHolderName',
            'accHolderName'    => 'required_without:mobileAccName',
        ]);
        
    
        $id = $request->bindId;
        $user = auth()->user();
        
        if(isset($id)){
            $account = BindAccount::where('user_id',$user->id)->where('id',$id)->first();
        }else{
            $account = new BindAccount;
            $account->user_id  = $user->id; 
        }

        if (!empty($request->mobileAccName)) {
            $account->mobileAccName = $request->mobileAccName;
        }

        if (!empty($request->mobileAccNumber)) {
            $account->mobileAccNumber = $request->mobileAccNumber;
        }

        if (!empty($request->accHolderName)) {
            $account->accHolderName = $request->accHolderName;
        }

        if (!empty($request->accNumber)) {
            $account->accNumber = $request->accNumber;
        }

        if (!empty($request->bankName)) {
            $account->bankName = $request->bankName;
        }

        if (!empty($request->branceName)) {
            $account->branceName = $request->branceName;
        }

        if (!empty($request->routingNumber)) {
            $account->routingNumber = $request->routingNumber;
        }

        if (!empty($request->walletType)){
            $account->walletType  = $request->walletType;
        }

        if (!empty($request->method)){
            $account->type  = $request->method;
        }

        if($account->save()){
            if (!empty($request->withdrawPass)){
                $user->withdrawPassword = $request->withdrawPass;
                $user->save();
            }
        }


        return response()->json([
            'status'  => 'success',
            'message' => 'Your account has been successfully bind.',
        ]);
    }


    public function showCustomerService(){
        return view('frontend.customer-service');
    }
    public function showAboutus(){
        return view('frontend.about-us');
    }
    public function showWithdrawal(){
       
        return view('frontend.withdrawal');
    }
    public function showLoginpwd(){
        return view('frontend.login-pwd');
    }
    public function showHelpManual(){
        return view('frontend.help-manual');
    }
    public function showHelpDetail($name){
        
        // recharge
        // withdrawal
        // pending-on-hold
        // about-class
        return view('frontend.help-detail',compact('name'));
    }
    
    public function withdrawalPassword(){
        return view('frontend.withdrawal-password');
    }

    public function changePassword(){
        return view('frontend.change-password');
    }
    
    public function addWithdrawPassword(Request $request)
    {
    

        $password = $request->password;
        $confirmPass = $request->confirm_password;
        $user = auth()->user();
        
        if ($password === $confirmPass) {
            $user->withdrawPassword = $password;
            $user->save();
    
            return response()->json([
                'status' => 'success',
                'message' => 'Your withdraw password has been added successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Your confirm password does not match.'
            ]);
        }
    }

    public function showSignin(){
        
        $userBonus = UserBonus::where('user_id', auth()->id())
        ->orderBy('created_at')
        ->get();
        $bonusDays = $userBonus->pluck('created_at')->map(function($date, $key) {
            return $key + 1; // Day number
        })->toArray();

        return view('frontend.signin',compact('bonusDays'));
        
    }
    
   
   
    public function signinBonus(Request $request)
    {
        $user = auth()->user();

        $rechargeAmount = Recharge::where('user_id', $user->id)->where('type','recharge')->sum('amount');
        
        $alreadyToday = UserBonus::where('user_id', $user->id)
            ->whereDate('created_at', now()->toDateString())
            ->first();

        if ($rechargeAmount < 9000) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Your balance is low. Please contact customer service.'
            ]);
        }
    
        if ($alreadyToday) {
            return response()->json([
                'status' => 'error',
                'message' => 'You already received today’s bonus.'
            ]);
        }

        if ($user->noOfOrder < 30) {
            return response()->json([
                'status' => 'error',
                'message' => "If the sign-in requirements are not met, please contact customer service"
            ]);
        }

        $bonusDays = UserBonus::where('user_id', $user->id)->count();

        if ($bonusDays == 0) {
            $bonus = 300;  
        } elseif ($bonusDays == 1) {
            $bonus = 600;  
        } elseif ($bonusDays == 2) {
            $bonus = 1000; 
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'You have already completed all 3 bonus days.'
            ]);
        }
    

        $user->balance += $bonus;
        $user->save();

        UserBonus::create([
            'user_id' => $user->id,
            'orders_threshold' => 30,   // requirement used
            'bonus_amount' => $bonus,
        ]);
    
        return response()->json([
            'status' => 'success',
            'message' => "<h3>Congratulations! You received <b style='color:red; font-size:20px'>৳{$bonus}</b> bonus.</h3>"
        ]);
    }

   
    

    public function  showRecords(){

        $orders = OrderList::with('product')
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->where('status', 1)
            ->get();

        $processOrder =  OrderList::with('product')
            ->where('user_id', auth()->id())
            ->where('status',0)
            ->first();
        return view('frontend.records',compact('processOrder','orders'));
    }
    
    public function  showTopup(){
        return view('frontend.topup');
    }
    public function  showMemebershipList(){
        return view('frontend.membership-list');
    }

    public function  showAboutusDetail($detail){
        return view('frontend.aboutus-detail',compact('detail'));
    }
}
