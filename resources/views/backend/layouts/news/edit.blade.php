@extends('backend.app')

@push('styles')
	<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endpush

@section('content')
	<div class="row justify-content-center">
		<div class="col-lg-8">
			<div class="card">
				<div class="card-header align-items-center d-flex">
					<h4 class="card-title mb-0 flex-grow-1">Edit News</h4>
				</div>

                <div class="card-body">
                    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Title (EN)</label>
                            <input type="text" class="form-control" name="title_en" placeholder="Enter title" value="{{ old('title_en', $news->title_en) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Title (IT)</label>
                            <input type="text" class="form-control" name="title_it" placeholder="Enter title" value="{{ old('title_it', $news->title_it) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description (EN)</label>
                            <textarea class="summernote" name="description_en">{{ old('description_en', $news->description_en) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description (IT)</label>
                            <textarea class="summernote" name="description_it">{{ old('description_it', $news->description_it) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control dropify" name="image" data-allowed-file-extensions="jpg jpeg png gif" data-default-file="{{ asset($news->image) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="1" {{ $news->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $news->status == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="hstack gap-2 justify-content-end">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>

			</div>
		</div>
		<!--end col-->
	</div>
@endsection


@push('scripts')
   <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
   <script>
	  $(document).ready(function() {
		 $('.summernote').summernote({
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

