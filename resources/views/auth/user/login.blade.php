@extends('layouts.frontend.app')
@section('title', 'Login')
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

                    <h4 class="text-center mb-4 font-weight-bold">Login</h4>

                    <form action="{{ route('post.login') }}" method="POST">
                        @csrf


                        <div class="form-group">
                            <input type="email" name="email" class="form-control"
                                placeholder="Email Address"
                                value="{{ old('email') }}">
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="form-group">
                            <input type="password" name="password" class="form-control"
                                placeholder="Password">
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <a href="{{ route('forgot-password') }}" class="text-primary">
                                Forgot Password?
                            </a>
                        </div>

                        <button type="submit" class="main-button btn-block">
                            Login
                        </button>

                        <p class="text-center mt-3 mb-0">
                            Don’t have an account?
                            <a href="{{ route('user-register') }}" class="text-primary font-weight-bold">
                                Sign Up
                            </a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
