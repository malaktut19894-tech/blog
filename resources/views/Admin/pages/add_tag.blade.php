@extends('Admin.layout.app')
@section('content')

    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="container">
        <form action="{{route('tag_store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 row">
                <label for="exampleInputname" class="col-sm-2 col-form-label">Tag Name</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="exampleInputtitle" name="name">
                </div>
            </div>
            <button class="btn btn-primary">save</button>
        </form>
    </div>
    </div> <!--end::App Wrapper--> <!--begin::Script--> <!--begin::Third Party Plugin(OverlayScrollbars)-->
@endsection
