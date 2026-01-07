@extends('layout.master')
<style>
    .materialInfoContainer {
        background: #fff;
        border-radius: 10px;
        padding: 10px;
    }



    .upload-container {
        width: 100%;
        /* max-width: 800px; */
        margin: 0px auto;
        border: 2px dashed #aaa;
        padding: 20px;
        text-align: center;
        position: relative;
    }

    .upload-container img {
        max-width: 100%;
        max-height: 300px;
        display: none;
        margin-top: 10px;
    }

    .upload-icon {
        font-size: 50px;
        color: orange;
    }

    .upload-text {
        margin-top: 10px;
    }

    .file-input {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        top: 0;
        left: 0;
    }

    .StatusDiv {
        border: 1px solid #18FF18;
        padding: 2px 6px;
        font-size: 8px;
        border-radius: 4.05px;
    }

    .Icon-BG {
        background: #e9b842;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 70px;
        width: 70px;
        border-radius: 20px;
    }

    .detailField {
        background: #e9b842;
        border-radius: 5px;
        padding: 8px;
    }

    .DriveerImage {
        width: 150px;
        height: 125px;
    }

    .upload-container {
        padding: 0px 10px 10px 10px;
        border: none;
        background: #983909;
        width: 45px !important;
        border-radius: 50%;
        font-size: 16px;
        font-weight: 500;
        position: absolute;
        /* top: -16px;
        right: 0px; */
        right: -10px;
        bottom: 42px;
    }

    .ReceiptAmount {
        padding: 0 25px;
    }

    .ReceiptDetailDiv.new {
        border: 1px solid #e9b842;
    }

    .ReceiptDetailDiv {
        height: 460px;
    }

    .approvedPNG {
        position: absolute;
        bottom: 260px;
        width: 290px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ReceiptAmount a {
        background: #e9b842;
        color: #fff;
        padding: 2px 10px;
        border-radius: 20px;
    }

    /* .approvedPNG{
    background-image: url(assets/images/icons/Approved.png);
        background-position: top left;
        background-repeat: no-repeat;
} */
</style>

@section('content')

    <!--breadcrumb-->
    <!--breadcrumb-->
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

    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Admin Profile</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item"><a href="javascript:;">Profile</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Admin Profile</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->

    <div class="row">
        <div class="col-xl-12 mx-auto">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="d-flex">
                            <h6 class="mb-0 white">Admin Profile</h6>
                        </div>
                    </div>

                    <hr />
                    <div class="p-4 border rounded">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <form action="{{ route('update.admin.profile') }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-2 col-md-12 col-sm-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div
                                                        class="d-flex flex-column align-items-center justify-content-center mb-5">
                                                        <div style="position: relative;">
                                                            <div class="DriveerImage mb-4">
                                                                <img id="imagePreview"
                                                                    src="{{ $admin->image ?? asset('assets/images/user_default.jpg') }}"
                                                                    class="w-100 h-100" alt="Preview"
                                                                    style="border-radius: 10px;">
                                                            </div>
                                                            <h6 class="text-center">Profile Picture</h6>
                                                            <div class="upload-container mt-3">
                                                                <input type="file" class="file-input"
                                                                    accept="image/jpeg, image/jpg" name="image">
                                                                <div class="upload-content">
                                                                    <!-- <div class="upload-icon">📁</div> -->
                                                                    <div class="upload-text"><i class="fa-solid fa-camera"
                                                                            style="color: #fff;"></i></div>
                                                                    <!-- <small>Select jpg or jpeg</small> -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-5 col-md-12 col-sm-12">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 mb-4">
                                                    <label for="">User Name</label>
                                                    <input type="text" class="form-control" name="name"
                                                        value="{{ $admin->name ?? 'N/A' }}">
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 mb-4">
                                                    <label for="">User Email</label>
                                                    <input type="text" class="form-control" name="email"
                                                        value="{{ $admin->email ?? 'N/A' }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-5 col-md-12 col-sm-12">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 mb-4">
                                                    <label for="">Password</label>
                                                    <input type="password" class="form-control" name="password">
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 mb-4">
                                                    <label for="">Confirm Password</label>
                                                    <input type="password" class="form-control"
                                                        name="password_confirmation">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <div class="btn-group ">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-hide flash messages after 4 seconds
        setTimeout(function() {
            const successMsg = document.getElementById('success');
            const errorMsg = document.getElementById('error');

            if (successMsg) {
                successMsg.style.display = 'none';
            }

            if (errorMsg) {
                errorMsg.style.display = 'none';
            }
        }, 4000);
    </script>


@endsection
