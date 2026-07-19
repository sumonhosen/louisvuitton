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

class AdminUsersController extends Controller
{
    public function index(){
        $users = $this->allusers();
        return view('admin.admin-users.index',compact('users'));
    } 
    
    public function allusers(){
        return User::where('isRole', 'admin')
            ->select('id','name','email','rawPassword')
            ->orderBy('id','desc')->get();
    }
    
    public function searchUser(Request $request)
    {
        $users = User::where('isRole', 'admin')
            ->select('id', 'name', 'email', 'rawPassword')
            ->when($request->name, function ($query, $name) {
                $query->where('name', 'like', '%' . $name . '%');
            })
            ->when($request->email, function ($query, $email) {
                $query->where('email', 'like', '%' . $email . '%');
            })
            ->orderBy('id', 'desc')
            ->get();
    
        $viewusers = view('admin.admin-users.allusers', compact('users'))->render();
    
        return response()->json([
            'html' => $viewusers
        ]);
    }
    
    public function resetAll(Request $request)
    {
        $users = $this->allusers();
        $viewusers = view('admin.admin-users.allusers', compact('users'))->render();
        return response()->json(['status'=>'success','message'=>'User Added Successfully','html'=>$viewusers]);
    }
    
    public function userUpdate(Request $request){
        $user = User::find($request->id);
        $user->uaccid = mt_rand(100000000, 999999999);
        $user->name         = $request->name;
        $user->email        = $request->email;   
        $user->password     = Hash::make($request->password); 
        $user->rawPassword  = $request->password;
        $user->save();
        $users = $this->allusers();
        $viewusers = view('admin.admin-users.allusers', compact('users'))->render();

        return response()->json(['status'=>'success','message'=>'User Updated Successfully','html'=>$viewusers]);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:6',
        ]);
        
        $user = new User;
        $user->uaccid = mt_rand(100000000, 999999999);
        $user->name         = $request->name;
        $user->email        = $request->email;   
        $user->password     = Hash::make($request->password); 
        $user->rawPassword  = $request->password;
        $user->isRole       = 'admin';
        $user->save();
        
        $users = $this->allusers();
        $viewusers = view('admin.admin-users.allusers', compact('users'))->render();

        return response()->json(['status'=>'success','message'=>'User Added Successfully','html'=>$viewusers]);
    }
    
}