@extends('layouts.frontend.app')
@section('title', 'Reset Password')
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

                    <h4 class="text-center mb-4 font-weight-bold">Reset Password (Author)</h4>

                    <form method="POST" action="{{ route('author.post.reset-password') }}">
                        @csrf

                        <div class="form-group">
                            <input type="email" name="email" class="form-control"
                                placeholder="Email Address"
                                value="{{ session('email') }}" readonly>
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="form-group">
                            <input type="password" name="password" class="form-control"
                                placeholder=" New Password">
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                         <div class="form-group">
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Confirm Password">
                            @error('password_confirmation')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="main-button btn-block">
                            Update Password
                        </button>


                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
