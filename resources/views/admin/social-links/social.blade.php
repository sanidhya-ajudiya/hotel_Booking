@extends('admin.layout')
@section('title','Social Links')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
@component('admin.components.content-header',['breadcrumb'=>['Dashboard'=>'admin/dashboard','Social Links'=>'admin/social-links']])
    @slot('title') Social Links @endslot
    @slot('add_btn')  @endslot
    @slot('active') Social Links @endslot
@endcomponent
<!-- Main content -->
<section class="content card">
    <div class="container-fluid card-body">
            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Social Links Details</h3>
                        </div>
                        <!-- /.card-header -->
                            <table class="table table-bordered">
                                <thead>
                                    <th>S No.</th>
                                    <th>Name</th>
                                    <th>Link</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </thead>
                                <tbody>
                                    @foreach($data as $item)
                                    <input type="hidden" name="id" value="{{$item->id}}">
                                    <tr>
                                        <td>{{$item->id}}</td>
                                        <td>{{$item->name}}</td>
                                        <td>{{$item->link}} </td>
                                        <td>
                                            <input data-id="{{$item->id}}" class="toggle-class" type="checkbox"
                                                data-onstyle="success" 
                                                data-offstyle="danger" data-toggle="toggle" data-on="Show" data-off="Hide"
                                                {{$item->status ? 'checked' : ''}} >
                                        </td>
                                        <td>
                                            <!-- Button trigger modal -->
                                            <button type="button" value="{{$item->id}}" class="btn btn-primary updatelinks" data-toggle="modal" data-target="#exampleModalCenter">
                                                Edit
                                            </button>

                                            <!-- Modal -->
                                            
                                            </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                    </div>
                    
                    <!-- /.card -->
                </div>
            </div>
            <!-- /.row -->
            <div class="modal fade" id="social-model" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Update Links</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="form-horizontal" method="POST" id="update_sociallinks">
                            @csrf
                            <input type="hidden" class="url" value="{{url('/admin/social-links/updatelinks/')}}">
                            <div class="modal-form"></div>
                            <!-- <div class="form-group">
                                <label for="">Url</label>
                                <input type="url" name="url" id="url" class="form-control">
                                <input type="hidden" name="social_id" id="social_id">
                            </div> -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <input type="submit" class="btn btn-primary" value="Update">
                            </div>
                        </form>
                    </div>
                    </div>
    </div><!-- /.container-fluid -->
</section><!-- /.content -->
</div>
@stop

@section('pageJsScripts')

<script>
    $(document).ready(function(){
        $(document).on("click", '.updatelinks', function(){
            var social_id = $(this).val();
            //alert(id);
            $('#social-model').modal('show');

            $.ajax({
                type: 'GET',
                url: '/hotel-booking/admin/social-links/updatelinks/'+social_id,
                success: function(response){
                    console.log(response);
                    $('#social-model .modal-form').html(response);
                    // console.log(response.social.name);
                    // $('#url').val(response.social.link);
                }
            });
        });
    });
</script>

@stop