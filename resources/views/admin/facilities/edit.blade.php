@extends('admin.layout')
@section('title','Edit Room Facilities')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
@component('admin.components.content-header',['breadcrumb'=>['Dashboard'=>'admin/dashboard','Facilities'=>'admin/facilities']])
    @slot('title') Edit Room Facilities @endslot
    @slot('add_btn')  @endslot
    @slot('active') Edit Room Facilities @endslot
@endcomponent
<!-- Main content -->
<section class="content card">
    <div class="container-fluid card-body">
        <!-- form start -->
        <form class="form-horizontal" id="update_facility"  method="POST" enctype="multipart/form-data">
            @csrf
            {{ method_field('PUT') }}
            @if($facility)
            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                   <input type="hidden" class="url" value="{{url('admin/facilities/'.$facility->id)}}" >
                   <input type="hidden" class="rdt-url" value="{{url('admin/facilities')}}" >
                    <!-- jquery validation -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Room Facilities Details</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" name="facility_name" placeholder="Name" value="{{$facility->name}}">
                            </div>
                            <div class="form-group">
                                <label>Status </label>
                                <select class="form-control" name="facility_status"  style="width: 100%;">
                                    <option value="published" {{ ($facility->status == "published" ? "selected":"") }}>Published</option>
                                    <option value="pending" {{ ($facility->status == "pending" ? "selected":"") }}>Pending</option>
                                </select>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-2">Image</label>
                                <div class="custom-file col-md-7">
                                    <input type="hidden" class="custom-file-input" name="old_img" value="{{$facility->img}}" />
                                    <input type="file" class="custom-file-input" name="img" onChange="readURL(this);">
                                    <label class="custom-file-label">Choose file</label>
                                </div>
                                <div class="col-md-3 text-right">
                                    @if($facility->img != '')
                                    <img id="image" src="{{asset('facilities/'.$facility->img)}}" alt="" width="80px" height="80px">
                                    @else
                                    <img id="image" src="{{asset('facilities/default.png')}}" alt="" width="80px" height="80px">
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            @endif
            <!-- /.row -->
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update</button>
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