@extends('layouts.app')

@section('title', 'Add New Recipe')

@section('content')

    <div class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2" style="--bs-breadcrumb-divider-color: rgba(255,255,255,.5)">
                    <li class="breadcrumb-item">
                        <a href="{{ route('recipes.index') }}" class="text-white-50 text-decoration-none">All Recipes</a>
                    </li>
                    <li class="breadcrumb-item active text-white">Add New Recipe</li>
                </ol>
            </nav>
            <h1><i class="bi bi-plus-circle me-2"></i>Add New Recipe</h1>
            <p class="mb-0 opacity-75">Share a delicious recipe with the community.</p>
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
                    <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <i class="bi bi-card-heading me-1"></i> Recipe Title <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}"
                                   placeholder="e.g. Classic Spaghetti Carbonara"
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
                                      placeholder="A brief description of the recipe…"
                                      maxlength="1000"
                                      rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Max 1000 characters.</div>
                        </div>

                        <!-- Ingredients -->
                        <div class="mb-4">
                            <label for="ingredients" class="form-label">
                                <i class="bi bi-basket me-1"></i> Ingredients <span class="text-danger">*</span>
                            </label>
                            <textarea id="ingredients"
                                      name="ingredients"
                                      class="form-control @error('ingredients') is-invalid @enderror"
                                      rows="6"
                                      placeholder="Enter each ingredient on a new line:&#10;2 cups all-purpose flour&#10;1 tsp baking powder&#10;3 eggs">{{ old('ingredients') }}</textarea>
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
                                      rows="7"
                                      placeholder="Enter each step on a new line:&#10;Preheat oven to 180°C.&#10;Mix flour and baking powder.&#10;Add eggs and stir.">{{ old('steps') }}</textarea>
                            @error('steps')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Enter one step per line. They will be automatically numbered.</div>
                        </div>

                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="image" class="form-label">
                                <i class="bi bi-image me-1"></i> Recipe Image <span class="text-muted">(optional)</span>
                            </label>
                            <input type="file"
                                   id="image"
                                   name="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png"
                                   onchange="previewImage(event)">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">JPG or PNG only. Maximum 2MB.</div>

                            <!-- Preview -->
                            <div id="previewContainer" class="mt-3 d-none">
                                <p class="form-label small mb-1">Preview:</p>
                                <img id="imagePreview" src="" alt="Image preview">
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="d-flex gap-3 pt-2">
                            <button type="submit" class="btn btn-brand px-5 py-2 fw-semibold">
                                <i class="bi bi-save me-1"></i> Save Recipe
                            </button>
                            <a href="{{ route('recipes.index') }}" class="btn btn-brand-outline px-4 py-2">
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
    const container = document.getElementById('previewContainer');
    const preview   = document.getElementById('imagePreview');
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            container.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    } else {
        container.classList.add('d-none');
    }
}
</script>
@endpush
