@extends('layout.web.master')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <section class="mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg navbar-light bg-light">
                        <div class="container-fluid">
                            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                                <ul class="navbar-nav">
                                    <li class="nav-item">
                                        <a class="nav-link active" href="profile">Profile</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" aria-current="page" href="bookings">Bookings</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="invoices">Invoices</a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <div class="text-center">
                                            <img id="profilePreview" src="{{ $user->image }}" alt="User Avatar"
                                                class="img-fluid rounded-circle mb-3" width="150">

                                            <div>
                                                <label class="btn btn-outline-dark btn-sm">
                                                    <i class="lni lni-camera"></i> Change Picture
                                                    <input type="file" name="image" class="d-none" accept="image/*"
                                                        onchange="previewImage(event)">
                                                </label>
                                            </div>
                                            @error('image')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-9 col-md-6 col-sm-12">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-12">
                                                <label for="name">First Name:</label>
                                                <input type="text" class="form-control" name="f_name"
                                                    value="{{ old('f_name', $user->f_name) }}">
                                                @error('f_name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <label for="name">Last Name:</label>
                                                <input type="text" class="form-control" name="l_name"
                                                    value="{{ old('l_name', $user->l_name) }}">
                                                @error('l_name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <label for="email">Email:</label>
                                                <input type="text" class="form-control" name="email"
                                                    value="{{ old('email', $user->email) }}">
                                                @error('email')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <label for="phone">Phone:</label>
                                                <input type="text" class="form-control" name="cell_phone"
                                                    value="{{ old('cell_phone', $user->cell_phone) }}">
                                                @error('cell_phone')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <label for="password">Password:</label>
                                                <input type="password" class="form-control" name="password"
                                                    placeholder="Enter new password">
                                                @error('password')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <label for="password">Confirm Password:</label>
                                                <input type="password" class="form-control mt-2"
                                                    name="password_confirmation" placeholder="Confirm new password">
                                                @error('password')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12 mt-4">
                                            <div class="d-flex align-items-center justify-content-end">
                                                <button class="btn theme_btn">Update</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profilePreview').setAttribute('src', e.target.result);
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

@endsection
