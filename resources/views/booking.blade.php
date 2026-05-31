@extends('layout')
@section('title','Booking')
@section('content')
<!------ YOUR-INFORMATION ------>
<div class="booking">
    <div class="container-lg container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="booking-form form-responsive">
                    <h3 class="title">Your Information</h3>
                    @foreach($users as $user)
                    <form class="form-horizontal" id="booking_form"  method="POST">
                        @csrf
                        <div class="row">
                            @foreach($rooms as $room1)
                                <input type="hidden" class="url" value="{{url('/booking/'.$room1->id)}}" >
                                <input type="hidden" name="room_id" value="{{$room1->id}}">
                                <input type="hidden" name="room_name" value="{{$room1->name}}">
                                <input type="hidden" name="room_quantity" value="{{$room1->room_quantity}}">
                                @php 
                                    $price = $room1->price;
                                    $taxRate = $settings[0]->tax;
                                    $taxtotal= $price*$taxRate/100;
                                    $total = $price+$taxtotal;
                                @endphp
                                <input type="hidden" name="total_price" value="{{$total}}">
                            @endforeach
                            <input type="hidden" name="total_guests" value="1">
                            
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Your Name</label>
                                        <input type="text" name="name" placeholder="Your Name" class="form-control" value="{{$user->name}}">
                                    </div>                        
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Email</label>
                                        <input type="email" name="email" placeholder="Your Email" class="form-control" value="{{$user->email}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Phone</label>
                                        <input type="number" name="phone" placeholder="Your Number" class="form-control" value="{{$user->phone}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">City</label>
                                        <input type="text" name="city" placeholder="Your City" class="form-control" value="{{$user->city}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">State</label>
                                        <input type="text" name="state" placeholder="Your State" class="form-control" value="{{$user->state}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Country</label>
                                        <input type="text" name="country" placeholder="Your Country" class="form-control" value="{{$user->country}}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="">Address</label>
                                        <textarea name="address" id="" placeholder="address" cols="30" rows="3" class="form-control"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="">Message</label>
                                        <textarea name="requests" id="" placeholder="Write Something" cols="30" rows="5" class="form-control"></textarea>
                                    </div>
                                </div>
                                <!-- <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="hidden" name="check-in" value="@php echo date('Y-m-d') @endphp" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="hidden" name="check-out" value="@php echo date('Y-m-d', strtotime('+1 day')) @endphp" class="form-control">
                                    </div>
                                </div> -->
                            
                        </div>
                        
                        <button type="submit" class="main-btn btn-filled btn1 btn payment-checkout-btn" data-processing-text="Processing. Please wait..." data-error-header="Error">Checkout</button>
                        <!-- <input type="submit" class="btn btn-danger" value="Checkout"> -->
                    </form>
                    @endforeach
                </div>
            </div>
            <div class="col-md-4">
                <div class="room-sidebar">
                    @foreach($rooms as $item)
                    <div class="sidebar-img">
                        @php $data = explode(',',$item->room_img) @endphp
                        <img src="{{asset('rooms/'.$data[0])}}" alt="" style="width:100%;">
                    </div>
                    @endforeach
                    <div class="sidebar-desc">
                        
                        <h5 class="title">Your Reservation</h5>
                        @php $check_in = date('Y-m-d'); @endphp
                            @if(isset($_GET['check_in']) && $_GET['check_in'] != '')
                            @php $check_in = $_GET['check_in']; @endphp
                        @endif
                        <p><b>Check-In:</b> @php echo date('d F,Y',strtotime($check_in)); @endphp</p>
                        @php $check_out = date('Y-m-d', strtotime('+1 day')); @endphp
                            @if(isset($_GET['check_out']) && $_GET['check_out'] != '')
                            @php $check_out = $_GET['check_out']; @endphp
                        @endif
                        <p><b>Check-Out:</b> @php echo date('d F,Y',strtotime($check_out)); @endphp</p>
                        @php $guest = 1; @endphp
                            @if(isset($_GET['guest']) && $_GET['guest'] != '')
                            @php $guest = $_GET['guest']; @endphp
                        @endif 
                        <!-- calculate no's of days -->
                        @php
                            $date1 = new DateTime($check_in);
                            $date2 = new DateTime($check_out);
                            $interval = $date1->diff($date2);
                            $days = $interval->days;
                        @endphp
                            
                        <p><b>Number of Days:</b> @php echo $days; @endphp</p>
                        <p><b>Number of guests:</b> @php echo $guest; @endphp</p>
                        <p><b>Price:</b> {{$settings[0]->cur_format}}{{$price}}</p>
                        <p><b>Tax:</b> {{$settings[0]->tax}}%</p>
                    </div>
                    
                    <div class="total-amount">
                    @foreach($rooms as $item1)
                            @php 
                                $price = $item1->price*$days;
                                $taxRate = $settings[0]->tax;
                                $taxtotal= $price*$taxRate/100;
                                $total = $price+$taxtotal;
                            @endphp
                            @foreach($settings as $setting)
                            <p class="mb-0">Total: {{$setting->cur_format}}{{$total}}</p>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!------/YOUR-INFORMATION------>
@stop

@section('pageJsScripts')
<script src="https://checkout.razorpay.com/v1/checkout.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function(){
        var razorpay = new Razorpay({
                key: '{{ env('RAZOR_KEY') }}',
                amount: '{{$total*100}}', 
                name: '{{$rooms[0]->name}}',
                order_id: '',
                handler: function (transaction) {
                    console.log(transaction);
                    var form = $('#booking_form');
                    form.append($('<input type="hidden" name="razorpay_payment_id">').val(transaction.razorpay_payment_id));
                    form.append($('<input type="hidden" name="razorpay_order_id">').val(transaction.razorpay_order_id));
                    form.append($('<input type="hidden" name="razorpay_signature">').val(transaction.razorpay_signature));
                    form.submit();
                }
            });

            $(document).off('click', '.payment-checkout-btn').on('click', '.payment-checkout-btn', function (event) {
                event.preventDefault();
                    razorpay.open();
            });
    });

</script>

@stop
