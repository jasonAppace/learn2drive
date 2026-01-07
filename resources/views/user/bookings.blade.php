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
                                        <a class="nav-link" href="profile">Profile</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link active" aria-current="page" href="bookings">Dashboard</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="invoices">All Invoices</a>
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
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <h5>My Bookings</h5>

                                    @if ($bookings->count())
                                        <table class="table table-bordered mt-3">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Date</th>
                                                    <th>From</th>
                                                    <th>To</th>
                                                    <th>Instructor</th>
                                                    <th>Package</th>
                                                    <th>Status</th>
                                                    <th>chat</th>
                                                    <th>View</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($bookings as $index => $booking)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $booking->date }}</td>
                                                        <td>{{ $booking->from_time }}</td>
                                                        <td>{{ $booking->to_time }}</td>
                                                        <td>
                                                            {{ $booking->instructor->f_name ?? 'N/A' }}
                                                        </td>
                                                        <td>
                                                            {{ $booking->package->title ?? 'N/A' }}
                                                        </td>
                                                        <td>
                                                            {{ $booking->status ?? 'N/A' }}
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <a href="{{ route('user.chats', $booking->id) }}"
                                                                    class="btn btn-outline-dark">
                                                                    <i class="fas fa-comment"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <a href="{{ route('booking.view', $booking->id) }}"
                                                                    class="btn btn-outline-dark">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <p>You have no bookings yet.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
