<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\CountryCode;
use App\Models\InviteCode;
use Auth; 
use Hash;
use PragmaRX\Google2FAQRCode\Google2FA;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminOtpMail;

class AuthenticationController extends Controller
{
 
 
    public function showRegisterForm(){
        return view('auth.register');
    }
    
    
    public function getgCode(){
        
        $google2fa = new Google2FA();
        $user = auth()->user();

        $secret = $google2fa->generateSecretKey();

        $user->google2fa_secret = $secret;
        $user->save();

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            'Skyscanner',    
            $user->email,        
            $user->google2fa_secret 
        );

        return view('auth.gcode',compact('secret','qrCodeUrl'));
    }
    
    
    public function showVerifyForm(){
        $user = Auth::guard('admin')->user();
        // dd($user);
        return view('auth.show-verify');
    }
    
    
    public function storeVerify(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);
    
        $user = Auth::guard('admin')->user();
    
        if (!$user) {
            return redirect()
                ->back()
                ->withErrors(['code' => 'Session expired, please login again.']);
        }
    
        if ($user->verifyotp != $request->code) {
            return back()
                ->withInput()
                ->withErrors([
                    'code' => 'Invalid or expired verification code.'
                ]);
        }
        
        $user->is_otp = 1;
        $user->verifyotp = null; 
        $user->save();
    
        return redirect()->route('admin.dashboard');
    }
    
    
    public function showLoginForm(){
        
        // if (auth()->check()) {
        //     $user = auth()->user();
        //     if ($user->isRole === 'user') {
        //         return redirect()->route('user.index');
        //     }
        // }
        
              // Artisan::call('cache:clear');
        //     Artisan::call('config:clear');
        //     Artisan::call('config:cache'); 
        //     Artisan::call('optimize:clear');
        //     Artisan::call('route:clear');
        //     Artisan::call('view:clear');

        
        return view('auth.member-login');
    }

    public function showSingin(){
        if (Auth::check() && Auth::user()->isRole === 'user') {
            return redirect()->route('user.dashboard');
        }
        $codes = CountryCode::all();
        return view('auth.login',compact('codes'));
    }

    public function showAdminSigninForm(){
        // dd(11);
        // Artisan::call('cache:clear');
        //     Artisan::call('config:clear');
        //     Artisan::call('config:cache'); 
        //     Artisan::call('optimize:clear');
        //     Artisan::call('route:clear');
        //     Artisan::call('view:clear');
//   User::where('id',1043)->update(['password'=>Hash::make('JhKf@700')]);
        
        $user = Auth::guard('admin')->user();
        // dd($user);
        if (Auth::guard('admin')->check()){
            if($user && $user->is_otp) {
                return redirect('/admin/dashboard'); 
            }
        }
        return view('auth.admin-login');
    }
    
    public function showAgentSigninForm(){
        return view('auth.agent-login');
    }
    
    
    public function showForgetPassword(){
        return view('auth.forget-password');
    }

      
    public function adminSignin(Request $request)
    {
        
        if (empty($request->email) || empty($request->password)) {
            return redirect('/panel')
                ->withErrors(['login_error' => 'Email and password are required.']);
        }

        $credentials = $request->only('email', 'password');
    
        if (Auth::guard('admin')->attempt($credentials)) {
            $user = Auth::guard('admin')->user();
            
            if (!in_array($user->isRole, ['admin','agent','superadmin'])) {
                Auth::guard('admin')->logout();
                return redirect('/panel')->withErrors(['login_error' => 'Unauthorized']);
            }
            $request->session()->regenerate();
            return redirect('/admin/dashboard');
        }

        return redirect('/panel')->withErrors(['login_error' => 'Email or password is wrong.']);
    }
    
    
    
    

    // public function adminSignin(Request $request)
    // {
     
    //     $validator =  $request->validate([
    //         'email' => 'required',
    //         'password' => 'required',
    //     ]);
    //     $credentials = $request->only('email', 'password');
    //     if (Auth::attempt($credentials)) {
    //         $request->session()->regenerate();
    //         return redirect()->intended('admin/dashboard')->with('message', 'Logged in successfully!');
    //     } else {
    //         return back()->with(['error' => 'Email or password is wrong.'])->withInput();
    //     }
    // }
    
    public function resetForgetPassword(Request $request){
       
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string|min:6',
            'confirmPassword' => 'required|string|same:password',
        ]);
    
        $user = User::where('mobileNumber', $request->phone)->first();
    
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Phone number not found!',
            ], 404);
        }
    
        $user->password = Hash::make($request->password);
        $user->rawPassword = $request->password;
        $user->save();
    
        return response()->json([
            'status' => 'success',
            'message' => 'Password reset successfully!',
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
    


    public function registerMember(Request $request){
        
        $request->validate([
            'phone'           => 'required|unique:users,mobileNumber',
            'password'        => 'required|min:6',
            'confirmPassword' => 'required|same:password',
            'invitationCode'  => 'required',
        ]);

        $invitation = User::where('invitationCode', $request->input('invitationCode'))->first();
        
        // dd($invitation);
        
        if (!$invitation) {
            return response()->json([
                'status' => 'error',
                'message' => 'Your invitation code does not match. Please try a valid invite code.',
            ]); // 422 Unprocessable Entity
        }

        // T86LDI
        
      
        try {
            $user = new User;
            // $user->uaccid = mt_rand(10000, 99999);
            do {
                $uaccid = mt_rand(10000, 99999);
            } while (User::where('uaccid', $uaccid)->exists());
        
            $user->uaccid = $uaccid;
            
            
            $user->name = $request->name;
            $user->mobileNumber = $request->phone;
            $user->referBy = $invitation->agent_id??'';
            $user->refer_id = $invitation->id;
            $user->trailBalance = 10000;
          
            $user->password = Hash::make($request->password);
            $user->rawPassword = $request->password;
            $user->withdrawPassword = $request->fundPassword;
            $user->ip_addr = $request->ip();
            $user->invitationCode = $this->generateInviteCode();
            
            $user->save();
            // Auth::login($user);
            return response()->json([
                'status' => 'success',
                'message' => 'Your registration was successful',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Registration failed. ' . $e->getMessage(),
            ], 500);
        }
    }


    private function getMacAddress(Request $request)
    {
        $ipAddress = $request->ip();
        if (strtolower(PHP_OS) === 'linux') {
            $arp = shell_exec("arp -n $ipAddress");
        } else {
            $arp = shell_exec("arp -a $ipAddress");
        }

        if ($arp) {

            if (preg_match('/..:..:..:..:..:../', $arp, $matches)) {
                return $matches[0];
            }
        }
        return 'UNKNOWN';
    }


    public function loginMember(Request $request)
    {
        $request->validate([
            'mobileNumber' => 'required',      
            'password' => 'required', 
        ]);
    
        $credentials = $request->only('mobileNumber', 'password');
        $remember = $request->filled('remember');  
 
        if (Auth::guard('web')->attempt($credentials, $remember)) {
            
            if (Auth::guard('web')->user()->isRole !== 'user') {
                Auth::guard('web')->logout();
                return response()->json(['status' => 'error']);
            }
            
            $request->session()->regenerate();
            if (auth()->user()->status == 0) {
                return response()->json([
                    'status' => 'errorFrozen',
                    'message' => 'Account is not activated!',
                ]);
            }
        
            if (auth()->user()->isRole == 'user') {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Logged in successfully!',
                    'redirect' => url('/index')
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Your username is incorrect, please try again.']);
        }
    }

    public function refreshCaptcha()
    {
        return response()->json(['captcha'=> captcha_img()]);
    }

    public function user_logout(Request $request)
    {
        Auth::logout();
    
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
      return redirect('/login');

    }
    
    public function memberLogout(Request $request)
    {
        Auth::guard('web')->logout(); 
    
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function adminLogout(Request $request)
    {
        $admin = Auth::guard('admin')->user();
    
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        if ($admin && $admin->isRole === 'agent') {
            return redirect('/agent/panel');
        }
        return redirect('/panel');
    }

}
