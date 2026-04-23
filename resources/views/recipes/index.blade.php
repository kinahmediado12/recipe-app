@extends('layouts.app')

@section('title', 'All Recipes')

@section('content')

    <!-- Page Hero -->
    <div class="page-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="bi bi-journal-richtext me-2"></i>Our Recipe Collection</h1>
                    <p class="mb-0">Browse, cook, and enjoy a growing library of delicious recipes.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('recipes.create') }}" class="btn btn-light fw-semibold px-4 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Add New Recipe
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">

        @if($recipes->count() > 0)
            <!-- Stats bar -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <p class="text-muted mb-0">
                    Showing <strong>{{ $recipes->firstItem() }}–{{ $recipes->lastItem() }}</strong>
                    of <strong>{{ $recipes->total() }}</strong> recipes
                </p>
            </div>

            <div class="row g-4">
                @foreach($recipes as $recipe)
                    <div class="col-sm-6 col-lg-4">
                        <div class="recipe-card card">
                            {{-- Image or Placeholder --}}
                            @if($recipe->image)
                                <img src="{{ asset('storage/' . $recipe->image) }}"
                                     alt="{{ $recipe->title }}"
                                     class="card-img-top">
                            @else
                                <div class="card-img-placeholder">🍲</div>
                            @endif

                            <div class="card-body d-flex flex-column">
                                <span class="badge-recipe mb-2 align-self-start">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $recipe->created_at->format('M d, Y') }}
                                </span>
                                <h5 class="card-title mb-2">{{ $recipe->title }}</h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ Str::limit($recipe->description, 90) }}
                                </p>

                                <div class="d-flex gap-2 mt-3">
                                    <a href="{{ route('recipes.show', $recipe) }}"
                                       class="btn btn-sm btn-brand flex-fill">
                                        <i class="bi bi-eye me-1"></i> View
                                    </a>
                                    <a href="{{ route('recipes.edit', $recipe) }}"
                                       class="btn btn-sm btn-brand-outline">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('recipes.destroy', $recipe) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete \'{{ addslashes($recipe->title) }}\'? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $recipes->links() }}
            </div>

        @else
            <!-- Empty state -->
            <div class="text-center py-5 my-4">
                <div style="font-size: 5rem; opacity: .4;">🍽️</div>
                <h3 class="mt-3 fw-semibold" style="color: var(--brand-dark)">No recipes yet</h3>
                <p class="text-muted">Be the first to add a delicious recipe to the collection!</p>
                <a href="{{ route('recipes.create') }}" class="btn btn-brand px-5 py-2 mt-2 rounded-pill">
                    <i class="bi bi-plus-circle me-1"></i> Create First Recipe
                </a>
            </div>
        @endif

    </div>
@endsection
