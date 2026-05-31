@extends('admin.layout')
@section('title','Add New Room')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
@component('admin.components.content-header',['breadcrumb'=>['Dashboard'=>'admin/dashboard','Rooms'=>'admin/rooms']])
    @slot('title') Add Rooms @endslot
    @slot('add_btn')  @endslot
    @slot('active') Add Rooms @endslot
@endcomponent
<!-- Main content -->
<section class="content card">
    <div class="container-fluid card-body">
        <!-- form start -->
        <form class="form-horizontal" id="add_rooms"  method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <!-- left column -->
                <div class="col-md-8">
                   <input type="hidden" class="url" value="{{url('admin/rooms')}}" >
                    <!-- jquery validation -->
                    <div class="card card-primary">
                    @if(count($category) == 0)
                    <div class="alert alert-danger">Add First Categories</div>
                    @endif
                        <div class="card-header">
                            
                            <h3 class="card-title">Room Details</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" name="room_name" placeholder="Name">
                            </div>
                            <div class="form-group">
                                <label>Description </label>
                                <textarea name="room_description" placeholder="Description" class="form-control" rows="4" cols="50"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Price </label>
                                        <input type="number" class="form-control" name="room_price" placeholder="Price">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Number of beds</label>
                                        <input type="number" class="form-control" name="number_of_beds" placeholder="Number of beds">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Max adults</label>
                                        <input type="number" class="form-control" name="max_adults" placeholder="Max adults">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Max children</label>
                                        <input type="number" class="form-control" name="max_children" placeholder="Max children">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Room Facilities</label>
                                <select class="form-control select2" name="room_facilities[]" multiple="multiple" style="width:100%;">
                                    <option value="" disabled>Select Facilities</option>
                                    @if(!empty($facility))
                                        @foreach($facility as $types)
                                            @if($types->status == 'published')
                                                <option value="{{$types->id}}">{{$types->name}}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-2">Image </label>
                                <div class="custom-file col-md-7">
                                    <input type="file" class="custom-file-input" name="img" onChange="readURL(this);">
                                    <label class="custom-file-label">Choose file</label>
                                </div>
                                <div class="col-md-3 text-right">
                                    <img id="image" src="{{asset('rooms/default.png')}}" alt=""  width="80px" height="80px">
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <div class="col-md-4">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Status</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Status </label>
                                <select class="form-control" name="room_status"  style="width: 100%;">
                                    <option value="published" selected>Published</option>
                                    <option value="pending">Pending</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Category</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Category </label>
                                <select class="form-control" name="room_category"  style="width: 100%;">
                                    <option disabled selected value="">Select Category</option>
                                    @if(!empty($category))
                                        @foreach($category as $item)
                                            @if($item->status == 'published')
                                                <option value="{{$item->category_id}}">{{$item->name}}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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