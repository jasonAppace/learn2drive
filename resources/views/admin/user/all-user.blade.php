@extends('layout.admin.master')

@section('content')
    <div class="">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="   pe-3" style="font-size: 20px;">All Users</div>
            <div class="ms-auto">
                <!-- <div class="btn-group">
                    <a href="CreateJob.php" type="button" class="btn btn-primary">Create A Job</a>
                </div> -->
            </div>
        </div>
        <!--end breadcrumb-->
        <hr>


        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <h6 class="mb-0 text-uppercase">All Users</h6>
                        <hr>
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th> 
                                        <th>Status</th>                  
                                        <th>Date & Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                                      
                                    <tr>
                                        <td>
                                            <div class="tableContent d-flex align-items-center"><img
                                                    src="{{ $user->image ?? asset('assets/images/user_default.jpg') }}"
                                                    class="tableRoundImg" alt=""></div>
                                        </td>
                                        <td>
                                            <div class="tableContent d-flex align-items-center">{{$user->user_name ?? 'N/A'}}</div>
                                        </td>
                                        <td>
                                            <div class="tableContent d-flex align-items-center">{{$user->cell_phone ?? 'N/A'}}</div>
                                        </td>
                                        <td>
                                            <div class="tableContent d-flex align-items-center">{{$user->email ?? 'N/A'}}</div>
                                        </td>
                                       
                                        <td>
                                            <div class="tableContent d-flex align-items-center">
                                                <span class="badge rounded-pill {{ $user->status == 1 ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $user->status == 1 ? 'Active' : 'Inactive' }}
                                                </span>
                                            </div>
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


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--end row-->

    </div>
@endsection
