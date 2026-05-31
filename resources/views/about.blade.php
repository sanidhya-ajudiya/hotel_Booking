@extends('layout')
@section('title','About Us')
@section('content')
<!------ Page Head Section ------>
<div class="page-heading py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2 class="m-0">About Us</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!------ /Page Head Section ------>

<!------ About-Us ------>
<div class="about-us">
    <div class="container-md container-fluid">
        <div class="row">
            <div class="col-md-12">
                @foreach($settings as $item)
                <div class="about-content">
                    <p class="mb-0">{{$item->about_us}}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<!------/About-Us------>

<!------ Hotel-Rules ------>
<div class="hotel-rules">
    <div class="container-md container-fluid">
        <h2 class="section-heading text-left">Hotel Rules</h2>
        <div class="row">
            <div class="col-md-12">
                <ul class="rules-list">
                    @foreach($rules as $item)
                        <li>{{$item->title}}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
<!------/Hotel-Rules------>

@stop