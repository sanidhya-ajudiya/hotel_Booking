@extends('layout')
@section('title','Contact Us')
@section('content')
<!------ Page Head Section ------>
<div class="page-heading py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2 class="m-0">Contact Us</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!------ /Page Head Section ------>
<!------ CONTACT ------>
<div class="contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-7">
                <div class="contact-form">
                    <h3 class="title">Your Question?</h3>
                    <form class="form-horizontal" id="message"  method="POST">
                        @csrf
                        <input type="hidden" class="url" value="{{url('/contact')}}" >
                        <div class="form-group">
                            <label for="">Your Name</label>
                            <input type="text" name="name" placeholder="Your Name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="">Email</label>
                            <input type="email" name="email" placeholder="Your Email" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="">Your Message</label>
                            <textarea name="message" id="" placeholder="Your Message" class="form-control" cols="30" rows="5"></textarea>
                        </div>
                        <input type="submit" class="btn1 btn" value="Send Message">
                    </form>
                </div>
            </div>
            <div class="offset-lg-1 col-lg-5 col-md-5">
                <div class="contact-box">
                    @foreach($settings as $item)
                    <div class="contact-details">
                        <h4 class="title">Contact Us:</h4>
                        <span>+91-{{$item->phone}}</span>
                        <p>{{$item->email}}</p>
                    </div>
                    <div class="contact-details">
                        <h4 class="title">Address:</h4>
                        <p>{{$item->address}}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!------/CONTACT------>

@stop