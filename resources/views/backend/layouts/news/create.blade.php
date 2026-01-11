
@extends('backend.app')



@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">News Create</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Title (EN)</label>
                            <input type="text" class="form-control" name="title_en" placeholder="Enter title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Title (IT)</label>
                            <input type="text" class="form-control" name="title_it" placeholder="Enter title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description (EN)</label>
                            <textarea class="summernote" name="description_en"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description (IT)</label>
                            <textarea class="summernote" name="description_it"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control dropify" name="image" data-allowed-file-extensions="jpg jpeg png gif">
                        </div>

                        <div>
                            <label for="publish_date" class="form-label">Publish Date</label>
                            <input type="date" class="form-control" name="publish_date">
                        </div>

                        <div>
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        
                        <div class="hstack gap-2 justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">Create</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
        <!--end col-->
    </div>
@endsection


@push('scripts')
   {{-- summernote --}}
   <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
   <script>
      $(document).ready(function() {
         $('.summernote').summernote({
        @push('styles')
            <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
        @endpush

            placeholder: 'Enter description',
            tabsize: 2,
            height: 300,
            fontNames: ['Arial', 'Times New Roman', 'Courier New', 'Verdana'],
            toolbar: [
               ['style', ['style']],
               ['font', ['bold', 'underline', 'clear']],
               ['color', ['color']],
               ['para', ['ul', 'ol', 'paragraph']],
               ['table', ['table']],
               ['insert', ['link', 'picture', 'video']],
               ['view', ['fullscreen', 'codeview', 'help']]
            ]
         });
      });
   </script>

@endpush




