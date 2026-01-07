@extends('layout.web.master')

@section('content')


    <!------------------------------------------ Login Section Start ------------------------------------------->

    <section class="login-sec">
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
        <div class="container">
            <div class="row">
                <div class="col-lg-4 centerCol">
                    <div class="login-form">
                        <h2>member login</h2>
                        <form action="{{route('login.action')}}" method="post">
                            @csrf
                            <div class="form-group">
                                <i class="fa-solid fa-user"></i>
                                <input type="email" name="email" class="form-control" placeholder="User Email">
                            </div>

                            <div class="viewPass">
                                <i class="fa-solid fa-lock"></i>
                                <input type="password" name="password" class="form-control" placeholder="Password">
                                <i class="fa-regular fa-eye"></i>
                                <i class="fa-regular fa-eye-slash d-none"></i>
                            </div>
                            <div class="check-form-login">
                                <p>
                                    <input type="checkbox" id="test1">
                                    <label for="test1">Remember Me</label>
                                </p>
                                <a href="" class="lost-your-password">Lost your password ?</a>
                            </div>

                            <button type="submit" class="default-btn">Login</button>

                            <div class="account-text">
                                <p>Don’t have an account? <a href="{{ route('register') }}">Register</a><a href="{{ route('instructor.register.index') }}">Register As Instructor</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Login Section End --------------------------------------------->



    <!------------------------------------------ Schedule Section Start --------------------------------------------->

    <section class="schedule-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="schedule-txt">
                        <h2>Flexible scheduling that works with your schedule "MONDAY-SUNDAY"</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Schedule Section End --------------------------------------------->


    <script>
        document.querySelectorAll('.viewPass').forEach(viewPass => {
            const eyeOpen = viewPass.querySelector('.fa-eye');
            const eyeSlash = viewPass.querySelector('.fa-eye-slash');
            const passwordInput = viewPass.querySelector('input');

            eyeOpen.addEventListener('click', function() {
                passwordInput.type = 'text';
                eyeOpen.classList.add('d-none');
                eyeSlash.classList.remove('d-none');
            });

            eyeSlash.addEventListener('click', function() {
                passwordInput.type = 'password';
                eyeSlash.classList.add('d-none');
                eyeOpen.classList.remove('d-none');
            });
        });
    </script>


@endsection
