<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="site-url" content="{{ url('/') }}">
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/skeletabs.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/sweetalert-bootstrap-4.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/owl.theme.default.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/font-awesome.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/flexslider.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/fontawesome-free/css/all.min.css')}}">
    @foreach($settings as $color)
        <style> :root{ --main-color: {{$color->theme_color}}; } </style>
    @endforeach
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <div id="header" class="py-3">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-menu">
                        <nav class="navbar navbar-expand-lg navbar-light p-0">
                            @foreach($settings as $item)
                                <div class="logo">
                                    @if($item->site_logo == '')
                                        <a href="{{url('/')}}"><h4>{{$item->site_name}}</h4></a>
                                    @else
                                        <a href="{{url('/')}}"><img src="{{asset('site/'.$item->site_logo)}}" alt="{{$item->site_name}}" width="180px"></a>
                                    @endif
                                </div>
                            @endforeach
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                                <ul class="navbar-nav">
                                    <li class="nav-item mr-lg-4 {{(Request::path() == '/')? 'active':''}}">
                                        <a class="nav-link px-3" href="{{url('/')}}">Home <span class="sr-only">(current)</span></a>
                                    </li>
                                    <li class="nav-item mr-lg-4 {{(Request::path() == 'about')? 'active':''}}">
                                        <a class="nav-link" href="{{url('/about')}}">About Us</a>
                                    </li>
                                    <li class="nav-item dropdown mr-lg-4 {{(Request::path() == 'all_rooms')? 'active':''}}">
                                        <!-- <button class="btn nav-item {{(Request::path() == 'all_rooms')? 'active':''}}" style="line-height:normal;padding:0px;"> -->
                                            <a class="nav-link" href="{{url('/all_rooms/')}}">Rooms</a>
                                        <!-- </button> -->
                                        <!-- <span type="button" style="background:var(--main-color);color:#fff;line-height:22px;height:18px;padding:0px 5px;border:none;" class="btn btn-danger dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </span>
                                        <div class="dropdown-menu">
                                            @foreach($room as $item)
                                                @if($item->room_status == 'published')
                                                    <a class="dropdown-item" href="{{url('/rooms/'.$item->id)}}">{{$item->name}}</a>
                                                @endif
                                            @endforeach
                                        </div> -->
                                    </li>
                                    <li class="nav-item {{(Request::path() == 'contact')? 'active':''}}">
                                        <a class="nav-link" href="{{url('/contact')}}">Contact Us</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="register-btn">
                            @if(Session::has('user_name'))
                                <ul class="navbar-nav ml-auto">
                                    <div class="dropdown">
                                        <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Hello, {{session()->get('user_name')}}
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="{{url('/profile')}}">My Profile</a>
                                            <a class="dropdown-item" href="{{url('/bookings')}}">My Bookings</a>
                                            <a class="dropdown-item" href="{{url('/changepassword')}}">Change Password</a>
                                            <a class="dropdown-item logout user-logout" href="javascript:void(0)">Log Out</a>
                                        </div>
                                    </div>
                                </ul>
                            @else
                                <a href="{{url('/user_login')}}" class="btn login-btn">Login</a>
                                <a href="{{url('/signup')}}" class="btn signup-btn">Sign Up</a>
                            @endif
                    </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
