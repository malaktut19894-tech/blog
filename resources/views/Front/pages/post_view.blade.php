@extends('Front.layout.app')
@section('content')

    <div class="container mt-5">

        <div class="section-title text-center ">
           <h1>{{$post->category->name}}</h1>
        </div>

            <div class="card mb-4 shadow-sm border-0">

                <div class="row g-0 align-items-center">
                    {{-- 🖼️ الصورة --}}
                    <div class="col-md-4 d-flex align-items-center">
                        @if($post->image)
                            <img src="{{ asset('uploads/'.$post->image) }}"
                                 class="rounded shadow-sm"
                                 style="width:100%; max-height:250px; object-fit:cover;">

                        @else
                            <img src="https://via.placeholder.com/300x220"
                                 class="img-fluid rounded-start w-100">
                        @endif

                    </div>
                    {{-- 📝 المحتوى --}}
                    <div class="col-md-8">
                        <div class="card-body">

                            {{-- العنوان --}}
                            <h4 class="card-title mb-2">
                                {{ $post->title }}
                            </h4>

                            {{-- الكاتب + التاريخ --}}
                            <p class="text-muted mb-2">
                                By {{ $post->user->name }}  in
                                {{ $post->created_at->format('l, d M Y - h:i A') }}
                            </p>

                            {{-- المحتوى المختصر --}}
                            <p class="card-text" style="line-height:1.8;">
                                {{$post->content}}
                            </p>
                        </div>
                    </div>

                </div>

            </div>
            {{-- 🔘 Actions --}}
            <div class="d-flex justify-content-between align-items-center mt-3 px-2">

                <form action="{{route('like_store',$post->id)}}" method="post">
                    @csrf
                    <button class="btn btn-sm {{$post->likes->where('user_id', auth()->id())->count() ? 'btn-primary' : 'btn-light border'}}">
                        👍 Like {{($post->likes->count())}}
                    </button>
                </form>

                <span class="text-muted small">
        {{$post->comments->count()}} Comments
    </span>

            </div>
        <hr>

        <div class="meta-bottom">
            <div class="tags-section">
                <h4>Tags</h4>
                <div class="tags">
                    @foreach($post->tags as $tag)
                    <a href="{{route('client.posts',['tag_id'=>$tag->id])}}" class="tag"> {{$tag->name}} </a>
                    @endforeach
                </div>
            </div>

        </div>

            <hr class="my-2">

            {{-- 💬 Comments --}}
            @if($post->comments->count() > 0)
                <div class="px-2 mb-2">

                    @foreach($post->comments as $comment)
                        <div class="bg-light p-2 mb-2 rounded small">
                            <strong>{{$comment->user->name}}</strong><br>
                            {{$comment->content}}
                        </div>
                    @endforeach

                </div>
            @endif

            {{-- ✍️ Add Comment --}}
            <form action="{{ route('comment_store') }}" method="post" class="d-flex px-2 mb-3">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">

                <input type="text"
                       name="contents"
                       class="form-control form-control-sm me-2"
                       placeholder="Write a comment...">

                <button class="btn btn-primary btn-sm">
                    Send
                </button>
            </form>
            <div class="mb-5"></div>


    </div>

@endsection
