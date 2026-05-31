@extends('layout')
@section('content')
<!------ YOUR-INFORMATION ------>
<!------ Page Head Section ------>
<div class="page-heading py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2 class="m-0">Booking Successfull</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Booking Success</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!------ /Page Head Section ------>
<div class="container">
    <div class="row">
        <div class="col-md-12">
        <table class="table table-bordered mt-5">
        @foreach($booking_room as $item)
            <tr>
                <th>Room Details</th>
            </tr>
            <tr>
                <td>Room Name </td>
                <td>{{$item->room_name}}</td>
            </tr>
            <tr>
                <td>Room Price </td>
                <td>{{$settings[0]->cur_format}} {{$item->room_price}}</td>
            </tr>
            <tr>
                <td>Tax ({{$settings[0]->tax}}%)</td>
                <td>{{$settings[0]->cur_format}}{{$item->room_price*$settings[0]->tax/100}}</td>
            </tr>
            <tr>
                <td>Total Amount</td>
                <td>{{$settings[0]->cur_format}}{{$item->room_price*$settings[0]->tax/100+$item->room_price}}</td>
            </tr>
            <tr>
                <th>Booking Details</th>
            </tr>
            <tr>
                <td>Check In</td>
                <td>{{date('d M, Y',strtotime($item->check_in))}}</td>
            </tr>
            <tr>
                <td>Check Out</td>
                <td>{{date('d M, Y',strtotime($item->check_out))}}</td>
            </tr>
            <tr>
                <td>Booking Status</td>
                <td>Booked Successfully</td>
            </tr>
            <tr>
                <th>Person Details</th>
            </tr>
            <tr>
                <td>Name</td>
                <td>{{$item->user_name}}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>{{$item->user_email}}</td>
            </tr>
            <tr>
                <td>Phone</td>
                <td>{{$item->user_phone}}</td>
            </tr>
        @endforeach
        </table>
        <a href="{{url('bookings')}}" class="btn btn1 mb-5">My Bookings</a>
        </div>
    </div>
</div>
<!------/YOUR-INFORMATION------>
@stop