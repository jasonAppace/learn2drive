@extends('layout.admin.master')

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
    
    <div class="">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="   pe-3" style="font-size: 20px;">All Packages</div>
            <div class="ms-auto">

            </div>
        </div>
        <!--end breadcrumb-->
        <hr>


        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <h6 class="mb-0 text-uppercase">Add Packages</h6>
                        <hr>
                        <form method="POST" action="{{ route('store.packages') }}">
                            @csrf
                            <input type="text" name="title" placeholder="Package Title" required>

                            <div id="addons">
                                <div class="addon">
                                    <input type="text" name="addons[]" placeholder="Add-on Text" required>
                                </div>
                            </div>

                            <button type="button" onclick="addAddon()">+ Add Add-on</button>
                            <br><br>
                            <button type="submit">Save Package</button>
                        </form>



                    </div>
                </div>
            </div>
        </div><!--end row-->

    </div>


   <script>
let index = 1;
function addAddon() {
    const html = `
        <div class="addon">
            <input type="text" name="addons[]" placeholder="Add-on Text" required>
            <button type="button" onclick="this.parentElement.remove()">Remove</button>
        </div>`;
    document.getElementById('addons').insertAdjacentHTML('beforeend', html);
    index++;
}
</script>

@endsection
