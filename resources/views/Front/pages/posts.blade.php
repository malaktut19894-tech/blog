@extends('Front.layout.app')
@section('content')




    <!-- Search Results Posts Section -->
    <section id="search-results-posts" class="search-results-posts section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
        @foreach($posts as $post)
                <div class="col-lg-4">
                    <article>

                        <div class="post-img">
                            <img src="{{asset('uploads/'.$post->image)}}" alt="" class="img-fluid">
                        </div>

                        <p class="post-category">{{$post->category?->name}}</p>

                        <h2 class="title">
                            <a href="{{route('view_post',$post->id)}}">{{$post->title}}</a>
                        </h2>

                        <div class="d-flex align-items-center">
                            <img src="" alt="" class="img-fluid post-author-img flex-shrink-0">
                            <div class="post-meta">
                                <p class="post-author">Maria Doe</p>
                                <p class="post-date">
                                    <time datetime="2022-01-01">Jan 1, 2022</time>
                                </p>
                            </div>
                        </div>

                    </article>
                </div><!-- End post list item -->
        @endforeach

            </div>
        </div>

    </section><!-- /Search Results Posts Section -->

    <!-- Pagination 3 Section -->
    <section id="pagination-3" class="pagination-3 section">

        <div class="container">
            <div class="d-flex justify-content-center">
                <ul>
                    <li><a href="#"><i class="bi bi-chevron-left"></i></a></li>
                    <li><a href="#">1</a></li>
                    <li><a href="#" class="active">2</a></li>
                    <li><a href="#">3</a></li>
                    <li><a href="#">4</a></li>
                    <li>...</li>
                    <li><a href="#">10</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i></a></li>
                </ul>
            </div>
        </div>

    </section><!-- /Pagination 3 Section -->


@endsection
