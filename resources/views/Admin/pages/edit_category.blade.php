@extends('Admin.layout.app')
@section('content')

    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="container">
        <form action="{{route('update_category',$category->id)}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 row">
                <label for="exampleInputname" class="col-sm-2 col-form-label">Category Name</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="exampleInputname" name="name" value="{{$category->name}}">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputtitle" class="col-sm-2 col-form-label">Category Title</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="exampleInputname" name="title" value="{{$category->title}}">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputdescription" class="col-sm-2 col-form-label">Description</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="exampleInputdescription" aria-describedby="emailHelp" name="description" value="{{$category->description}}">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputimage" class="col-sm-2 col-form-label">Category Image</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="exampleInputimage" name="image" value="{{$category->image}}">
                </div>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">save</button>
            </div>
        </form>
    </div>
    </div>
    <!--end::App Wrapper--> <!--begin::Script--> <!--begin::Third Party Plugin(OverlayScrollbars)-->
@endsection
