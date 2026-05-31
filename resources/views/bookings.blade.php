@extends('layout')
@section('title','My Bookings')
@section('content')
<!------ Page Head Section ------>
<div class="page-heading py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2 class="m-0">My Bookings</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">My Bookings</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!------ /Page Head Section ------>
<div id="user-content">
    <div class="container">
        <h3 class="booking-heading">Latest Recent Bookings</h3>
        <table class="table table-bordered">
            <thead class="thead-dark">
                <th>S No.</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Room Name</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Booking Date</th>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                   <?php  $id = 0; 
                   $id++; ?>
                <tr>
                    <td>{{$id}}</td>
                    <td>{{$booking->user_name}}</td>
                    <td>{{$booking->user_phone}}</td>
                    <td>{{$booking->room_name}}</td>
                    <td>{{date('d F,Y',strtotime($booking->check_in))}}</td>
                    <td>{{date('d F,Y',strtotime($booking->check_out))}}</td>
                    <td>{{date('d F,Y',strtotime($booking->created_at))}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@stop