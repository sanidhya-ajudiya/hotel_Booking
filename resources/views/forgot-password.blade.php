@extends('layout')
@section('title','Forgot Password')
@section('content')
<!------ Page Head Section ------>
<div class="page-heading py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2 class="m-0">Forgot Password</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Forgot Password</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!------ /Page Head Section ------>
<div id="user-content">
    <div class="container">
        <div class="row">
              <div class="offset-md-4 col-md-4">
                @if (Session::has('message'))
                    <div class="alert alert-success" role="alert">
                    {{ Session::get('message') }}
                    </div>
                @endif
                <div class="signup-form">
                    <!-- Form Start -->
                    <form class="form-horizontal" action="{{url('forgot-password')}}" method ="POST" autocomplete="off">
                        <h3 class="user-heading">Enter Email</h3>
                        @csrf
                        <input type="hidden" class="url" value="{{url('/')}}" >
                        <div class="form-group">
                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                            @if ($errors->has('email'))
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            @endif
                        </div>
                        <input type="submit"  name="save" class="btn1 btn btn-block mb-3" value="Send Password Reset Link" required />
                        <span class="forgot-password"><a href="{{url('/user_login')}}">Back to Login</a></span>
                    </form>
                    <!-- Form End-->
                </div>
            </div>
        </div>
    </div>
</div>
@stop