@extends('layout')
@section('title','All Rooms')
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
                        <li class="breadcrumb-item active" aria-current="page">Rooms</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!------ /Page Head Section ------>
<!------ All-Rooms ------>
<div class="all-rooms">
    <div class="container-lg container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="row">
                @foreach($rooms as $item)
                <input type="hidden" name="id" value="{{$item->id}}">
                    <div class="col-lg-6 col-md-12">
                        <div class="room-box">
                            <div class="room-image">
                                @if($item->room_status == "published")
                                    @php $data = explode(',',$item->room_img); @endphp
                                    <div class="item">
                                        <img src="{{asset('rooms/'.$data[0])}}" alt="">
                                    </div>
                                @endif
                            </div>
                            @php $check_in = date('Y-m-d'); @endphp
                                @if(isset($_GET['check_in']) && $_GET['check_in'] != '')
                                @php $check_in = $_GET['check_in']; @endphp
                            @endif
                            @php $check_out = date('Y-m-d', strtotime('+1 day')); @endphp
                                @if(isset($_GET['check_out']) && $_GET['check_out'] != '')
                                @php $check_out = $_GET['check_out']; @endphp
                            @endif
                            @php $guest = 1; @endphp
                                @if(isset($_GET['guest']) && $_GET['guest'] != '')
                                @php $guest = $_GET['guest']; @endphp
                            @endif
                            <div class="room-desc">
                                <h4 class="title"><a href="{{url('/rooms/'.$item->id)}}">{{$item->name}}</a></h4>
                                <p class="desc">{{$item->description}}</p>
                                <form action="{{url('/booking/'.$item->id)}}">
                                    @csrf
                                    <input type="hidden" name="room_id" value="{{$item->id}}">
                                    <input type="hidden" name="check_in" value="{{$check_in}}">
                                    <input type="hidden" name="check_out" value="{{$check_out}}">
                                    <input type="hidden" name="guest" value="{{$guest}}">
                                    @if(!in_array($item->id,$booking))
                                        @if(session()->has('user_name'))
                                        @foreach($settings as $setting)
                                            <button type="submit" class="btn1 btn">Book Now For {{$setting->cur_format}}{{$item->price}}</button>
                                        @endforeach
                                        @else
                                            <a href="{{url('/user_login')}}" class="btn1 btn">Book Now For Rs.{{$item->price}}</a>
                                        @endif
                                    @else
                                        <span class="error">This Room is Booked.</span>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
                
            </div>
                <ul class='pagination justify-content-center'>
                    <li>{{$rooms->appends(request()->query())->links()}}</li>
                </ul>
            </div>
            
            <div class="col-md-4">
                <div class="booking-form">
                    <div class="booking-form-inner">
                        <form action="{{url('/all_rooms')}}" >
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
                                    <input type="submit" style="width:100%;" name="submit" class="btn1 btn" value="Check Availability">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!------/All-Rooms------>
@stop
@section('pageJsScripts')
<script src="{{asset('assets/js/owl.carousel.js')}}"></script>
<script>
    var owl = $('.owl-carousel');
        owl.owlCarousel({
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

