@extends('backend.app')



@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Content Create</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.content.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="title_en" class="form-label">Title (EN)</label>
                                    <input type="text" name="title_en" class="form-control" id="title_en" placeholder="Enter English title">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="title_it" class="form-label">Title (IT)</label>
                                    <input type="text" name="title_it" class="form-control" id="title_it" placeholder="Enter Italian title">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="description_en" class="form-label">Description (EN)</label>
                                    <textarea name="description_en" class="form-control summernote" id="description_en" rows="6"></textarea>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="description_it" class="form-label">Description (IT)</label>
                                    <textarea name="description_it" class="form-control summernote" id="description_it" rows="6"></textarea>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" name="image" id="image" class="form-control dropify" data-allowed-file-extensions="jpg jpeg png gif">
                                </div>
                            </div>



                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="submit" class="btn btn-primary">Create</button>
                                </div>
                            </div>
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




