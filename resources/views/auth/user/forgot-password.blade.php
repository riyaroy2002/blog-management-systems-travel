@extends('layouts.frontend.app')
@section('title', 'Forgot Password')
@section('content')
    <section class="section d-flex align-items-center" style="min-height: 100vh; margin-top: 20px;">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-lg-5 col-md-7 col-sm-12">
                    <div class="contact-form bg-white p-4"
                        style="
                        margin-top: 40px;
                        box-shadow: 0 -8px 25px rgba(0,0,0,0.08),
                                    0 8px 25px rgba(0,0,0,0.12);
                        border-radius: 8px;
                    ">

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ session('error') }}
                                
                            </div>
                        @endif


                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>

                            </div>
                        @endif

                        <h4 class="text-center mb-4 font-weight-bold">Forgot Password</h4>

                        <form action="{{ route('reset-link') }}" method="POST">
                            @csrf


                            <div class="form-group">
                                <input type="email" name="email" class="form-control" placeholder="Email Address"
                                    value="{{ old('email') }}">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>




                            <button type="submit" class="main-button btn-block">
                                Send Reset Link
                            </button>
                        </form>

                        <div class="d-flex justify-content-center gap-3 mt-2">
                            <a href="{{ route('login') }}" class="forgot-link">Login</a>
                            <span> &nbsp;| </span> &nbsp;
                            <form method="POST" action="{{ route('resend-link') }}">
                                @csrf
                                <input type="hidden" name="email" value="{{ session('email') }}">
                                <button type="submit" class="bg-white p-0 text-decoration-none small text-danger">
                                    Resend reset link
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
