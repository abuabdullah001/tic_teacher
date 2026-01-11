@extends('backend.app')


@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Content list</h4>
                    <a href="{{ route('admin.content.create') }}" class="btn btn-sm btn-success">Add Content</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered dt-responsive nowrap" id="contentTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Title (EN)</th>
                                <th>Title (IT)</th>
                                <th>Description (EN)</th>
                                <th>Description (IT)</th>
                                <th>Image</th>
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
            $('#contentTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.content.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                    { data: 'title_en', name: 'title_en' },
                    { data: 'title_it', name: 'title_it' },
                    { data: 'description_en', name: 'description_en' },
                    { data: 'description_it', name: 'description_it' },
                    { data: 'image', name: 'image' },
                    { data: 'action', name: 'action' }
                ],
            });
        });
    </script>
@endpush
