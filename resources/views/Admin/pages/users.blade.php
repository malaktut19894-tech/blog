@extends('Admin.layout.app')
@section('content')
    <div class="app-content"> <!--begin::Container-->
        <div class="container-fluid"> <!--begin::Row-->
            <a href="{{route('add_user')}}" class="btn btn-primary">add user</a>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">users Table</h3>
                        </div> <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered"  >
                                <thead>
                                <tr>
                                    <th style="width: 10px">id</th>
                                    <th>name</th>
                                    <th>email</th>
                                    <th>type</th>
                                    <th>action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($users as $user)
                                    <tr class="align-middle">
                                        <td>{{$user->id}}</td>
                                        <td>{{$user->name}}</td>
                                        <td>{{$user->email}} </td>
                                        <td>{{$user->type}}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                            <a href="{{route('view_user',$user->id)}}" class="btn btn-success">view</a>
                                            <a href="{{route('edit_user',$user->id)}}" class="btn btn-warning">edit</a>
                                            <form action="{{ route('user_delete', $user->id) }}" method="POST" onsubmit="return confirm('are you sure you want delete this user')">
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
