@extends('layouts.frontend-app')
@section('content')

    <header data-v-6c702a1b="" data-v-38448419="" class="login">
        <div data-v-6c702a1b=""  style="padding: 0px 4vh; text-align: left; color: white;">
            <div data-v-6c702a1b=""  style="font-size: 42px; font-weight: bold; padding-top: 33vh;text-transform:uppercase">
                <p data-v-6c702a1b="">Book your</p>
                <p data-v-6c702a1b="">flight in minutes</p>
                
            </div>
            <p data-v-6c702a1b="" style="font-size: 14px; margin-top: 3vh;">Our offers a wide selection of flights, a convenient search engine, and reliable booking options.</p>
            <a href="{{URL('/login')}}"  data-v-6c702a1b="" class="van-button van-button--default van-button--normal" style="width: 100%; background: rgb(6, 35, 78); font-size: 23px; color: rgb(255, 255, 255); border-radius: 5px; border: none; margin-top: 2vh;">
                <div data-v-6c702a1b="" class="van-button__content" >
                    <span data-v-6c702a1b="" class="van-button__text">Log In</span>
                </div>
            </a>
            <div data-v-6c702a1b=""  style="border-bottom: 1px solid rgb(255, 255, 255); font-size: 23px; display: inline-block; margin-top: 2.5vh;">
                <div data-v-6c702a1b=""  style="display: flex; align-items: center;">
                    <a href="/register" data-v-6c702a1b="" style="color:white">Sign Up</a>
                    <i data-v-6c702a1b="" class="van-icon van-icon-arrow" style="color: rgb(255, 255, 255); font-size: 14px;"><!----></i>
                    <i data-v-6c702a1b="" class="van-icon van-icon-arrow" style="margin-left: -5px; color: rgb(255, 255, 255); font-size: 14px;"><!----></i>
                </div>
            </div>
        </div>
        <div data-v-5fd34f82="" data-v-6c702a1b=""></div>
    </header>

@endsection