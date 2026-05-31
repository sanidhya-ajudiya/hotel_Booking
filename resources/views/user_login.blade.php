@extends('layout')
@section('title','User Login')
@section('content')
<!------ Page Head Section ------>
<div class="page-heading py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2 class="m-0">Log In</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Log In</li>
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
                    <form class="form-horizontal" id="user_login" method ="POST" autocomplete="off">
                        <h3 class="user-heading">User Login</h3>
                        @csrf
                        <input type="hidden" class="url" value="{{url('/')}}" >
                        <div class="form-group">
                            <!-- <label>User email</label> -->
                            <input type="email" name="useremail" class="form-control" placeholder="Email Address" required>
                        </div>
                        <div class="form-group">
                            <!-- <label>Password</label> -->
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <input type="submit"  name="save" class="btn1 btn btn-block mb-3" value="Login" required />
                        <span class="forgot-password"><a href="{{url('/forgot-password')}}">Forgot password?</a></span>
                        
                    </form>
                    <!-- Form End-->
                </div>
            </div>
        </div>
    </div>
</div>
@stop