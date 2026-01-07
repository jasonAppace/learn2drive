@extends('layout.admin.master')

@section('content')
    <div class="">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="   pe-3" style="font-size: 20px;">All instructors</div>
            <div class="ms-auto">
                
            </div>
        </div>
        <!--end breadcrumb-->
        <hr>


        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <h6 class="mb-0 text-uppercase">All Instructors</h6>
                        <hr>
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>instructor</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th> 
                                        <th>Status</th>                  
                                        <th>Date & Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($instructors as $instructor)
                                                      
                                    <tr>
                                        <td>
                                            <div class="tableContent d-flex align-items-center"><img
                                                    src="{{ $instructor->image ?? asset('assets/images/instructor_default.jpg') }}"
                                                    class="tableRoundImg" alt=""></div>
                                        </td>
                                        <td>
                                            <div class="tableContent d-flex align-items-center">{{$instructor->user_name ?? 'N/A'}}</div>
                                        </td>
                                        <td>
                                            <div class="tableContent d-flex align-items-center">{{$instructor->phone ?? 'N/A'}}</div>
                                        </td>
                                        <td>
                                            <div class="tableContent d-flex align-items-center">{{$instructor->email ?? 'N/A'}}</div>
                                        </td>
                                       
                                        <td>
                                            <div class="tableContent d-flex align-items-center">
                                                <span class="badge rounded-pill {{ $instructor->status == 1 ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $instructor->status == 1 ? 'Active' : 'Inactive' }}
                                                </span>
                                            </div>
                                        </td>  
                                                                           
                                        <td>
                                            <div class="tableContent d-flex align-items-center"><span
                                                    class="badge rounded-pill bg-info">{{$instructor->created_at->format('Y-m-d') ?? 'N/A'}}</span></div>
                                        </td>
                                        <td>
                                            <div class="tableContent d-flex align-items-center">
                                                <div class="btn-group">
                                                    <a href="{{route('instructor.detail', $instructor->id)}}" class="btn btn-outline-dark"><i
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
