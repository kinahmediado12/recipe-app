@extends('layouts.app')

@section('title', 'Edit: ' . $recipe->title)

@section('content')

    <div class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2" style="--bs-breadcrumb-divider-color: rgba(255,255,255,.5)">
                    <li class="breadcrumb-item">
                        <a href="{{ route('recipes.index') }}" class="text-white-50 text-decoration-none">All Recipes</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('recipes.show', $recipe) }}" class="text-white-50 text-decoration-none">
                            {{ Str::limit($recipe->title, 30) }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-white">Edit</li>
                </ol>
            </nav>
            <h1><i class="bi bi-pencil-fill me-2"></i>Edit Recipe</h1>
            <p class="mb-0 opacity-75">Update the details for "{{ $recipe->title }}".</p>
        </div>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-3" role="alert">
                        <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="form-card">
                    <form action="{{ route('recipes.update', $recipe) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <i class="bi bi-card-heading me-1"></i> Recipe Title <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $recipe->title) }}"
                                   maxlength="255"
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="bi bi-text-paragraph me-1"></i> Description <span class="text-danger">*</span>
                            </label>
                            <textarea id="description"
                                      name="description"
                                      class="form-control @error('description') is-invalid @enderror"
                                      maxlength="1000"
                                      rows="3">{{ old('description', $recipe->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ingredients -->
                        <div class="mb-4">
                            <label for="ingredients" class="form-label">
                                <i class="bi bi-basket me-1"></i> Ingredients <span class="text-danger">*</span>
                            </label>
                            <textarea id="ingredients"
                                      name="ingredients"
                                      class="form-control @error('ingredients') is-invalid @enderror"
                                      rows="6">{{ old('ingredients', $recipe->ingredients) }}</textarea>
                            @error('ingredients')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Enter one ingredient per line.</div>
                        </div>

                        <!-- Steps -->
                        <div class="mb-4">
                            <label for="steps" class="form-label">
                                <i class="bi bi-list-ol me-1"></i> Cooking Steps <span class="text-danger">*</span>
                            </label>
                            <textarea id="steps"
                                      name="steps"
                                      class="form-control @error('steps') is-invalid @enderror"
                                      rows="7">{{ old('steps', $recipe->steps) }}</textarea>
                            @error('steps')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Enter one step per line.</div>
                        </div>

                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="image" class="form-label">
                                <i class="bi bi-image me-1"></i> Recipe Image
                            </label>

                            @if($recipe->image)
                                <div class="mb-3">
                                    <p class="form-label small mb-2 text-muted">Current image:</p>
                                    <img src="{{ asset('storage/' . $recipe->image) }}"
                                         alt="{{ $recipe->title }}"
                                         id="imagePreview"
                                         style="max-height:200px; border-radius:12px; object-fit:cover; border:2px dashed var(--brand-accent); padding:4px;">
                                </div>
                            @endif

                            <input type="file"
                                   id="imageInput"
                                   name="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png"
                                   onchange="previewImage(event)">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Upload a new image to replace the current one. JPG or PNG, max 2MB.
                                Leave blank to keep the existing image.
                            </div>

                            @if(!$recipe->image)
                                <div id="previewContainer" class="mt-3 d-none">
                                    <p class="form-label small mb-1">Preview:</p>
                                    <img id="imagePreview" src="" alt="Image preview"
                                         style="max-height:200px; border-radius:12px; object-fit:cover; border:2px dashed var(--brand-accent); padding:4px;">
                                </div>
                            @endif
                        </div>

                        <!-- Submit -->
                        <div class="d-flex gap-3 pt-2">
                            <button type="submit" class="btn btn-brand px-5 py-2 fw-semibold">
                                <i class="bi bi-save me-1"></i> Update Recipe
                            </button>
                            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-brand-outline px-4 py-2">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');
    const container = document.getElementById('previewContainer');

    if (file && preview) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            if (container) container.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endpush
