@extends('admin.layout')
@section('title','Edit Room')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
@component('admin.components.content-header',['breadcrumb'=>['Dashboard'=>'admin/dashboard','Rooms'=>'admin/rooms']])
    @slot('title') Edit Rooms @endslot
    @slot('add_btn')  @endslot
    @slot('active') Edit Rooms @endslot
@endcomponent
<!-- Main content -->
<section class="content card">
    <div class="container-fluid card-body">
        <!-- form start -->
        <form class="form-horizontal" id="update_rooms"  method="POST" enctype="multipart/form-data">
            @csrf
            {{ method_field('PUT') }}
            @if($room)
            <div class="row">
                <!-- left column -->
                <div class="col-md-8">
                    <input type="hidden" class="url" value="{{url('admin/rooms/'.$room->id)}}" >
                   <input type="hidden" class="rdt-url" value="{{url('admin/rooms')}}" >
                    <!-- jquery validation -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Room Details</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" name="room_name" placeholder="Name" value="{{$room->name}}">
                            </div>
                            <div class="form-group">
                                <label>Description </label>
                                <textarea name="room_description" placeholder="Description" class="form-control" rows="4" cols="50">{{$room->description}}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Price </label>
                                <input type="number" class="form-control" name="room_price" placeholder="Price" value="{{$room->price}}">
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Number of rooms(quantity)</label>
                                        <input type="number" class="form-control" name="number_of_rooms" placeholder="Number of rooms(quantity)" value="{{$room->room_quantity}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Number of beds</label>
                                        <input type="number" class="form-control" name="number_of_beds" placeholder="Number of beds" value="{{$room->bed_quantity}}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Max adults</label>
                                        <input type="number" class="form-control" name="max_adults" placeholder="Max adults" value="{{$room->max_adults}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Max children</label>
                                        <input type="number" class="form-control" name="max_children" placeholder="Max children" value="{{$room->max_children}}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Room Facilities</label>
                                <select class="form-control select2" name="room_facilities[]" multiple="multiple" style="width:100%;">
                                    <option value="" disabled>Select Facilities</option>
                                    @if(!empty($facility))
                                        @php
                                            $row_facility = array_filter(explode(',',$room->room_facilities));
                                        @endphp
                                        @foreach($facility as $types)
                                            @if(in_array($types->id,$row_facility))
                                                <option value="{{$types->id}}" selected>{{$types->name}}</option>
                                            @else
                                                @if($types->status == 'published')
                                                    <option value="{{$types->id}}">{{$types->name}}</option>
                                                @endif
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-2">Image </label>
                                <div class="custom-file col-md-7">
                                    <input type="hidden" class="custom-file-input" name="old_img" value="{{$room->room_img}}">
                                    <input type="file" class="custom-file-input" name="img" onChange="readURL(this);">
                                    <label class="custom-file-label">Choose file</label>
                                </div>
                                <div class="col-md-3 text-right">
                                    @if($room->room_img != '')
                                        @php $data = explode(',',$room->room_img); @endphp 
                                        <img id="image" src="{{asset('rooms/'.$data[0])}}" alt=""  width="140px" height="100px">
                                    @else
                                        <img id="image" src="{{asset('rooms/default.png')}}" alt=""  width="140px" height="100px">
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-primary">
                            <h3 class="card-title">Status</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Status </label>
                                <select class="form-control" name="room_status"  style="width: 100%;">
                                    <option value="published" {{$room->room_status == 'published' ? "selected":""}}>Published</option>
                                    <option value="pending" {{$room->room_status == 'pending' ? "selected":""}}>Pending</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header bg-primary">
                            <h3 class="card-title">Category</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Category </label>
                                <select class="form-control" name="room_category"  style="width: 100%;">
                                    @if(!empty($category))
                                        @foreach($category as $item)
                                            @if($room->room_category == $item->category_id)
                                                <option value="{{$item->category_id}}" selected>{{$item->name}}</option>
                                            @else
                                                @if($item->status == 'published')
                                                    <option value="{{$item->category_id}}">{{$item->name}}</option>
                                                @endif
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            <!-- /.row -->
            <div class="row">
                <div class="col-12">
                    <button type="submit"  class="btn btn-primary">Submit</button>
                </div>
            </div>
        </form> <!-- /.form start -->
    </div><!-- /.container-fluid -->
</section><!-- /.content -->
</div>

<script type="text/javascript">
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#image').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]); // convert to base64 string
        }
    }
</script>
@stop