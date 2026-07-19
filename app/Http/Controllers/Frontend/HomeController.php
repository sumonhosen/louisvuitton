<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view('frontend.index');
    }
    public function showHomePage(){
        return view('home');
    }
    
    public function showTask(){
        return view('frontend.task');
    }
    public function showEvent(){
        return view('frontend.event');
    }
}
