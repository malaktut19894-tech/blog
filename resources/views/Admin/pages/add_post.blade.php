@extends('Admin.layout.app')
@section('content')

    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="container">
        <form action="{{route('post_store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 row">
                <label for="exampleInputtitle" class="col-sm-2 col-form-label">Post Title</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="exampleInputtitle" name="title">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputcategory_id" class="col-sm-2 col-form-label">Post category</label>
                <div class="col-sm-10">
                    <select name="category_id">
                        @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputcategory_id" class="col-sm-2 col-form-label">Tags</label>
                <div class="col-sm-10">
                    <select name="tag_ids[]" multiple>
                        @foreach($tags as $tag)
                            <option value="{{$tag->id}}">{{$tag->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputcontents" class="col-sm-2 col-form-label">Post Content</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="exampleInputcontents" aria-describedby="emailHelp" name="contents">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputimage" class="col-sm-2 col-form-label">Post Image</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="exampleInputimage" name="image">
                </div>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">save</button>
            </div>
        </form>
    </div>
    </div> <!--end::App Wrapper--> <!--begin::Script--> <!--begin::Third Party Plugin(OverlayScrollbars)-->
@endsection
