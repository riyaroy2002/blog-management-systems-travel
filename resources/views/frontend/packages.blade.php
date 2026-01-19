@extends('layouts.frontend.app')
@section('title', 'Packages')

@section('content')

    <!-- ***** Call to Action Starts ***** -->
    <section class="section section-bg" id="call-to-action"
        style="background-image: url('{{ asset('assets/images/banner-image-1-1920x500.jpg') }}')">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <br><br>
                        <h2>Our <em>Packages</em></h2>
                        <p>Ut consectetur, metus sit amet aliquet placerat, enim est ultricies ligula</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Call to Action Ends ***** -->


    <!-- ***** Packages Starts ***** -->
    <section class="section" id="trainers">
        <div class="container">
            <br><br>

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

            <br>
        </div>
    </section>
    <!-- ***** Packages Ends ***** -->

@endsection
