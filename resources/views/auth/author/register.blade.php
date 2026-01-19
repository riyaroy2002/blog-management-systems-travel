@extends('layouts.frontend.app')
@section('title', 'Register')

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

                        <h4 class="text-center mb-4 font-weight-bold">Create Account (Author)</h4>

                        <form action="{{ route('author.register.store') }}" method="POST">
                            @csrf

                            <div class="row">


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="first_name" class="form-control"
                                            placeholder="First Name" value="{{ old('first_name') }}">
                                        @error('first_name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="last_name" class="form-control" placeholder="Last Name"
                                            value="{{ old('last_name') }}">
                                        @error('last_name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="email" name="email" class="form-control"
                                            placeholder="Email Address" value="{{ old('email') }}">
                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="text" name="contact_no" class="form-control"
                                            placeholder="Contact No" value="{{ old('contact_no') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);">
                                        @error('contact_no')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="password" name="password" class="form-control" placeholder="Password">
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="password" name="password_confirmation" class="form-control"
                                            placeholder="Confirm Password">
                                    </div>
                                </div>


                                <div class="col-md-12">
                                    <button type="submit" class="main-button btn-block">
                                        Register
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
