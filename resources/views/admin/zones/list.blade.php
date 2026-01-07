@extends('layout.admin.master')
@section('content')

<main class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Zone Management</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Create Zones</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('zoneCreate') }}" type="button" class="btn btn-primary">Create</a>
            </div>
        </div>
    </div>

    <h6 class="mb-0 text-uppercase">All Zones</h6>
    <hr />

    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($zones as $zone )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $zone->name ?? 'Not Found' }}</td>
                                <th>
                                    <input type="checkbox" class="zone-status-toggle" data-id="{{ $zone->id }}" {{ $zone->status == 1 ? 'checked' : '' }} data-toggle="toggle" data-on="Active" data-off="Inactive" data-onstyle="success" data-offstyle="danger">
                                </th>
                                <td>
                                    <a href="{{ route('zoneEdit',$zone->id) }}" type="button" class="btn btn-success"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="{{ route('zoneShow',$zone->id) }}" type="button" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>
                                    <a href="{{ route('zoneDelete',$zone->id) }}" type="button" class="btn btn-danger"><i class="fa-solid fa-trash-can-arrow-up"></i></a>
                                </td>
                            </tr>
                            @empty
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('.zone-status-toggle').change(function() {
            const zoneId = $(this).data('id');
            const status = $(this).prop('checked') ? 1 : 0;

            const url = `{{ route('zoneUpdateStatus', ':id') }}`.replace(':id', zoneId);

            $.ajax({
                url: url
                , method: 'POST'
                , data: {
                    _token: '{{ csrf_token() }}'
                    , status: status
                }
                , success: function(response) {
                    console.log(response.message);

                    location.reload();
                }
                , error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        });
    });

</script>
@endsection
