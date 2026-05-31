@extends('admin.layout')
@section('title','Edit Category')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
@component('admin.components.content-header',['breadcrumb'=>['Dashboard'=>'admin/dashboard','Category'=>'admin/category']])
    @slot('title') Edit Category @endslot
    @slot('add_btn')  @endslot
    @slot('active') Edit Category @endslot
@endcomponent
<!-- Main content -->
<section class="content card">
    <div class="container-fluid card-body">
        <!-- form start -->
        <form class="form-horizontal" id="update_Category"  method="POST" enctype="multipart/form-data">
            @csrf
            {{ method_field('PUT') }}
            @if($category)
            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                   <input type="hidden" class="url" value="{{url('admin/category/'.$category->category_id)}}" >
                   <input type="hidden" class="rdt-url" value="{{url('admin/category')}}" >
                    <!-- jquery validation -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Room Details</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" name="category_name" placeholder="Name" value="{{$category->name}}">
                            </div>
                            <div class="form-group">
                                <label>Status </label>
                                <select class="form-control" name="category_status"  style="width: 100%;">
                                    <option value="published" {{ ($category->status == "published" ? "selected":"") }}>Published</option>
                                    <option value="pending" {{ ($category->status == "pending" ? "selected":"") }}>Pending</option>
                                </select>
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
@stop