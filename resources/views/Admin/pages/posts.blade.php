@extends('Admin.layout.app')
@section('content')
    <div class="app-content"> <!--begin::Container-->
        <div class="container-fluid"> <!--begin::Row-->
            <a href="{{route('add_post')}}" class="btn btn-primary">add post</a>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">posts</h3>
                        </div> <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered"  >
                                <thead>
                                <tr>
                                    <th style="width: 10px">id</th>
                                    <th>User Id</th>
                                    <th>Title</th>
                                    <th>category</th>
                                    <th>Image</th>
                                    <th>action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($posts as $post)
                                    <tr class="align-middle">
                                        <td>{{$post->id}}</td>
                                        <td>{{$post->user_id}}</td>
                                        <td>{{$post->title}}</td>
                                        <td>{{$post->category?->name}}</td>
                                        <td><img width="60" height="40" src="{{asset('uploads/'.$post->image)}}"></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{route('post_view',$post->id)}}" class="btn btn-success">view</a>
                                                <a href="{{route('edit_post',$post->id)}}" class="btn btn-warning">edit</a>
                                                <form action="{{route('post_delete',$post->id)}}" method="POST" onsubmit="return confirm('are you sure you want delete this post')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                        </div> <!-- /.card-body -->



                    </div> <!-- /.card-body -->
                </div> <!-- /.card -->
            </div> <!-- /.col -->
        </div> <!--end::Row-->
    </div> <!--end::Container-->
@endsection
