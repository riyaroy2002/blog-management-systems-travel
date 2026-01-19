@extends('layouts.frontend.app')
@section('title', 'Blog Management System | Home')

@section('content')

    <!-- ***** Main Banner ***** -->
    <div class="main-banner" id="top">
        <video autoplay muted loop id="bg-video">
            <source src="{{ asset('assets/images/video.mp4') }}" type="video/mp4">
        </video>

        <div class="video-overlay header-text">
            <div class="caption">
                <h6>Lorem ipsum dolor sit amet</h6>
                <h2><em>Explore</em> the world with us!</h2>
                <div class="main-button">
                    <a href="{{ route('contact-us') }}">Contact Us</a>
                </div>
            </div>
        </div>
    </div>


    <!-- ***** Featured Packages ***** -->
    <section class="section" id="trainers">
        <div class="container">

            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading text-center">
                        <h2>Featured <em>Packages</em></h2>
                        <img src="{{ asset('assets/images/line-dec.png') }}" alt="">
                        <p>Nunc urna sem, laoreet ut metus id, aliquet consequat magna.</p>
                    </div>
                </div>
            </div>

            <div class="row">

                <!-- Package 1 -->
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="{{ asset('assets/images/product-1-720x480.jpg') }}" alt="">
                        </div>
                        <div class="down-content">
                            <span><sup>$</sup>300.00 - <sup>$</sup>400.00</span>
                            <h4>Lorem ipsum dolor sit amet, consectetur</h4>
                            <p>
                                <i class="fa fa-calendar"></i> Spring &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> 20 nights &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-plane"></i> Flight included
                            </p>
                            <ul class="social-icons">
                                <li><a href="#">+ View Package</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Package 2 -->
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="{{ asset('assets/images/product-2-720x480.jpg') }}" alt="">
                        </div>
                        <div class="down-content">
                            <span><sup>$</sup>300.00 - <sup>$</sup>400.00</span>
                            <h4>Lorem ipsum dolor sit amet, consectetur</h4>
                            <p>
                                <i class="fa fa-calendar"></i> Spring &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> 20 nights &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-plane"></i> Flight included
                            </p>
                            <ul class="social-icons">
                                <li><a href="#">+ View Package</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Package 3 -->
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="{{ asset('assets/images/product-3-720x480.jpg') }}" alt="">
                        </div>
                        <div class="down-content">
                            <span><sup>$</sup>300.00 - <sup>$</sup>400.00</span>
                            <h4>Lorem ipsum dolor sit amet, consectetur</h4>
                            <p>
                                <i class="fa fa-calendar"></i> Spring &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> 20 nights &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-plane"></i> Flight included
                            </p>
                            <ul class="social-icons">
                                <li><a href="#">+ View Package</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Package 4 -->
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="{{ asset('assets/images/product-4-720x480.jpg') }}" alt="">
                        </div>
                        <div class="down-content">
                            <span><sup>$</sup>300.00 - <sup>$</sup>400.00</span>
                            <h4>Lorem ipsum dolor sit amet, consectetur</h4>
                            <p>
                                <i class="fa fa-calendar"></i> Spring &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> 20 nights &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-plane"></i> Flight included
                            </p>
                            <ul class="social-icons">
                                <li><a href="#">+ View Package</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Package 5 -->
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="{{ asset('assets/images/product-5-720x480.jpg') }}" alt="">
                        </div>
                        <div class="down-content">
                            <span><sup>$</sup>300.00 - <sup>$</sup>400.00</span>
                            <h4>Lorem ipsum dolor sit amet, consectetur</h4>
                            <p>
                                <i class="fa fa-calendar"></i> Spring &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> 20 nights &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-plane"></i> Flight included
                            </p>
                            <ul class="social-icons">
                                <li><a href="#">+ View Package</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Package 6 -->
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="{{ asset('assets/images/product-6-720x480.jpg') }}" alt="">
                        </div>
                        <div class="down-content">
                            <span><sup>$</sup>300.00 - <sup>$</sup>400.00</span>
                            <h4>Lorem ipsum dolor sit amet, consectetur</h4>
                            <p>
                                <i class="fa fa-calendar"></i> Spring &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> 20 nights &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-plane"></i> Flight included
                            </p>
                            <ul class="social-icons">
                                <li><a href="#">+ View Package</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <section class="section section-bg" id="schedule"
        style="background-image: url(assets/images/about-fullscreen-1-1920x700.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading dark-bg">
                        <h2>Read <em>About Us</em></h2>
                        <img src="{{ asset('assets/images/line-dec.png') }}" alt="">
                        <p>Nunc urna sem, laoreet ut metus id, aliquet consequat magna. Sed viverra ipsum dolor, ultricies
                            fermentum massa consequat eu.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="cta-content text-center">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Labore deleniti voluptas enim!
                            Provident consectetur id earum ducimus facilis, aspernatur hic, alias, harum rerum velit
                            voluptas, voluptate enim! Eos, sunt, quidem.</p>

                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Iusto nulla quo cum officia laboriosam.
                            Amet tempore, aliquid quia eius commodi, doloremque omnis delectus laudantium dolor reiciendis
                            non nulla! Doloremque maxime quo eum in culpa mollitia similique eius doloribus voluptatem
                            facilis! Voluptatibus, eligendi, illum. Distinctio, non!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ***** Blog Section ***** -->
    <section class="section" id="our-classes">
        <div class="container">

            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading text-center">
                        <h2>Read our <em>Blog</em></h2>
                        <img src="{{ asset('assets/images/line-dec.png') }}" alt="">
                    </div>
                </div>
            </div>

            <div class="row">

                <!-- LEFT : Latest 3 Blogs -->
                <div class="col-lg-4">
                    <ul>
                        @foreach ($latestBlogs as $blog)
                            <li>
                                <a href="{{ route('blogs') }}">
                                    {{ Str::limit($blog->title, 60) }}
                                </a>
                            </li>
                        @endforeach

                        <div class="main-rounded-button mt-3">
                            <a href="{{ route('blogs') }}">Read More</a>
                        </div>
                    </ul>
                </div>

                @if($featuredBlog)
                <div class="col-lg-8">
                    <section class="tabs-content">
                        <article>
                            <img src="{{ $featuredBlog->image_url }}" alt="">

                            <h4>{{ $featuredBlog->title }}</h4>

                            <p>
                                <i class="fa fa-user"></i>
                                {{ $featuredBlog->user->full_name ?? '' }}
                                &nbsp;|&nbsp;
                                <i class="fa fa-calendar"></i>
                                {{ $featuredBlog->created_at->format('d M Y, h:i A') }}
                            </p>

                            <p>{{ Str::limit($featuredBlog->text_content, 250) }}</p>

                            <div class="main-button">
                                <a href="{{ route('blogs') }}">Continue Reading</a>
                            </div>
                        </article>
                    </section>
                </div>
                @endif
            </div>
        </div>
    </section>

    <section class="section section-bg" id="call-to-action"
        style="background-image: url(assets/images/banner-image-1-1920x500.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <h2>Send us a <em>message</em></h2>
                        <p>Ut consectetur, metus sit amet aliquet placerat, enim est ultricies ligula, sit amet dapibus odio
                            augue eget libero. Morbi tempus mauris a nisi luctus imperdiet.</p>
                        <div class="main-button">
                            <a href="{{ route('contact-us') }}">Contact us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
