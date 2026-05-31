@extends('layout')
@section('title','Rooms')
@section('content')
<!------ Page Head Section ------>
<div class="page-heading py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2 class="m-0">Rooms</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{url('/all_rooms')}}">Rooms</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{$rooms[0]->name}}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!------ /Page Head Section ------>
<!------ Rooms ------>
<div class="our-facility">
    <div class="container-lg container-fluid">
        <div class="row">
            @foreach($rooms as $item)
            <input type="hidden" name="id" value="{{$item->id}}">
            <div class="col-md-8">
                <div class="room-heading">
                    <div class="row">
                        <div class="col-md-6 col-sm-6">
                            <h2 class="section-heading">{{$item->name}}</h2>
                            <span class="sub-heading">{{$item->category_name}}</span>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            @foreach($settings as $setting)
                                <p class="room-price">{{$setting->cur_format}}{{$item->price}}<sub>/Night</sub></p>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="owl-carousel owl-theme">
                    @if($item->room_status == "published")
                        @foreach(explode(',',$item->room_img) as $data)
                            <div class="item">
                                <img class="room-img" src="{{asset('rooms/'.$data)}}" alt="">
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="room-description">
                    <p>{{$item->description}}</p>
                    <table class="table table-bordered">
                        <tr>
                            <td><i class="fa fa-bed"></i> Beds :</td>
                            <td>{{$item->bed_quantity}}</td>
                        </tr>
                        <tr>
                            <td><i class="fa fa-user"></i> Adults :</td>
                            <td>{{$item->max_adults}}</td>
                        </tr>
                        <tr>
                            <td><i class="fa fa-users"></i> Children :</td>
                            <td>{{$item->max_children}}</td>
                        </tr>
                    </table>
                    
                </div>
                @if($item->facility_name != '')
                <div class="room-facilities">
                    <h3 class="title">Facilities</h3>
                    <ul class="facility-list">
                        @foreach(explode(',',$item->facility_name) as $data)
                            <li>{{$data}}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @if($rules)
                <div class="room-rules">
                    <h3 class="title">Hotel Rules</h3>
                    <ul class="rules-list">
                    @foreach($rules as $item)
                        <li>{{$item->title}}</li>
                    @endforeach
                    </ul>
                </div>
                @endif
                @if($settings[0]->cancellation != '')
                <div class="room-facilities">
                    <h3 class="title">Cancellation Message</h3>
                    <p>{{$settings[0]->cancellation}}</p>
                </div>
                @endif
            </div>
            @endforeach
            <div class="col-md-4">
                <div class="booking-form">
                    <div class="booking-form-inner">
                    <form action="{{url('/booking/'.$rooms[0]['id'])}}" class="form-horizontal" method="GET">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for=""><b>Check In</b></label>
                                    @php $check_in = date('Y-m-d'); @endphp
                                        @if(isset($_GET['check_in']) && $_GET['check_in'] != '')
                                        @php $check_in = $_GET['check_in']; @endphp
                                    @endif
                                    <input type="date" class="form-control" name="check_in" value="{{$check_in}}">
                                </div>
                                <div class="form-group">
                                    <label for=""><b>Check Out</b></label>
                                    @php $check_out = date('Y-m-d', strtotime('+1 day')); @endphp
                                        @if(isset($_GET['check_out']) && $_GET['check_out'] != '')
                                        @php $check_out = $_GET['check_out']; @endphp
                                    @endif
                                    <input type="date" class="form-control" name="check_out" value="{{$check_out}}">
                                </div>
                                <div class="form-group">
                                    <label for=""><b>Guests</b></label>
                                    @php $guest = 1; @endphp
                                        @if(isset($_GET['guest']) && $_GET['guest'] != '')
                                        @php $guest = $_GET['guest']; @endphp
                                    @endif 
                                    <input type="number" class="form-control" name="guest" placeholder="Guests" value="{{$guest}}">
                                </div>
                                @if(session()->has('user_name'))
                                    <input type="submit" style="width:100%;" name="submit" class="btn1 btn" value="Book Now">
                                @else
                                    <a href="{{url('/user_login')}}" class="btn1 btn btn-block">Book Now</a>
                                @endif
                                <!-- <input type="submit" style="width:100%;" name="submit" class="btn1 btn" value="Book Now"> -->
                            </div>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!------/Rooms------>
@stop
@section('pageJsScripts')
<script src="{{asset('assets/js/owl.carousel.js')}}"></script>
<script>
    var owl = $('.owl-carousel');
        owl.owlCarousel({
            margin: 30,
            loop: true,
            nav: true,
            responsive: {
            0: {
                items: 1
            },
            600: {
                items: 1
            },
            1000: {
                items: 1    
            }
            }
        })
</script>
@stop

