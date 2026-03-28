@extends('Admin.layout.app')
@section('content')
    <div class="app-content"> <!--begin::Container-->
        <div class="container-fluid"> <!--begin::Row-->
            <a href="{{route('add_tag')}}" class="btn btn-primary">Add Tag</a>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Tags</h3>
                        </div> <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered"  >
                                <thead>
                                <tr>
                                    <th style="width: 10px">id</th>
                                    <th>Tag name</th>
                                    <th>action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($tags as $tag)
                                    <tr class="align-middle">
                                        <td>{{$tag->id}}</td>
                                        <td>{{$tag->name}}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="" class="btn btn-success">view</a>
                                                <a href="" class="btn btn-warning">edit</a>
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
