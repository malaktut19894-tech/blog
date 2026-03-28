@extends('Admin.layout.app')
@section('content')

    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="container">
        <form action="{{route('post_update',$post->id)}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 row">
                <label for="exampleInputtitle" class="col-sm-2 col-form-label">Post Title</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="exampleInputname" name="title" value="{{$post->title}}">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputcategory_id" class="col-sm-2 col-form-label">Post category</label>
                <div class="col-sm-10">
                    <select name="category_id">
                        @foreach($categories as $category)
                        <option value="{{$category->id}}" {{$category->id == $post->category_id ? 'selected' : ''}}>{{$category->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputtag_id" class="col-sm-2 col-form-label">Tags</label>
                <div class="col-sm-10">
                    <select name="tag_ids[]" multiple class="form-control">
                        @foreach($tags as $tag)
                        <option value="{{$tag->id}}" {{$post->tags()->where('tags.id',$tag->id)->exists( ) ? 'selected' : ''}}>
                            {{$tag->name}}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputcontents" class="col-sm-2 col-form-label">Post Content</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="exampleInputcontents" aria-describedby="emailHelp" name="contents" value="{{$post->content}}">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="exampleInputimage" class="col-sm-2 col-form-label">Post Image</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="exampleInputPassword1" name="image" value="$post->image">
                </div>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">save</button>
            </div>
        </form>
    </div>
    </div> <!--end::App Wrapper--> <!--begin::Script--> <!--begin::Third Party Plugin(OverlayScrollbars)-->
@endsection
