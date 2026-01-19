@extends('layouts.frontend.app')
@section('title', 'Blog Details')
@section('content')

    <section class="section section-bg" id="call-to-action" style="background-image: url({{ $post->image_url }})">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <br><br>

                        @php
                            $words = explode(' ', $post->title, 2);
                        @endphp

                        <h2>
                            {{ $words[0] }}
                            @isset($words[1])
                                <em>{{ $words[1] }}</em>
                            @endisset
                        </h2>
                        <p>{{ Str::limit(strip_tags($post->text_content), 120) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="our-classes">
        <div class="container">
            <br><br>

            <section class="tabs-content">
                <article>
                    <h4>{{ $post->title }}</h4>

                    <p>
                        <i class="fa fa-user"></i>
                        {{ $post->user->full_name ?? 'Admin' }}
                        &nbsp;|&nbsp;
                        <i class="fa fa-calendar"></i>
                        {{ $post->created_at->format('d M Y, h:i A') }}
                        &nbsp;|&nbsp;
                        <i class="fa fa-comments"></i>
                        {{ $post->comments->count() }} comments
                    </p>

                    <div>
                        <img src="{{ $post->image_url }}" class="img-fluid" alt="{{ $post->title }}">
                    </div>

                    <br>

                    <p>
                        {!! $post->text_content !!}
                    </p>

                    {{-- SHARE --}}
                    <ul class="social-icons">
                        <li>Share this:</li>
                        <li>
                            <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}">
                                <i class="fa fa-facebook"></i>
                            </a>
                        </li>
                        <li>
                            <a target="_blank" href="https://twitter.com/intent/tweet?url={{ url()->current() }}">
                                <i class="fa fa-twitter"></i>
                            </a>
                        </li>
                        <li>
                            <a target="_blank"
                                href="https://www.linkedin.com/sharing/share-offsite/?url={{ url()->current() }}">
                                <i class="fa fa-linkedin"></i>
                            </a>
                        </li>
                    </ul>
                </article>
            </section>

            <br><br><br>


            <section class="tabs-content">
                <div class="row">

                    <div class="col-md-8">

                        <div class="comments-section mt-5">

                            <h4 class="mb-4">Comments ({{ $post->comments->count() }})</h4>

                            @forelse ($post->comments as $comment)
                                <div class="comment mb-3 p-3 bg-light rounded shadow-sm">
                                    <div class="d-flex align-items-start">

                                      
                                        <div class="right-content">
                                            <h5 class="mb-1">{{ $comment->user->full_name ?? $comment->name }}</h5>
                                            <small class="text-muted d-block mb-2">
                                                {{ $comment->created_at->format('d M Y, h:i A') }}
                                            </small>
                                            <p class="mb-0"><em>"{{ $comment->comment }}"</em></p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">No comments yet. Be the first to comment!</p>
                            @endforelse

                        </div>

                    </div>


                    <div class="col-md-4">
                        <h4>Leave a comment</h4>


                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif


                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif


                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <div class="contact-form">
                            <form action="{{ route('comment.store', $post->id) }}" method="POST">
                                @csrf

                                <div class="row">


                                    <div class="col-lg-12">
                                        <fieldset>
                                            <input type="text" name="name" placeholder="Your Name*"
                                                value="{{ old('name') }}" class="@error('name') is-invalid @enderror">
                                            @error('name')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </fieldset>
                                    </div>


                                    <div class="col-lg-12">
                                        <fieldset>
                                            <input type="email" name="email" placeholder="Your Email*"
                                                value="{{ old('email') }}" class="@error('email') is-invalid @enderror">
                                            @error('email')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </fieldset>
                                    </div>


                                    <div class="col-lg-12">
                                        <fieldset>
                                            <textarea name="comment" rows="6" placeholder="Message" class="@error('comment') is-invalid @enderror">{{ old('comment') }}</textarea>

                                            @error('comment')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </fieldset>
                                    </div>


                                    <div class="col-lg-12">
                                        <fieldset>
                                            <button type="submit" class="main-button">
                                                Submit
                                            </button>
                                        </fieldset>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>



                </div>
            </section>

        </div>
    </section>

@endsection
