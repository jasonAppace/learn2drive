@extends('layout.admin.master')

@section('content')
    <div class="">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="   pe-3" style="font-size: 20px;">Hi, {{ auth()->user()->name  }} Welcome Back!</div>
            <div class="ms-auto">

            </div>
        </div>
        <!--end breadcrumb-->
        <hr>

        <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-2 row-cols-xxl-4 BG_SET mb-4">
            
            <div class="col h-100">
                <div class="card overflow-hidden radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                            <div class="w-70">
                                <p>Total Users</p>
                                <a href="{{route('all.users')}}"><h4 class="">{{$userCount}}</h4></a>
                            </div>
                            <div class="w-30 d-flex justify-content-end">
                                <div class="Icon-BG">
                                    <img src="assets/images/icons/(2).png" style="width: 30px;" alt="">
                                </div>
                            </div>
                        </div>
                      
                    </div>
                </div>
            </div>

             <div class="col h-100">
                <div class="card overflow-hidden radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                            <div class="w-70">
                                <p>Total Bookings</p>
                                <a href=""><h4 class=""></h4></a>
                            </div>
                            <div class="w-30 d-flex justify-content-end">
                                <div class="Icon-BG">
                                    <img src="assets/images/icons/(2).png" style="width: 30px;" alt="">
                                </div>
                            </div>
                        </div>
                      
                    </div>
                </div>
            </div>

            <div class="col h-100">
                <div class="card overflow-hidden radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                            <div class="w-70">
                                <p>Total Complete Bookings</p>
                                <a href=""><h4 class=""></h4></a>
                            </div>
                            <div class="w-30 d-flex justify-content-end">
                                <div class="Icon-BG">
                                    <img src="assets/images/icons/(2).png" style="width: 30px;" alt="">
                                </div>
                            </div>
                        </div>
                      
                    </div>
                </div>
            </div>

            <div class="col h-100">
                <div class="card overflow-hidden radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                            <div class="w-70">
                                <p>Total Instructor Schedules</p>
                                <a href="{{route('all.instructor.schedules')}}"><h4 class="">{{ $scheduleCount }}</h4></a>
                            </div>
                            <div class="w-30 d-flex justify-content-end">
                                <div class="Icon-BG">
                                    <img src="assets/images/icons/(2).png" style="width: 30px;" alt="">
                                </div>
                            </div>
                        </div>
                      
                    </div>
                </div>
            </div>

         

          
            
           
        </div><!--end row-->
    </div>


    <div class="row">
        <div class="col-12 col-lg-12 col-xl-12 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-body">
                    <h6 class="mb-0 text-uppercase">New Users</h6>
                    <hr>
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Points</th>
                                    <th>Status</th>
                                    <th>Type</th>
                                    <th>Date & Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            {{-- <tbody>
                                @foreach ($users as $user)
                                                      
                                <tr>
                                    <td>
                                        <div class="tableContent d-flex align-items-center"><img
                                                src="{{ $user->image ?? asset('assets/images/user_default.jpg') }}"
                                                class="tableRoundImg" alt=""></div>
                                    </td>
                                    <td>
                                        <div class="tableContent d-flex align-items-center">{{$user->name ?? 'N/A'}}</div>
                                    </td>
                                    <td>
                                        <div class="tableContent d-flex align-items-center">{{$user->phone ?? 'N/A'}}</div>
                                    </td>
                                    <td>
                                        <div class="tableContent d-flex align-items-center">{{$user->email ?? 'N/A'}}</div>
                                    </td>
                                    <td>
                                        <div class="tableContent d-flex align-items-center">{{$user->earned_points ?? 'N/A'}}</div>
                                    </td>
                                    <td>
                                        <div class="tableContent d-flex align-items-center">
                                            <span class="badge rounded-pill {{ $user->status == 1 ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $user->status == 1 ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="tableContent d-flex align-items-center">{{strtoupper($user->redeemed_status) ?? 'N/A'}}</div>
                                    </td>                                         
                                    <td>
                                        <div class="tableContent d-flex align-items-center"><span
                                                class="badge rounded-pill bg-info">{{$user->created_at->format('Y-m-d') ?? 'N/A'}}</span></div>
                                    </td>
                                    <td>
                                        <div class="tableContent d-flex align-items-center">
                                            <div class="btn-group">
                                                <a href="{{route('user.detail', $user->id)}}" class="btn btn-outline-dark"><i
                                                        class="lni lni-eye"></i></a>
                                                <button class="btn btn-outline-dark"><i
                                                        class="lni lni-pencil"></i></button>
                                                <button class="btn btn-outline-dark"><i
                                                        class="fadeIn animated bx bx-trash"></i></button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                @endforeach

                            </tbody> --}}
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div><!--end row-->

    <script>
        // Auto-hide flash messages after 4 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const flashMessages = document.querySelectorAll('#flash-message');
            
            flashMessages.forEach(function(message) {
                // Set timeout to fade out
                setTimeout(function() {
                    message.classList.remove('show');
                    message.classList.add('fade');
                    
                    // Remove element after fade animation completes
                    setTimeout(function() {
                        message.remove();
                    }, 150);
                }, 4000);
                
                // Close button functionality
                const closeButton = message.querySelector('.btn-close');
                if (closeButton) {
                    closeButton.addEventListener('click', function() {
                        message.classList.remove('show');
                        message.classList.add('fade');
                        
                        setTimeout(function() {
                            message.remove();
                        }, 150);
                    });
                }
            });
        });
    </script>
@endsection
