@extends('layouts.frontend.app')
@section('title', 'Blogs')
@section('content')
    <section class="section section-bg" id="call-to-action"
        style="background-image: url({{ asset('assets/images/banner-image-1-1920x500.jpg') }})">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <br><br>
                        <h2>Read our <em>Blog</em></h2>
                        <p>Latest travel stories & experiences</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="our-classes">
        <div class="container">
            <br><br>
            <div class="row">

                <!-- BLOG LIST -->
                <div class="col-lg-8">
                    <section class="tabs-content">

                        @forelse($posts as $post)
                            <article>
                                <img src="{{ $post->image_url }}" alt="{{ $post->title }}">

                                <h4>{{ $post->title }}</h4>

                                <p>
                                    <i class="fa fa-user"></i> {{ $post->user->full_name ?? '' }}
                                    &nbsp;|&nbsp;
                                    <i class="fa fa-calendar"></i> {{ $post->created_at->format('d M Y, h:i A') }}
                                    &nbsp;|&nbsp;
                                    <i class="fa fa-comments"></i> {{ $post->comments->count() }} comments
                                </p>

                                <p>
                                    {{ Str::limit(strip_tags($post->description), 200) }}
                                </p>

                                <div class="main-button">
                                    <a href="{{ route('blogs-details', $post->slug) }}">
                                        Continue Reading
                                    </a>
                                </div>
                            </article>

                            <br><br>
                        @empty
                            <p>No blog posts found.</p>
                        @endforelse

                        <!-- PAGINATION -->
                        {{ $posts->links() }}

                    </section>
                </div>

                <!-- SIDEBAR -->
                <div class="col-lg-4">
                    <h5 class="h5">Recent posts</h5>

                    <ul>
                        @foreach ($recentPosts as $recent)
                            <li>
                                <p>
                                    <a href="{{ route('blogs-details', $recent->slug) }}">
                                        {{ $recent->title }}
                                    </a>
                                </p>
                                <small>
                                    <i class="fa fa-user"></i> {{ $recent->user->full_name ?? '' }}
                                    &nbsp;|&nbsp;
                                    <i class="fa fa-calendar"></i>
                                    {{ $recent->created_at->format('d M Y, h:i A') }}
                                </small>
                            </li>
                            <li><br></li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </div>
    </section>

@endsection
