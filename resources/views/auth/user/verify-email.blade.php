@extends('layouts.frontend.app')
@section('title', 'Verify Email')

@section('content')
    <section class="section d-flex align-items-center" style="min-height: 100vh;">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-lg-5 col-md-7 col-sm-10">

                   
                    @if (session('success'))
                        <div class="alert alert-success text-center alert-dismissible fade show">
                            {{ session('success') }}

                        </div>
                    @endif


                    @if (session('error'))
                        <div class="alert alert-danger text-center alert-dismissible fade show">
                            {{ session('error') }}

                        </div>
                    @endif

                    <div class="bg-white p-4 text-center"
                        style="
                        border-radius: 10px;
                        box-shadow: 0 -6px 20px rgba(0,0,0,0.08),
                                    0 10px 30px rgba(0,0,0,0.12);
                    ">

                        <div class="mb-3">
                            <h3 class="text-dark font-weight-bold mb-2">
                                Verify Your Email
                            </h3>
                            <p class="text-muted small mb-0">
                                We’ve sent a verification link to your email address.
                                Please check your inbox and verify your email to continue.
                            </p>
                        </div>

                        <hr>

                        <p class="small text-muted mb-3">
                            Didn’t receive the email?
                        </p>

                        <form method="POST" action="{{ route('resend-email-link') }}">
                            @csrf
                            <input type="hidden" name="email" value="{{ session('email') }}">

                            <button type="submit" class="btn btn-danger btn-block">
                                Resend Verification Email
                            </button>

                        </form>

                    </div>

                </div>

            </div>
        </div>
    </section>
@endsection
