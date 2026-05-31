@extends('layout')
@section('title','My Profile')
@section('content')
<!------ Page Head Section ------>
<div class="page-heading py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2 class="m-0">My Profile</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">My Profile</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!------ /Page Head Section ------>
<div id="user-content">
    <div class="container">
        <div class="offset-md-3 col-md-6">
            <h3 class="profile-heading">My Profile</h3>
            <div class="profile-box">
                <table class="table">
                    <tbody class="profile-item">
                        @foreach($users as $item)
                        <input type="hidden" name="user_id" value="{{$item->user_id}}">
                        <tr>
                            <th>Name:</th>
                            <th><span>{{$item->name}}</span></th>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <th><span>{{$item->email}}</span></th>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <th><span>{{$item->phone}}</span></th>
                        </tr>
                        <tr>
                            <th>City:</th>
                            <th><span>{{$item->city}}</span></th>
                        </tr>
                        <tr>
                            <th>State:</th>
                            <th><span>{{$item->state}}</span></th>
                        </tr>
                        <tr>
                            <th>Country:</th>
                            <th><span>{{$item->country}}</span></th>
                        </tr>
                        <tr>
                            <th>Pin Code:</th>
                            <th><span>{{$item->pin_code}}</span></th>
                        </tr>
                        <tr>
                            <th>
                                <button type="button" value="{{$item->user_id}}" class="btn1 btn updatebtn" data-toggle="modal" data-target="#exampleModal">
                                Update
                                </button>
                            </th>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                

                <!-- Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Update Profile</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <div class="modal-body">
                                <form class="form-horizontal" method="POST" id="updateprofile">
                                    @csrf
                                    <input type="hidden" class="url" value="{{url('/updateprofile/'.session()->get('user_id'))}}">
                                    <input type="hidden" name="user_id" id="user_id">
                                    <div class="form-group">
                                        <label for="">Name</label>
                                        <input type="text" name="name" id="name" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Phone</label>
                                        <input type="number" name="phone" id="phone" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="">City</label>
                                        <input type="text" name="city" id="city" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="">State</label>
                                        <input type="text" name="state" id="state" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Country</label>
                                        <input type="text" name="country" id="country" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Pin Code</label>
                                        <input type="text" name="code" id="code" class="form-control">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn1 btn" value="Update">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('pageJsScripts')

<script>
    $(document).ready(function(){
        $(document).on("click", '.updatebtn', function(){
            var user_id = $(this).val();
            //alert(user_id);
            $('#exampleModal').modal('show');

            $.ajax({
                type: 'GET',
                url: '/hotel-booking/updateprofile/'+user_id,
                success: function(response){
                    //console.log(response.user.name);
                    $('#user_id').val(user_id);
                    $('#name').val(response.user.name);
                    $('#phone').val(response.user.phone);
                    $('#city').val(response.user.city);
                    $('#state').val(response.user.state);
                    $('#country').val(response.user.country);
                    $('#code').val(response.user.pin_code);
                }
            });
        });
    });
</script>

@stop