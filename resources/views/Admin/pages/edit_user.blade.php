@extends('Admin.layout.app')
@section('content')

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="container">
    <form action="{{route('user_update',$user->id)}}" method="post">
        @csrf
        <div class="mb-3 row">
            <label for="exampleInputname" class="col-sm-2 col-form-label">name</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="exampleInputname" name="name" value="{{$user->name}}">
            </div>
        </div>
        <div class="mb-3 row">
            <label for="exampleInputEmail1" class="col-sm-2 col-form-label">Email address</label>
            <div class="col-sm-10">
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" value="{{$user->email}}">
            </div>
        </div>
        <div class="mb-3 row">
            <label for="exampleInputPassword1" class="col-sm-2 col-form-label">Password</label>
            <div class="col-sm-10">
                <input type="password" class="form-control" id="exampleInputPassword1" name="password" placeholder="new-password">
            </div>
        </div>
        <div class="mb-3 row">
            <label for="exampleInputtype" class="col-sm-2 col-form-label">Type</label>
            <div class="col-sm-10">
                <select class="form-control" name="type" >
                    <option value="admin" {{$user->type=='admin'?'selected':''}}>Admin</option>
                    <option value="user" {{$user->type=='user'?'selected':''}}>User</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">save</button>
        </div>
    </form>
</div>
</div> <!--end::App Wrapper-->
@endsection
