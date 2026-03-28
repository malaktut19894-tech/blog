@extends('Admin.layout.app')
@section('content')
    <div class="app-content"> <!--begin::Container-->
        <div class="container-fluid"> <!--begin::Row-->
            <a href="{{route('add_category')}}" class="btn btn-primary">Add Category</a>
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
                                    <th>name</th>
                                    <th>title</th>
                                    <th>Image</th>
                                    <th>action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($categories as $category)
                                    <tr class="align-middle">
                                        <td>{{$category->id}}</td>
                                        <td>{{$category->name}}</td>
                                        <td>{{$category->title}}</td>
                                        <td><img width="60" height="40" src="{{asset('uploads/'.$category->image)}}"></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="" class="btn btn-success">view</a>
                                                <a href="{{route('edit_category',$category->id)}}" class="btn btn-warning">edit</a>
                                                <form action="" method="POST" onsubmit="return confirm('are you sure you want delete this post')">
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
