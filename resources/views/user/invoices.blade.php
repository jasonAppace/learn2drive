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
                                        <a class="nav-link" aria-current="page" href="bookings">Bookings</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link active" href="invoices">All Invoices</a>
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
                                    <h5>My Invoices</h5>

                                    @if ($bookings->count())
                                        @foreach ($bookings as $booking)
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <div><strong>Booking #{{ $booking->id }}</strong></div>
                                                    <div><strong>Lesson Date:</strong> {{ $booking->date }}</div>
                                                    <div><strong>Lesson Time:</strong> From {{ $booking->from_time }} TO
                                                        {{ $booking->to_time }}</div>
                                                </div>
                                                <div class="card-body">
                                                    <p><strong>Instructor:</strong>
                                                        {{ $booking->instructor->f_name ?? 'N/A' }}</p>
                                                    <p><strong>Package:</strong> {{ $booking->package->title ?? 'N/A' }}</p>

                                                    @if ($booking->bookingPayments->count())
                                                        <table class="table table-sm table-bordered mt-3">
                                                            <thead>
                                                                <tr>
                                                                    <th>S.No</th>
                                                                    <th>Amount</th>
                                                                    <th>Due Date</th>
                                                                    <th>Status</th>
                                                                    <th>Download</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($booking->bookingPayments as $i => $payment)
                                                                    <tr>
                                                                        <td>{{ $loop->iteration }}</td>
                                                                        <td>${{ number_format($payment->amount, 2) }}</td>
                                                                        <td>{{ \Carbon\Carbon::parse($payment->due_date)->format('M d, Y') }}
                                                                        </td>
                                                                        <td>{{ ucfirst($payment->status) }}</td>
                                                                        <td>
                                                                            @php
                                                                                $path = storage_path(
                                                                                    'app/public/invoices/invoice_' .
                                                                                        $payment->booking_id .
                                                                                        '.pdf',
                                                                                );
                                                                            @endphp

                                                                            @if (file_exists($path))
                                                                                <a href="{{ url('/download-invoice/' . $payment->booking_id) }}"
                                                                                    class="btn btn-sm btn-primary"
                                                                                    target="_blank">
                                                                                    Download
                                                                                </a>
                                                                            @else
                                                                                <span class="text-muted">Not
                                                                                    available</span>
                                                                            @endif

                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    @else
                                                        <p>No payment/invoice found.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <p>You have no invoices yet.</p>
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
