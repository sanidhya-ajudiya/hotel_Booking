@extends('layout')
@section('title',$siteInfo->site_name)
@section('content')
<!------ BANNER ------>
<div id="banner">
      <div class="flexslider">
         <ul class="slides">
         @foreach($banner as $item)
            @if($item->status == 'published')
           <li class="banner-img" style="background-image: url({{asset('banner/'.$item->banner_img)}})">
             <div class="container">
               <div class="row">
                 <div class="col-md-12 col-sm-12">
                   <div class="banner-description">
                      <h1>{{$item->title}}</h1>
                      <p>{{$item->subtitle}}</p>
                   </div>
                 </div>
               </div>
            </div>
           </li>
           @endif
        @endforeach
         </ul>
       </div>
</div>
<!------/BANNER------>

<!------ BOOKING-FORM ------>
<div class="booking-form py-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="booking-form-inner p-md-5 p-sm-4" style="background:#eee;">
                    <form action="{{url('/all_rooms')}}">
                        <div class="row">
                            <div class="col-lg-3 col-md-4">
                                <div class="form-group">
                                    <label for=""><b>Check-In</b></label>
                                    <input type="date" class="form-control" name="check_in" value="{{date('Y-m-d')}}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4">
                                <div class="form-group">
                                    <label for=""><b>Check-Out</b></label>
                                    <input type="date" class="form-control" name="check_out" value="{{date('Y-m-d', strtotime('+1 day'))}}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4">
                                <div class="form-group">
                                    <label for=""><b>Guests</b></label>
                                    <input type="number" class="form-control" name="guest" placeholder="Guest" value="1">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-12">
                                <div class="form-group" style="padding-top: 31px;">
                                    <input type="submit" name="submit" class="btn1 btn" value="Check Availabilty">
                                </div>
                            </div>                      
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!------/BOOKING-FORM------>

<!------ OUR-FACILITY ------>
<div class="our-facility">
    <div class="container-lg container-fluid">
        <h2 class="section-heading">Our Facilities</h2>
        <div class="row">
            <div class="col-md-12">
                <div class="owl-carousel owl-theme">
                    @foreach($facility as $item)
                        @if($item->status == "published")
                            <div class="item">
                                <img class="facility-img" src="{{asset('facilities/'.($item->img ?: 'default.png'))}}" alt="">
                                <div class="title">
                                    <h3>{{$item->name}}</h3>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
                
            </div>
        </div>
    </div>
</div>
<!------/OUR-FACILITY------>

<!------ OUR-ROOMS ------>
<div class="our-rooms">
    <div class="container-lg container-fluid">
        <h2 class="section-heading">Our Rooms</h2>
        <div id="skltbsResponsive" class="skltbs">
            <ul role="tablist" class="skltbs-tab-group roomcategory_list">
                @foreach($category as $cat)
                <li role="presentation" class="skltbs-tab-item"><a role="tab" class="skltbs-tab" href="#{{$cat->category_id}}">{{$cat->name}}</a></li>
                @endforeach
            </ul>
 
            <div class="skltbs-panel-group">
                @foreach($category as $cat)
                    <div role="tabpanel" id="#{{$cat->category_id}}" class="skltbs-panel">
                        <div class="row">
                            @foreach($room as $item)
                                @if($item->room_status == 'published')
                                    @if($item->room_category == $cat->category_id)
                                    <div class="col-lg-4 col-md-6">
                                        <div class="room-box">
                                            @php $data = explode(',',$item->room_img); @endphp
                                            <div class="room_image">
                                                <a href="{{url('/rooms/'.$item->id)}}"><img src="{{asset('rooms/'.$data[0])}}" alt=""></a>
                                            </div>
                                            <div class="room_desc">
                                                <h4 class="title"><a href="{{url('/rooms/'.$item->id)}}">{{$item->name}}</a></h4>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>    
</div>
<!------/OUR-ROOMS------>
@stop
