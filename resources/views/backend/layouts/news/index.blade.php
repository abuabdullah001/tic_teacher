@extends('backend.app')

@push('styles')
    <style>
        #newsTable thead th {
            text-align: center;
        }

        #newsTable tbody td {
            text-align: center;
        }
    </style>
@endpush

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">News list</h4>
                    <a href="{{ route('admin.news.create') }}" class="btn btn-sm btn-success">Add News</a>
                </div>



                <div class="card-body">
                    <table class="table table-bordered dt-responsive nowrap" id="newsTable">
                        <thead>
                            <tr style="text-align: center">
                                <th>No</th>
                                <th>Title (EN)</th>
                                <th>Title (IT)</th>
                                <th>Description (EN)</th>
                                <th>Description (IT)</th>
                                <th>Image</th>
                                <th>publish date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection



@push('scripts')
    <script>
        $(document).ready(function() {
            $('#newsTable').DataTable({
                processing: true,
                serverSide: true,

                ajax: "{{ route('admin.news.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        textAlign: 'center'
                    },
                    {
                        data: 'title_en',
                        name: 'title_en'
                    },
                    {
                        data: 'title_it',
                        name: 'title_it'
                    },
                    {
                        data: 'description_en',
                        name: 'description_en'
                    },
                    {
                        data: 'description_it',
                        name: 'description_it'
                    },
                    {
                        data: 'image',
                        name: 'image'
                    },
                    {
                        data: 'publish_date',
                        name: 'publish_date'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false,
                        textAlign: 'center'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ],
            });

        });
    </script>

    <script>
        // target only news switches to avoid hitting other /update-status handlers
        $(document).on('change', '.news-status-switch', function() {
            let id = $(this).data('id');
            let status = $(this).is(':checked') ? 1 : 0;

            $.ajax({
                url: "{{ route('admin.news.status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    status: status
                },
                success: function(res) {
                    console.log('status response:', res);
                    try {
                        // handle various response shapes
                        let msg = null;
                        if (typeof res === 'string') {
                            try { res = JSON.parse(res); } catch (e) {}
                        }
                        if (res && res.message) msg = res.message;
                        else if (res && res.data && res.data.message) msg = res.data.message;
                        else if (res && res.success) msg = 'Status updated successfully';

                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            text: msg || 'Status updated successfully',
                            showConfirmButton: false,
                            timer: 2500
                        });
                    } catch (e) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            text: 'Status updated',
                            showConfirmButton: false,
                            timer: 2500
                        });
                    }

                    $('#newsTable').DataTable().ajax.reload(null, false);
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        let errors = xhr.responseJSON.errors;
                        let msg = Object.values(errors).join('\n');
                        Swal.fire({toast:true,position:'top-end',icon:'error',text:msg,showConfirmButton:false,timer:4000});
                    } else {
                        Swal.fire({toast:true,position:'top-end',icon:'error',text:'Something went wrong',showConfirmButton:false,timer:2500});
                    }
                }
            });
        });
    </script>
@endpush
