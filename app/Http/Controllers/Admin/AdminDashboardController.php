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
use Hash;

class AdminDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        
        $bankAccount = BindAccount::all();
        $recharges = Recharge::get();
        $withdrawas = Withdraw::get();
        $proudcts = Product::get();
        $orderLists = OrderList::get();
        $totalMembers = User::where('isRole','user')->count();
        
        return view('admin.index',compact('bankAccount','recharges','withdrawas','proudcts','orderLists','totalMembers'));
    }
    public function showSetting(){
        $user = User::find(auth()->id());
        return view('admin.settings.index',compact('user'));
    }
    
    public function  settingStore(Request $request){
        
        $user = User::find(auth()->id());
        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobileNumber = $request->mobileNumber;
        $user->password = Hash::make($request->password);
        $user->rawPassword = $request->password;
        $user->save();
        
        return back()->with(['status'=>'success','message'=>'Your Setting success ']);
        
        
    }
}