@extends('layout.admin.master')

@section('content')
    <div class="">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="   pe-3" style="font-size: 20px;">All Packages</div>
            <div class="ms-auto">
                <div class="btn-group">
                    <a href="{{ route('add.packages') }}" type="button" class="btn btn-primary">Add Package</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <hr>


        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <h6 class="mb-0 text-uppercase">All Packages</h6>
                        <hr>
                        @forelse ($packages as $package)
                            <div class="mb-4">
                                <h5 class="text-primary">{{ $loop->iteration }}</h5>
                                <h5 class="text-primary">{{ $package->title }}</h5>
                                <ul class="list-group">
                                    @forelse ($package->addOns as $addon)
                                        <li class="list-group-item">{{ $addon->text }}</li>
                                    @empty
                                        <li class="list-group-item text-muted">No add-ons found.</li>
                                    @endforelse
                                </ul>
                            </div>
                        @empty
                            <p class="text-danger">No packages found.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
